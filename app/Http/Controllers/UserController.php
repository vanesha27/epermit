<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\UsersAccountRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Traits\ActionLogger;


class UserController extends Controller
{
    use ActionLogger;

    public function index(Request $request)
    {
        $search = $request->input('search');
        $roles = $request->input('roles', []); // Gunakan array kosong jika tidak ada filter role

        // Hitung jumlah user berdasarkan role
        $roleCounts = User::select('role', DB::raw('count(*) as total'))
            ->groupBy('role')
            ->pluck('total', 'role');

        // Query untuk user
        $users = User::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('username', 'like', "%{$search}%")
                        ->orWhere('nama_depan', 'like', "%{$search}%")
                        ->orWhere('nama_belakang', 'like', "%{$search}%")
                        ->orWhereRaw("nama_depan || ' ' || nama_belakang LIKE ?", ["%{$search}%"]); // Gunakan SQLite concatenation
                });
            })
            ->when(!empty($roles), function ($query) use ($roles) {
                $query->whereIn('role', $roles)
                    ->orderBy('role', 'asc');
            })
            ->where('id', '!=', 35) // Exclude user dengan ID tertentu
            ->where('username', '!=', 'admin') // Exclude username tertentu
            ->paginate(10);


        // Query untuk user requests
        $userRequests = UsersAccountRequest::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('nama_depan', 'like', "%{$search}%")
                        ->orWhere('nama_belakang', 'like', "%{$search}%");
                });
            })
            ->paginate(10);

        return view('user', compact('users', 'roleCounts', 'userRequests'));
    }


    public function destroy($id)
    {
        $users = User::findOrFail($id);
        $users->delete();

        $this->logAction(
            'Delete User',
            'Menghapus user ID: ' . $id . ', Nama user: ' . $users->nama_depan . ' ' . $users->nama_belakang,
            'User'
        );

        return redirect()->route('users.index');
    }

    public function edit($id)
    {
        $users = User::findOrFail($id); // Pastikan data pengguna ditemukan
        return view('userEdit', compact('users'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Validasi hanya field yang dikirim
        $rules = [
            'nama_depan' => 'sometimes|required|string',
            'nama_belakang' => 'sometimes|required|string',
            'username' => 'sometimes|required|string|unique:users,username,' . $user->id,
            'role' => 'sometimes|required|string',
            'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
        ];

        // Validasi hanya field yang dikirim
        $validatedData = $request->validate($rules);

        // Update hanya field yang diubah
        $user->update($validatedData);

        $this->logAction(
            'Edit User',
            'Mengubah user ID: ' . $id . ', Nama user: ' . $user->nama_depan . ' ' . $user->nama_belakang,
            'User'
        );

        return response()->json(['success' => true, 'message' => 'User  updated successfully']);
    }

    public function updatePassword(Request $request)
    {
        // Validasi input
        $request->validate([
            'password' => 'required|min:8',
            'repeat_password' => 'required|same:password',
        ]);

        // Ambil user yang sedang login
        $user = Auth::user();

        // Pastikan $user adalah instance model User
        if (!$user instanceof User) {
            return back()->withErrors(['error' => 'User tidak ditemukan.']);
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('/profile')->with('success', 'Password berhasil diubah.');
    }


    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'email' => 'required|string|max:255|unique:users,email',
                'username' => 'required|string|max:255|unique:users,username',
                'password' => 'required|string|min:8|max:255',
                'nama_depan' => 'required|string|max:255',
                'nama_belakang' => 'required|string|max:255',
                'role' => 'required|string|max:255',
            ]);

            User::create([
                'email' => $validatedData['email'],
                'username' => $validatedData['username'],
                'password' => bcrypt($validatedData['password']),
                'nama_depan' => $validatedData['nama_depan'],
                'nama_belakang' => $validatedData['nama_belakang'],
                'role' => $validatedData['role'],
            ]);

            $this->logAction(
                'Add User',
                'Menambah user, Nama user: ' . $request->nama_depan . ' ' . $request->nama_belakang . ', Email: ' . $request->email . ', Role: ' . $request->role,
                'User'
            );

            return redirect()->back()->with('success', 'Akun berhasil ditambahkan.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->with('error', 'Terjadi Kesalahan: Username atau Email sudah terdaftar!')
                ->withInput();
        }
    }
}
