<?php

namespace App\Http\Controllers;

use App\Models\UsersAccountRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Traits\ActionLogger;
use App\Mail\NewAccountRequestMail;
use Illuminate\Support\Facades\Mail;
use App\Mail\AccountRequestReceivedMail;
use App\Mail\AccountApprovedMail;
use App\Mail\AccountRejectedMail;

class UserRequestController extends Controller
{
    use ActionLogger;
    public function create()
    {
        return view('reqAccount'); // Sesuaikan nama view
    }

    public function index(Request $request)
    {
        $search = $request->input('search');

        $roles = $request->input('roles'); // Mendapatkan role yang dipilih dari filter

        $roleCounts = UsersAccountRequest::select('role', DB::raw('count(*) as total'))
            ->groupBy('role')
            ->pluck('total', 'role');

        $requests = UsersAccountRequest::when($search, function ($query, $search) {
            $query->where('username', 'like', "%{$search}%")
                ->orWhere('nama_depan', 'like', "%{$search}%")
                ->orWhere('nama_belakang', 'like', "%{$search}%")
                ->orWhereRaw("nama_Depan || ' ' || nama_belakang LIKE ?", ["%{$search}%"]);
        })
            ->when($roles, function ($query, $roles) {
                // Filter berdasarkan role yang dipilih
                $query->whereIn('role', $roles)
                    ->orderBy('role', 'asc');
            })
            ->paginate(10);

        return view('userRequest', compact('requests', 'roleCounts'));
    }

    public function destroy($id)
    {
        try {
            // Cari data request
            $request = UsersAccountRequest::where('req_id', $id)->firstOrFail();

            // Data untuk email
            $emailData = [
                'nama' => $request->nama_depan . ' ' . $request->nama_belakang,
                'email' => $request->email,
                'username' => $request->username,
                'role' => $request->role,
            ];

            // Kirim email notifikasi penolakan
            Mail::to($request->email)->send(new AccountRejectedMail($emailData));

            // Hapus data request setelah email dikirim
            $request->delete();

            // Logging
            $this->logAction(
                'Reject User Account Request',
                'Menolak pembuatan akun user, Nama user: ' . $request->nama_depan . ' ' . $request->nama_belakang . ', Email: ' . $request->email . ', Role: ' . $request->role,
                'User Account Request'
            );

            return response()->json(['success' => true, 'message' => 'Request berhasil dihapus dan email notifikasi dikirim.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menghapus data.']);
        }
    }


    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|string|email|max:255',
            'username' => 'required|string|max:255',
            'password' => 'required|string|min:8|max:255',
            'nama_depan' => 'required|string|max:255',
            'nama_belakang' => 'required|string|max:255',
            'role' => 'required|string|max:255',
        ]);

        // Cek apakah email atau username sudah ada di tabel users
        $existingUser = User::where('email', $request->email)
            ->orWhere('username', $request->username)
            ->first();

        if ($existingUser) {
            return redirect('/failed')->with('failed', 'Akun gagal direquest.');
        }

        // Cek apakah email atau username sudah ada di tabel users_account_requests
        $existingRequest = UsersAccountRequest::where('email', $request->email)
            ->orWhere('username', $request->username)
            ->first();

        if ($existingRequest) {
            return redirect('/waiting')->with('waiting', 'Akun sedang dalam proses.');
        }

        // Jika tidak ditemukan, simpan data ke tabel UsersAccountRequest
        $userRequest = UsersAccountRequest::create([
            'email' => $request->email,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'nama_depan' => $request->nama_depan,
            'nama_belakang' => $request->nama_belakang,
            'role' => $request->role,
        ]);

        // Siapkan data untuk email
        $requestData = [
            'email' => $request->email,
            'username' => $request->username,
            'nama_depan' => $request->nama_depan,
            'nama_belakang' => $request->nama_belakang,
            'role' => $request->role,
        ];

        // Kirim email ke HSE
        $hseUsers = User::where('role', 'HSE')->get();
        foreach ($hseUsers as $hse) {
            Mail::to($hse->email)->send(new NewAccountRequestMail($requestData));
        }

        // Kirim email ke pembuat akun
        Mail::to($request->email)->send(new AccountRequestReceivedMail($requestData));

        return redirect('/success')->with('success', 'Akun berhasil direquest.');
    }

    public function approveRequest($req_id)
    {
        // Ambil data dari users_account_requests berdasarkan req_id
        $request = UsersAccountRequest::find($req_id);

        if (!$request) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan.']);
        }

        // Memindahkan data ke tabel users
        $user = new User();
        $user->nama_depan = $request->nama_depan;
        $user->nama_belakang = $request->nama_belakang;
        $user->email = $request->email;
        $user->password = $request->password; // Password sudah terenkripsi dari request
        $user->username = $request->username;
        $user->role = $request->role;
        $user->save();

        // Hapus data dari users_account_requests setelah dipindahkan
        $request->delete();

        // Kirim email ke user bahwa akunnya disetujui
        $emailData = [
            'nama' => $user->nama_depan . ' ' . $user->nama_belakang,
            'email' => $user->email,
            'username' => $user->username,
            'role' => $user->role,
        ];

        Mail::to($user->email)->send(new AccountApprovedMail($emailData));

        // Logging
        $this->logAction(
            'Approve User Account Request',
            'Menyetujui pembuatan akun user, Nama user: ' . $user->nama_depan . ' ' . $user->nama_belakang . ', Email: ' . $user->email . ', Role: ' . $user->role,
            'User Account Request'
        );

        return response()->json(['success' => true]);
    }
}
