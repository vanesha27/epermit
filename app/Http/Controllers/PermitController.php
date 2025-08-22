<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use App\Mail\PermitSubmitted;
use Illuminate\Support\Facades\Mail;
use App\Mail\SpvApprovedMail;
use App\Mail\SpvRejectedMail;
use App\Mail\MngrApprovedMail;
use App\Mail\MngrRejectedMail;
use App\Mail\HseRejectedMail;
use App\Mail\HseApprovedMail;
use App\Mail\HseApprovedMailToRespondent;
use Throwable;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Traits\ActionLogger;
use App\Services\PermitService;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class PermitController extends Controller
{
    use ActionLogger;

    public function index(Request $request)
{
    $search = $request->input('search');
    $sites = $request->input('site', []); // Gunakan array kosong jika tidak ada filter
    $statuses = $request->input('status', []); // Gunakan array kosong jika tidak ada filter
    $months = $request->input('month', []); // Gunakan array kosong jika tidak ada filter
    $years = $request->input('year', []); // Gunakan array kosong jika tidak ada filter

    // Mendapatkan jumlah permit berdasarkan site, status, bulan, dan tahun
    $siteCounts = Permit::select('lokasi_site', DB::raw('count(*) as total'))
        ->groupBy('lokasi_site')
        ->pluck('total', 'lokasi_site');

    $statusCounts = Permit::select('status_permit', DB::raw('count(*) as total'))
        ->groupBy('status_permit')
        ->pluck('total', 'status_permit');

    // Ubah untuk menggunakan DATE_FORMAT() agar kompatibel dengan MySQL
    $monthCounts = Permit::select(DB::raw("DATE_FORMAT(tanggal_permohonan, '%m') as month"), DB::raw('count(*) as total'))
        ->groupBy(DB::raw("DATE_FORMAT(tanggal_permohonan, '%m')"))
        ->get()
        ->map(function ($item) {
            $monthNames = [
                '01' => 'Januari',
                '02' => 'Februari',
                '03' => 'Maret',
                '04' => 'April',
                '05' => 'Mei',
                '06' => 'Juni',
                '07' => 'Juli',
                '08' => 'Agustus',
                '09' => 'September',
                '10' => 'Oktober',
                '11' => 'November',
                '12' => 'Desember'
            ];
            return [
                'month' => $item->month,
                'name' => $monthNames[$item->month],
                'total' => $item->total,
            ];
        });

    // Ubah untuk menggunakan DATE_FORMAT() agar kompatibel dengan MySQL
    $yearCounts = Permit::select(DB::raw("DATE_FORMAT(tanggal_permohonan, '%Y') as year"), DB::raw('count(*) as total'))
        ->groupBy(DB::raw("DATE_FORMAT(tanggal_permohonan, '%Y')"))
        ->pluck('total', 'year');

    $statusPekerjaan = $request->input('status_pekerjaan', [0, 1, 2]);

    // Filter permits berdasarkan pencarian, site, status, bulan, dan tahun
    $permits = Permit::query()
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_kontraktor', 'like', "%{$search}%")
                    ->orWhere('nama_pemohon', 'like', "%{$search}%")
                    ->orWhere('aktivitas', 'like', "%{$search}%");
            });
        })
        ->when(!empty($sites), function ($query) use ($sites) {
            $query->whereIn('lokasi_site', $sites);
        })
        ->when(!empty($statuses), function ($query) use ($statuses) {
            $query->whereIn('status_permit', $statuses);
        })
        ->when(!empty($months), function ($query) use ($months) {
            // Ubah untuk menggunakan DATE_FORMAT() agar kompatibel dengan MySQL
            $query->whereIn(DB::raw("DATE_FORMAT(tanggal_permohonan, '%m')"), $months);
        })
        ->when(!empty($years), function ($query) use ($years) {
            // Ubah untuk menggunakan DATE_FORMAT() agar kompatibel dengan MySQL
            $query->whereIn(DB::raw("DATE_FORMAT(tanggal_permohonan, '%Y')"), $years);
        })
        ->when(!empty($statusPekerjaan), function ($query) use ($statusPekerjaan) {
            $query->whereIn('status_pekerjaan', $statusPekerjaan); // ✅ Dinamis
        })
        ->orderBy('id', 'desc')
        ->paginate(10);

    // Cek apakah user memiliki peran
    $role = Auth::user()->role ?? null;

    return view('permitList', compact('permits', 'siteCounts', 'statusCounts', 'monthCounts', 'yearCounts'));
}


public function onProgress(Request $request)
{
    $search = $request->input('search');
    $sites = $request->input('site', []); // Gunakan array kosong jika tidak ada filter
    $statusPekerjaan = $request->input('status_pekerjaan', [1, 2]); // Default ke [1, 2] jika tidak ada filter

    // Mendapatkan jumlah permit berdasarkan site
    $siteCounts = Permit::select('lokasi_site', DB::raw('count(*) as total'))
        ->groupBy('lokasi_site')
        ->pluck('total', 'lokasi_site');

    // Filter permits berdasarkan pencarian, site, dan status_pekerjaan (dinamis)
    $permits = Permit::query()
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_kontraktor', 'like', "%{$search}%")
                    ->orWhere('nama_pemohon', 'like', "%{$search}%")
                    ->orWhere('aktivitas', 'like', "%{$search}%");
            });
        })
        ->when(!empty($sites), function ($query) use ($sites) {
            $query->whereIn('lokasi_site', $sites);
        })
        ->when(!empty($statusPekerjaan), function ($query) use ($statusPekerjaan) {
            $query->whereIn('status_pekerjaan', $statusPekerjaan); // ✅ Dinamis
        })
        ->paginate(10);

    // Menampilkan tampilan untuk publik
    return view('onProgressWork', compact('permits', 'siteCounts'));
}


public function terminateWork($id)
{
    $permit = Permit::findOrFail($id);

    // Cek apakah status_permit = 1 dan status_pekerjaan bukan 2 (belum selesai)
    if ($permit->status_permit == 1 && $permit->status_pekerjaan != 2) {
        $permit->status_pekerjaan = 2; // Set ke selesai
        $permit->save();
        return redirect()->back()->with('success', 'Pekerjaan berhasil diakhiri (terminate).');
    }

    return redirect()->back()->with('error', 'Pekerjaan tidak dapat diakhiri.');
}

public function create()
    {
        $hseUsers = User::where('role', 'HSE')->get(); // Ambil semua user dengan role HSE
        $spvUsers = User::where('role', 'Supervisor Area')->get();
        $mnjrUsers = User::where('role', 'Manajer Area')->get();
        return view('form', compact('hseUsers', 'spvUsers', 'mnjrUsers'));
    }

    public function show($permit_id)
    {
        $permits = Permit::findOrFail($permit_id);
        $userEmail = Auth::user()->email; // Ambil email user yang sedang login

        // Tentukan peran yang dimiliki user
        $roles = [];
        if ($userEmail == $permits->email_supervisor_area) {
            $roles[] = 'supervisor';
        }
        if ($userEmail == $permits->email_manager_area) {
            $roles[] = 'manajer';
        }
        if ($userEmail == $permits->email_hse) {
            $roles[] = 'hse';
        }

        // Cek apakah ada status yang sudah 2 (jika ya, disable semua aksi)
        $isLocked = in_array(2, [$permits->status_spv, $permits->status_mnjr, $permits->status_hse]);

        // Cek apakah user bisa approve atau reject sesuai aturan berjenjang
        $canAct = false;

        foreach ($roles as $role) {
            if ($role == 'supervisor' && $permits->status_spv == 0) {
                $canAct = true;
            } elseif ($role == 'manajer' && $permits->status_spv == 1 && $permits->status_mnjr == 0) {
                $canAct = true;
            } elseif ($role == 'hse' && $permits->status_spv == 1 && $permits->status_mnjr == 1 && $permits->status_hse == 0) {
                $canAct = true;
            }
        }

        // Satu variabel untuk disable approve & reject
        $disableAction = !$canAct || $isLocked;

        return view('permitDetail', compact('permits', 'disableAction'));
    }

    public function store(Request $request)
    {
        // Validasi inputan dari form
        $request->validate([
            'nama_kontraktor' => 'required|string|max:255',
            'nama_pemohon' => 'required|string|max:255',
            'no_po' => 'required|string|max:255',
            'esign' => 'required|string',
            'email_kontraktor' => 'required|email',
            'nama_supervisor' => 'required|string|max:255',
            'nama_safetyOfficer' => 'required|string|max:255',
            'aktivitas' => 'required|string',
            'lokasi_site' => 'required|string',
            'tanggal_pekerjaan_mulai' => 'nullable|date',
            'tanggal_pekerjaan_selesai' => 'nullable|date',
            'tanggal_permohonan' => 'nullable|date',
            'durasi_pekerjaan' => 'nullable|integer',
            'jumlah_pekerja' => 'required|integer|min:0',
            'jsa_validate' => 'required|string|in:Ya,Tidak,N/A',
            'lampiran_jsa' => 'file|mimes:pdf|max:10240', //file pdf dengan maximum size 10MB
            'work_safety_hazard' => 'required|string|in:Ya,Tidak,N/A',
            'ensure_safe' => 'required|string|in:Ya,Tidak,N/A',
            'ensure_clean' => 'required|string|in:Ya,Tidak,N/A',
            'msds_availibility' => 'required|string|in:Ya,Tidak,N/A',
            'lampiran_msds' => 'file|mimes:pdf|max:10240', //file pdf dengan maximum size 10MB
            'tools_equipment' => 'required|string|in:Ya,Tidak,N/A',
            'lampiran_tools' => 'file|mimes:pdf|max:10240', //file pdf dengan maximum size 10MB
            'lampiran_pemeriksaan_tools' => 'file|mimes:pdf|max:10240', //file pdf dengan maximum size 10MB
            'scaffholding_inspect' => 'required|string|in:Ya,Tidak,N/A',
            'lampiran_scaffholding' => 'file|mimes:pdf|max:10240', //file pdf dengan maximum size 10MB
            'operating_lisence' => 'required|string|in:Ya,Tidak,N/A',
            'lampiran_lisence' => 'file|mimes:pdf|max:10240', //file pdf dengan maximum size 10MB
            'safety_shoes_cold' => 'nullable|string|in:Ya,Tidak,N/A',
            'lampiran_lifting_plan' => 'file|mimes:pdf|max:10240', //file pdf dengan maximum size 10MB
            // Add other fields...
        ]);

        // Membuat nama folder berdasarkan nama kontraktor dan timestamp
        $namaKontraktor = preg_replace('/[^a-z0-9_]/', '', str_replace(' ', '_', strtolower($request->input('nama_kontraktor'))));
        $timestamp = now()->format('Ymd_His');
        $folderName = "uploads/permit/{$namaKontraktor}_{$timestamp}";

        // Membuat direktori untuk menyimpan file
        Storage::disk('public')->makeDirectory($folderName);

        // Mengambil semua data dari request
        $data = $request->all();

        // Menyimpan file yang di-upload
        // if ($request->hasFile('lampiran_jsa')) {
        //     // Hilangkan spasi atau ganti spasi dengan underscore
        //     $namaKontraktor = str_replace(' ', '_', $request->nama_kontraktor); // atau gunakan slug jika perlu
        //     $timestamp = now()->format('Ymd_His');
        //     $filename = "lampiran_jsa_{$namaKontraktor}_{$timestamp}." . $request->file('lampiran_jsa')->getClientOriginalExtension();
        //     $data['lampiran_jsa'] = $request->file('lampiran_jsa')->storeAs($folderName, $filename, 'public');
        // }
        if ($request->hasFile('lampiran_jsa')) {
            $filename = "lampiran_jsa_{$namaKontraktor}_{$timestamp}." . $request->file('lampiran_jsa')->getClientOriginalExtension();
            $data['lampiran_jsa'] = $request->file('lampiran_jsa')->storeAs($folderName, $filename, 'public');
        }
        if ($request->hasFile('lampiran_msds')) {
            $filename = "lampiran_msds_{$namaKontraktor}_{$timestamp}." . $request->file('lampiran_msds')->getClientOriginalExtension();
            $data['lampiran_msds'] = $request->file('lampiran_msds')->storeAs($folderName, $filename, 'public');
        }
        if ($request->hasFile('lampiran_tools')) {
            $filename = "lampiran_daftar_peralatan_{$namaKontraktor}_{$timestamp}." . $request->file('lampiran_tools')->getClientOriginalExtension();
            $data['lampiran_tools'] = $request->file('lampiran_tools')->storeAs($folderName, $filename, 'public');
        }
        if ($request->hasFile('lampiran_pemeriksaan_tools')) {
            $filename = "lampiran_pemeriksaan_peralatan_{$namaKontraktor}_{$timestamp}." . $request->file('lampiran_pemeriksaan_tools')->getClientOriginalExtension();
            $data['lampiran_pemeriksaan_tools'] = $request->file('lampiran_pemeriksaan_tools')->storeAs($folderName, $filename, 'public');
        }
        if ($request->hasFile('lampiran_scaffholding')) {
            $filename = "lampiran_pemeriksaan_scaffholding_{$namaKontraktor}_{$timestamp}." . $request->file('lampiran_scaffholding')->getClientOriginalExtension();
            $data['lampiran_scaffholding'] = $request->file('lampiran_scaffholding')->storeAs($folderName, $filename, 'public');
        }
        if ($request->hasFile('lampiran_lisence')) {
            $filename = "lampiran_operating_lisence_{$namaKontraktor}_{$timestamp}." . $request->file('lampiran_lisence')->getClientOriginalExtension();
            $data['lampiran_lisence'] = $request->file('lampiran_lisence')->storeAs($folderName, $filename, 'public');
        }
        if ($request->hasFile('lampiran_lifting_plan')) {
            $filename = "lampiran_lifting_plan_{$namaKontraktor}_{$timestamp}." . $request->file('lampiran_lifting_plan')->getClientOriginalExtension();
            $data['lampiran_lifting_plan'] = $request->file('lampiran_lifting_plan')->storeAs($folderName, $filename, 'public');
        }

        // Menyimpan data permit ke database
        Permit::create($data);

        // Ambil permit yang baru saja disimpan
        $permit = Permit::where('nama_kontraktor', $request->nama_kontraktor)
            ->latest()
            ->first(); // Ambil permit yang baru dibuat

        // Kirim email konfirmasi
        Mail::to($request->email_supervisor_area)->send(new PermitSubmitted($permit->toArray()));

        // Mengembalikan respons JSON
        return response()->json(['success' => true, 'message' => 'Permit berhasil dikirim.']);
    }


    public function Dashboard(Request $request)
{
    // Menangkap multiple filters
    $siteFilter = $request->input('lokasi_site', []);
    $monthFilter = $request->input('bulan', []);

    // Dapatkan tahun sekarang secara dinamis
    $currentYear = date('Y');

    // Base query
    $query = DB::table('permits');

    // Terapkan filter ke query utama
    if (!empty($siteFilter)) {
        $query->whereIn('lokasi_site', $siteFilter);
    }

    // Filter tahun sekarang secara default menggunakan DATE_FORMAT untuk MySQL
    $query->whereRaw("DATE_FORMAT(tanggal_permohonan, '%Y') = ?", [$currentYear]);

    if (!empty($monthFilter)) {
        $query->where(function ($q) use ($monthFilter) {
            foreach ($monthFilter as $month) {
                // Gunakan DATE_FORMAT untuk bulan (%m) di MySQL
                $q->orWhereRaw("DATE_FORMAT(tanggal_permohonan, '%m') = ?", [str_pad($month, 2, '0', STR_PAD_LEFT)]);
            }
        });
    }

    // Ambil data untuk statistik kartu
    $pendingCount = $query->clone()->where('status_permit', 0)->count();
    $approvedCount = $query->clone()->where('status_permit', 1)->count();
    $rejectedCount = $query->clone()->where('status_permit', 2)->count();

    $currentDate = Carbon::now();

    $onProgressCount = $query->clone()
        ->whereDate('tanggal_pekerjaan_mulai', '<=', $currentDate)
        ->whereDate('tanggal_pekerjaan_selesai', '>=', $currentDate)
        ->where('status_permit', 1)
        ->count();

    $doneWorkCount = $query->clone()
        ->where('status_permit', 1)
        ->whereDate('tanggal_pekerjaan_selesai', '<', $currentDate)
        ->count();

    // Return data ke view dengan menambahkan currentYear
    return view('dashboard', [
        'pendingCount' => $pendingCount,
        'approvedCount' => $approvedCount,
        'rejectedCount' => $rejectedCount,
        'onProgressCount' => $onProgressCount,
        'doneWorkCount' => $doneWorkCount,
        'currentYear' => $currentYear, // Mengirim tahun sekarang ke view
    ]);
}


public function DashboardDetail(Request $request)
{
    // Menangkap multiple filters
    $siteFilter = $request->input('lokasi_site', []);
    $monthFilter = $request->input('bulan', []);
    $yearFilter = $request->input('tahun', []);

    // Base query
    $query = DB::table('permits');

    // Terapkan filter ke query utama
    if (!empty($siteFilter)) {
        $query->whereIn('lokasi_site', $siteFilter);
    }

    if (!empty($yearFilter)) {
        $query->where(function ($q) use ($yearFilter) {
            foreach ($yearFilter as $year) {
                $q->orWhereRaw("YEAR(tanggal_permohonan) = ?", [$year]);
            }
        });
    }

    if (!empty($monthFilter)) {
        $query->where(function ($q) use ($monthFilter) {
            foreach ($monthFilter as $month) {
                $q->orWhereRaw("MONTH(tanggal_permohonan) = ?", [str_pad($month, 2, '0', STR_PAD_LEFT)]);
            }
        });
    }

    // Ambil data untuk statistik kartu
    $pendingCount = $query->clone()->where('status_permit', 0)->count();
    $approvedCount = $query->clone()->where('status_permit', 1)->count();
    $rejectedCount = $query->clone()->where('status_permit', 2)->count();

    $currentDate = Carbon::now();

    $onProgressCount = $query->clone()
        ->where('status_pekerjaan', 1)
        ->where('status_permit', 1)
        ->count();

    $doneWorkCount = $query->clone()
        ->where('status_pekerjaan', 2)
        ->where('status_permit', 1)
        ->count();

    $topContractors = $query->clone()
        ->select('nama_kontraktor', DB::raw('COUNT(*) as jumlah'))
        ->groupBy('nama_kontraktor')
        ->orderByDesc('jumlah')
        ->limit(3)
        ->get();

    // Data Donut Chart
    $chartData = [
        'pending' => $pendingCount,
        'approved' => $approvedCount,
        'rejected' => $rejectedCount,
        'onProgress' => $onProgressCount,
        'doneWork' => $doneWorkCount,
    ];

    // Ambil data untuk Line Chart (Menggunakan filter yang sama)
    $statuses = [
        'total' => null, // Semua permit
        'pending' => 0,
        'approved' => 1,
        'rejected' => 2,
    ];

    $lineChartData = [];
    foreach ($statuses as $key => $status) {
        $statusQuery = DB::table('permits');

        // Terapkan filter
        if (!empty($siteFilter)) {
            $statusQuery->whereIn('lokasi_site', $siteFilter);
        }
        if (!empty($yearFilter)) {
            $statusQuery->where(function ($q) use ($yearFilter) {
                foreach ($yearFilter as $year) {
                    $q->orWhereRaw("YEAR(tanggal_permohonan) = ?", [$year]);
                }
            });
        }
        if (!empty($monthFilter)) {
            $statusQuery->where(function ($q) use ($monthFilter) {
                foreach ($monthFilter as $month) {
                    $q->orWhereRaw("MONTH(tanggal_permohonan) = ?", [str_pad($month, 2, '0', STR_PAD_LEFT)]);
                }
            });
        }

        if ($status !== null) {
            $statusQuery->where('status_permit', $status);
        }

        $lineChartData[$key] = $statusQuery
            ->selectRaw("DATE_FORMAT(tanggal_permohonan, '%Y-%m') as period, count(*) as count")
            ->groupByRaw("DATE_FORMAT(tanggal_permohonan, '%Y-%m')")
            ->orderByRaw("DATE_FORMAT(tanggal_permohonan, '%Y-%m')")
            ->pluck('count', 'period')
            ->toArray();
    }

    // Format data untuk Line Chart
    $formattedData = [
        'categories' => [],
        'series' => [
            'total' => [],
            'pending' => [],
            'approved' => [],
            'rejected' => [],
        ],
    ];

    $startDate = !empty($yearFilter)
        ? Carbon::createFromFormat('Y', min($yearFilter))->startOfYear()
        : Carbon::now()->startOfYear();
    $endDate = !empty($yearFilter)
        ? Carbon::createFromFormat('Y', max($yearFilter))->endOfYear()
        : Carbon::now()->endOfYear();

    while ($startDate <= $endDate) {
        $monthKey = $startDate->format('Y-m');
        $formattedData['categories'][] = $startDate->translatedFormat('M Y');
        foreach ($statuses as $key => $status) {
            $formattedData['series'][$key][] = $lineChartData[$key][$monthKey] ?? 0;
        }
        $startDate->addMonth();
    }

    // Ambil data permit untuk ditampilkan di tabel
    $permits = $query->orderBy('tanggal_permohonan', 'desc')->paginate(10);

    $onProgressPermits = $query->clone()
        ->where('status_pekerjaan', 1)
        ->where('status_permit', 1)
        ->orderBy('tanggal_permohonan', 'desc')
        ->paginate(10);

    // Pass semua data ke view
    return view('dashboardDetail', [
        'siteFilter' => $siteFilter,
        'monthFilter' => $monthFilter,
        'yearFilter' => $yearFilter,
        'pendingCount' => $pendingCount,
        'approvedCount' => $approvedCount,
        'rejectedCount' => $rejectedCount,
        'onProgressCount' => $onProgressCount,
        'doneWorkCount' => $doneWorkCount,
        'topContractors' => $topContractors,
        'chartData' => $chartData,
        'lineChartCategories' => $formattedData['categories'],
        'lineChartData' => [
            [
                'name' => 'Total Permits',
                'data' => $formattedData['series']['total'],
                'color' => '#1A56DB',
            ],
            [
                'name' => 'Pending',
                'data' => $formattedData['series']['pending'],
                'color' => '#F59E0B',
            ],
            [
                'name' => 'Approved',
                'data' => $formattedData['series']['approved'],
                'color' => '#10B981',
            ],
            [
                'name' => 'Rejected',
                'data' => $formattedData['series']['rejected'],
                'color' => '#EF4444',
            ],
        ],
        'permits' => $permits, // Data permits untuk tabel
        'onProgressPermits' => $onProgressPermits,
    ]);
}


public function updateStatus($permit_id, $status, Request $request)
{
    $permits = Permit::findOrFail($permit_id);
    $userEmail = Auth::user()->email;

    // Validate comment
    $request->validate([
        'comment' => 'required|string|max:255'
    ]);

    // Tentukan peran user
    $roles = [];
    if ($userEmail == $permits->email_supervisor_area) {
        $roles[] = 'supervisor';
    }
    if ($userEmail == $permits->email_manager_area) {
        $roles[] = 'manajer';
    }
    if ($userEmail == $permits->email_hse) {
        $roles[] = 'hse';
    }

    // Flag untuk memastikan ada perubahan status
    $statusChanged = false;

    // Menentukan nilai status (1 = Approve, 2 = Reject)
    $newStatus = $status === 'approve' ? 1 : 2;

    // Looping setiap peran yang dimiliki user dan ubah statusnya
    foreach ($roles as $role) {
        if ($role == 'supervisor' && $permits->status_spv == 0) {
            $permits->status_spv = $newStatus;
            $permits->comment_spv = $request->comment;
            $permits->tanggal_approval_spv = now();  // MySQL compatible
            $statusChanged = true;
        } elseif ($role == 'manajer' && $permits->status_spv == 1 && $permits->status_mnjr == 0) {
            $permits->status_mnjr = $newStatus;
            $permits->comment_mnjr = $request->comment;
            $permits->tanggal_approval_mnjr = now();  // MySQL compatible
            $statusChanged = true;
        } elseif ($role == 'hse' && $permits->status_spv == 1 && $permits->status_mnjr == 1 && $permits->status_hse == 0) {
            $permits->status_hse = $newStatus;
            $permits->comment_hse = $request->comment;
            $permits->tanggal_approval_hse = now();  // MySQL compatible
            $statusChanged = true;
        }
    }

    if (!$statusChanged) {
        return back()->with('error', 'Anda tidak memiliki izin untuk melakukan aksi ini.');
    }

    // Jika semua status sudah "approve", permit disetujui
    if ($permits->status_spv == 1 && $permits->status_mnjr == 1 && $permits->status_hse == 1) {
        $permits->status_permit = 1; // Approved
    }

    // Jika ada satu saja yang "reject", permit ditolak
    if ($newStatus === 2) {
        $permits->status_permit = 2; // Rejected
    }

    $permits->save();

    $emailData = [
        'manager_area' => $permits->manager_area ?? '',
        'supervisor_area' => $permits->supervisor_area ?? '',
        'nama_kontraktor' => $permits->nama_kontraktor ?? '',
        'nama_pemohon' => $permits->nama_pemohon ?? '',
        'email_kontraktor' => $permits->email_kontraktor ?? '',
        'aktivitas' => $permits->aktivitas ?? '',
        'lokasi_site' => $permits->lokasi_site ?? '',
        'jumlah_pekerja' => $permits->jumlah_pekerja ?? '',
        'durasi_pekerjaan' => $permits->durasi_pekerjaan ?? '',
        'tanggal_pekerjaan_mulai' => $permits->tanggal_pekerjaan_mulai ?? '',
        'tanggal_pekerjaan_selesai' => $permits->tanggal_pekerjaan_selesai ?? '',
        'email_supervisor_area' => $permits->email_supervisor_area ?? '',
        'status_spv' => $permits->status_spv ?? '',
        'email_manager_area' => $permits->email_manager_area ?? '',
        'status_mnjr' => $permits->status_mnjr ?? '',
        'comment_mnjr' => $request->comment ?? '',
        'hse' => $permits->hse ?? '',
        'email_hse' => $permits->email_hse ?? '',
        'status_hse' => $permits->status_hse ?? '',
        'comment_hse' => $request->comment ?? '',
        'comment_spv' => $request->comment ?? '',
        'status_permit' => $permits->status_permit ?? '',
    ];

    // Send email notifications based on role and status
    foreach ($roles as $role) {
        if ($role == 'supervisor') {
            if ($newStatus === 1) {
                $emailData['recipient'] = 'manager';
                Mail::to($permits->email_manager_area)->send(new SpvApprovedMail($emailData));
            } else {
                $emailData['recipient'] = 'respondent';
                Mail::to($permits->email_respondent)->send(new SpvRejectedMail($emailData));
            }
        } elseif ($role == 'manajer') {
            if ($newStatus === 1) {
                $emailData['recipient'] = 'hse';
                Mail::to($permits->email_hse)->send(new MngrApprovedMail($emailData));
            } else {
                $emailData['recipient'] = 'respondent';
                Mail::to($permits->email_respondent)->send(new MngrRejectedMail($emailData));

                $emailData['recipient'] = 'supervisor';
                Mail::to($permits->email_supervisor_area)->send(new MngrRejectedMail($emailData));
            }
        } elseif ($role == 'hse') {
            if ($newStatus === 1) {
                $emailData['recipient'] = 'hse';
                Mail::to($permits->email_hse)->send(new HseApprovedMail($emailData));

                $emailData['recipient'] = 'manager';
                Mail::to($permits->email_manager_area)->send(new HseApprovedMail($emailData));

                $emailData['recipient'] = 'supervisor';
                Mail::to($permits->email_supervisor_area)->send(new HseApprovedMail($emailData));

                $pdf = PDF::loadView('eptw', ['permits' => $permits]);
                $pdf->setPaper([0, 0, 1610, 1440]);
                $pdfContent = $pdf->output();

                // Use the specific filename format you requested
                $pdfFileName = "E-PTW $permits->nama_kontraktor $permits->aktivitas $permits->tanggal_pekerjaan_mulai.pdf";

                // For the respondent email, attach the PDF
                $emailData['recipient'] = 'respondent';
                Mail::to($permits->email_respondent)
                    ->send(new HseApprovedMailToRespondent($emailData, $pdfContent, $pdfFileName));
            } else {
                $emailData['recipient'] = 'respondent';
                Mail::to($permits->email_respondent)->send(new HseRejectedMail($emailData));

                $emailData['recipient'] = 'supervisor';
                Mail::to($permits->email_supervisor_area)->send(new HseRejectedMail($emailData));

                $emailData['recipient'] = 'manager';
                Mail::to($permits->email_manager_area)->send(new HseRejectedMail($emailData));

                $emailData['recipient'] = 'hse';
                Mail::to($permits->email_hse)->send(new HseRejectedMail($emailData));
            }
        }
    }

    // Log the action
    $this->logAction(
        'Approval/Reject Permit',
        'Melakukan ' . ucfirst($status) . ' pada permit dengan id: ' . $permit_id . ', Nama Kontraktor: ' . $permits->nama_kontraktor,
        'Permit'
    );

    // Return response
    try {
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Permit berhasil di{$status}."
            ]);
        }

        return back()->with('success', "Permit berhasil di{$status}.");
    } catch (Throwable $e) {
        Log::error('Permit processing error: ' . $e->getMessage());

        $errorMessage = 'Terjadi kesalahan saat memproses permit.';

        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => $errorMessage
            ]);
        }

        return back()->with('error', $errorMessage);
    }
}


public function eptw($permit_id)
{
    try {
        $permits = Permit::findOrFail($permit_id);

        // Return the view with the permit data
        return view('eptw', compact('permits'));
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        // If permit is not found, return a 404 response
        return abort(404, 'Permit not found');
    }
}

public function destroy($id)
{
    try {
        // Using a transaction to ensure the delete operation is atomic
        DB::beginTransaction();

        // Find the permit
        $permits = Permit::findOrFail($id);

        // Log the delete action
        $this->logAction(
            'Delete Permit',
            'Menghapus permit ID: ' . $id . ', Nama Kontraktor: ' . $permits->nama_kontraktor,
            'Permit'
        );

        // Delete the permit
        $permits->delete();

        // Commit the transaction
        DB::commit();

        // Redirect back to the index route
        return redirect()->route('permits.index');
    } catch (\Exception $e) {
        // If any error occurs, roll back the transaction
        DB::rollBack();

        // Log the error
        Log::error('Error deleting permit: ' . $e->getMessage());

        // Return an error message to the user
        return back()->with('error', 'Terjadi kesalahan saat menghapus permit.');
    }
}

public function edit($permit_id)
{
    try {
        $permits = Permit::findOrFail($permit_id);

        // Return the edit view with the permit data
        return view('permitEdit', compact('permits'));
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        // If permit is not found, return a 404 response
        return abort(404, 'Permit not found');
    }
}


    public function update(Request $request, $id)
    {
        $permit = Permit::find($id);

        // Check if there are any changes
        $originalData = $permit->getOriginal();
        $inputData = $request->all();

        $hasChanges = false;
        foreach ($originalData as $key => $value) {
            if (isset($inputData[$key]) && $value != $inputData[$key]) {
                $hasChanges = true;
                break;
            }
        }

        if (!$hasChanges) {
            return redirect()->back()->with('no_changes', 'Anda tidak melakukan perubahan apapun!.');
        }

        // Update permit data
        $permit->nama_pemohon = $request->input('nama_pemohon');
        $permit->aktivitas = $request->input('aktivitas');
        $permit->lokasi_site = $request->input('lokasi_site');
        $permit->area = $request->input('area');
        $permit->created_at = $request->input('created_at');
        $permit->no_po = $request->input('no_po');
        $permit->tanggal_pekerjaan_mulai = $request->input('tanggal_pekerjaan_mulai');
        $permit->tanggal_pekerjaan_selesai = $request->input('tanggal_pekerjaan_selesai');
        $permit->durasi_pekerjaan = $request->input('durasi_pekerjaan');
        $permit->tanggal_permohonan = $request->input('tanggal_permohonan');
        $permit->nama_kontraktor = $request->input('nama_kontraktor');
        $permit->email_kontraktor = $request->input('email_kontraktor');
        $permit->nama_supervisor = $request->input('nama_supervisor');
        $permit->nama_safetyOfficer = $request->input('nama_safetyOfficer');
        $permit->jumlah_pekerja = $request->input('jumlah_pekerja');

        // Update HSE Risk Analysis data
        $permit->jsa_validate = $request->input('jsa_validate');
        $permit->work_safety_hazard = $request->input('work_safety_hazard');
        $permit->ensure_safe = $request->input('ensure_safe');
        $permit->ensure_clean = $request->input('ensure_clean');
        $permit->msds_availibility = $request->input('msds_availibility');
        $permit->tools_equipment = $request->input('tools_equipment');
        $permit->operating_lisence = $request->input('operating_lisence');
        $permit->scaffholding_inspect = $request->input('scaffholding_inspect');

        // Update Kind of Work & APD data
        $permit->safety_shoes_cold = $request->input('safety_shoes_cold');
        $permit->safety_helmet_cold = $request->input('safety_helmet_cold');
        $permit->safety_vest_cold = $request->input('safety_vest_cold');
        $permit->sarung_tangan_cold = $request->input('sarung_tangan_cold');
        $permit->masker_kain_cold = $request->input('masker_kain_cold');
        $permit->earmuff_earplug_cold = $request->input('earmuff_earplug_cold');
        $permit->first_aid_kit_cold = $request->input('first_aid_kit_cold');

        $permit->safety_shoes_hot = $request->input('safety_shoes_hot');
        $permit->safety_helmet_hot = $request->input('safety_helmet_hot');
        $permit->safety_vest_hot = $request->input('safety_vest_hot');
        $permit->sarung_tangan_las_hot = $request->input('sarung_tangan_las_hot');
        $permit->face_shield_hot = $request->input('face_shield_hot');
        $permit->welding_sleeve_hot = $request->input('welding_sleeve_hot');
        $permit->apron_wearpak_hot = $request->input('apron_wearpak_hot');
        $permit->mask_cartridge_respirator_hot = $request->input('mask_cartridge_respirator_hot');
        $permit->apar_hot = $request->input('apar_hot');
        $permit->earmuff_earplug_hot = $request->input('earmuff_earplug_hot');
        $permit->first_aid_kit_hot = $request->input('first_aid_kit_hot');

        $permit->safety_shoes_height = $request->input('safety_shoes_height');
        $permit->safety_helmet_chin_strap_height = $request->input('safety_helmet_chin_strap_height');
        $permit->safety_vest_height = $request->input('safety_vest_height');
        $permit->sarung_tangan_height = $request->input('sarung_tangan_height');
        $permit->masker_kain_height = $request->input('masker_kain_height');
        $permit->full_body_harness_height = $request->input('full_body_harness_height');
        $permit->tangga_height = $request->input('tangga_height');
        $permit->scaffholding_height = $request->input('scaffholding_height');
        $permit->life_line_height = $request->input('life_line_height');
        $permit->first_aid_kit_height = $request->input('first_aid_kit_height');

        $permit->safety_shoes_lifting = $request->input('safety_shoes_lifting');
        $permit->safety_helmet_lifting = $request->input('safety_helmet_lifting');
        $permit->safety_vest_lifting = $request->input('safety_vest_lifting');
        $permit->sarung_tangan_lifting = $request->input('sarung_tangan_lifting');
        $permit->masker_kain_lifting = $request->input('masker_kain_lifting');
        $permit->safety_line_lifting = $request->input('safety_line_lifting');
        $permit->signal_flag_lifting = $request->input('signal_flag_lifting');
        $permit->first_aid_kit_lifting = $request->input('first_aid_kit_lifting');

        $permit->safety_shoes_confine = $request->input('safety_shoes_confine');
        $permit->safety_helmet_chin_strap_confine = $request->input('safety_helmet_chin_strap_confine');
        $permit->safety_vest_confine = $request->input('safety_vest_confine');
        $permit->sarung_tangan_karet_confine = $request->input('sarung_tangan_karet_confine');
        $permit->scba = $request->input('scba');
        $permit->full_body_harness_confine = $request->input('full_body_harness_confine');
        $permit->life_line_confine = $request->input('life_line_confine');
        $permit->wearpak_confine = $request->input('wearpak_confine');
        $permit->first_aid_kit_confine = $request->input('first_aid_kit_confine');

        // Cek dan ambil folder yang ada
        $namaKontraktor = preg_replace('/[^a-z0-9_]/', '', str_replace(' ', '_', strtolower($request->input('nama_kontraktor'))));

        // Get folder name from existing file path
        if ($permit->lampiran_jsa) {
            $folderPath = $permit->lampiran_jsa;
        } else if ($permit->lampiran_msds) {
            $folderPath = $permit->lampiran_msds;
        } else {
            $timestamp = now()->format('Ymd_His');
            $folderPath = "uploads/permit/{$namaKontraktor}_{$timestamp}";
            Storage::disk('public')->makeDirectory($folderPath);
            Log::info('Created new folder: ' . $folderPath);
        }

        // Extract timestamp from existing path or use the new one
        if (preg_match('/(\d{8}_\d{6})/', $folderPath, $matches)) {
            $timestamp = $matches[1];
        } else {
            $timestamp = now()->format('Ymd_His');
        }

        // Get just the folder name without full path
        $folderName = "uploads/permit/{$namaKontraktor}_{$timestamp}";

        // Handle file uploads
        $lampiranFields = [
            'lampiran_jsa' => "lampiran_jsa",
            'lampiran_msds' => "lampiran_msds",
            'lampiran_tools' => "lampiran_daftar_peralatan",
            'lampiran_pemeriksaan_tools' => "lampiran_pemeriksaan_peralatan",
            'lampiran_scaffholding' => "lampiran_pemeriksaan_scaffholding",
            'lampiran_lisence' => "lampiran_operating_lisence",
            'lampiran_lifting_plan' => "lampiran_lifting_plan"
        ];

        foreach ($lampiranFields as $field => $filenamePrefix) {
            if ($request->hasFile($field)) {
                Log::info("Processing {$field}");

                // Delete old file if exists
                if ($permit->$field && Storage::disk('public')->exists($permit->$field)) {
                    Log::info("Deleting old file: {$permit->$field}");
                    Storage::disk('public')->delete($permit->$field);
                }

                // Save new file
                $filename = "{$filenamePrefix}_{$namaKontraktor}_{$timestamp}." . $request->file($field)->getClientOriginalExtension();
                $newPath = $request->file($field)->storeAs($folderName, $filename, 'public');

                Log::info("Saved new file at: {$newPath}");
                $permit->$field = $newPath;
            }
        }

        try {
            $permit->save();

            $this->logAction(
                'Update Permit',
                'Mengupdate permit ID: ' . $id,
                'Permit'
            );

            return redirect()->back()->with('success', 'Data Permit Berhasil Diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi Kesalahan Saat Memperbarui Data Permit: ' . $e->getMessage());
        }
    }

    public function refreshStatusPekerjaan()
    {
        Permit::whereIn('status_pekerjaan', [0, 1])
            ->where('status_permit', 1)
            ->chunk(100, function ($permits) {
                foreach ($permits as $permit) {
                    PermitService::updateStatusPekerjaan($permit);
                }
            });

        return back()->with('success', 'Status pekerjaan berhasil diperbarui!');
    }

}
