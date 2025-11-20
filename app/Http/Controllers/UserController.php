<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Exports\UserExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('admin.user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'name.required' => 'Nama harus diisi',
            'name.min' => 'Nama minimal 3 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $createUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff' // staff
        ]);

        if ($createUser) {
            return redirect()->route('admin.users.index')->with('success', 'Data staff berhasil ditambahkan');
        } else {
            return redirect()->back()->with('error', 'Data staff gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::find($id);
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,'.$id,
            'password' => 'nullable|min:8|confirmed',
        ], [
            'name.required' => 'Nama harus diisi',
            'name.min' => 'Nama minimal 3 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $user = User::find($id);
        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        if ($user->save()) {
            return redirect()->route('admin.users.index')->with('success', 'Data user berhasil diupdate');
        } else {
            return redirect()->back()->with('error', 'Data user gagal diupdate');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);

        if ($user->delete()) {
            return redirect()->route('admin.users.index')->with('success', 'Data user berhasil dihapus');
        } else {
            return redirect()->back()->with('error', 'Data user gagal dihapus');
        }
    }

    public function signUp(Request $request)
    {
        // (Request $request) : class untuk mengambil data dari form yang dikirim
        //validasi data yang dikirim
        $request->validate([
            // name_input => tipe validasi
            // required => harus diisi
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            //email:dns => harus diisi, harus email, dan domainnya valid
            'email' => 'required|email:dns',
            'password' => 'required|min:8',
        ], [
            // pesan error
            'first_name.required' => 'Nama depan harus diisi',
            'first_name.min' => 'Nama depan minimal 3 karakter',
            'last_name.min' => 'Nama belakang minimal 3 karakter',
            'last_name.required' => 'Nama belakang harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak valid',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',
        ]);

    $createUser = User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request -> password), // enkripsi password
            'role' => 'user', // default role user
        ]);

        if ($createUser) {
            // jika berhasil, redirect ke halaman login
            return redirect()->route('login')->with('success', 'Akun berhasil dibuat, silakan login');
        } else {
            // jika gagal, redirect kembali ke halaman sign up
            return redirect()->back()->with('error', 'Gagal membuat akun, silakan coba lagi');
        }
    }

    public function loginAuth(Request $request)
    {
        // validasi data yang dikirim
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ], [
            'email.required' => 'Email harus diisi',
            'password.required' => 'Password harus diisi',
        ]);

        //mengambil data yg akan di vearifikasi
        $data = $request->only('email', 'password');
        //Auth:: -> class laravel utk pengananan autentikasi
        //attemept() -> method utk mencocokan email-pw atau user-pw, kalau cocok datanya disimpan ke session auth
        if(Auth::attempt($data)){
            // jika dia admin, dia akan di redirect ke dashboard admin
            if(Auth::user()->role == 'admin'){
                return redirect()->route('admin.dashboard')->with('success', 'Login berhasil');
            } elseif (Auth::user()->role == 'staff'){
                return redirect()->route('staff.dashboard')->with('success', 'Login berhasil');
            } else {
            return redirect()->route('home')->with('success', 'Login berhasil');
            }
        } else {
            return redirect()->back()->with('error', 'Email atau password salah');
        }
    }

    public function logout()
    {
        Auth::logout(); // menghapus session auth
        return redirect()->route('home')->with('logout', 'Berhasil logout! Silakan login kembali untuk akses fitur lainnya.');
    }

    public function export()
    {
        $fileName = 'data-user.xlsx';
        return Excel::download(new UserExport, $fileName);
    }

    public function trash(){
        $userTrash = User::onlyTrashed()->get();
        return view('admin.user.trash', compact('userTrash'));
    }

    public function restore($id){
        $restoreUser = User::onlyTrashed()->find($id);
        $restoreUser->restore();
        return redirect()->route('admin.users.index')->with('success', 'Data user berhasil dikembalikan.');
    }

    public function deletePermanent($id)  {
        $deleteUser = User::onlyTrashed()->find($id);
        $deleteUser->forceDelete();
        return redirect()->back()->with('success', 'Data user berhasil dihapus permanen.');
    }

    public function datatables(){
        $users = User::query();
        return DataTables::of($users)
        ->addIndexColumn()
        ->addColumn('role_badge', function($user){
            if ($user->role == 'admin'){
                return '<span class="badge bg-danger">Admin</span>';
            } elseif ($user->role == 'staff') {
                return '<span class="badge bg-warning">Staff</span>';
            } else {
                return '<span class="badge bg-info">User</span>';
            }
        })
        ->addColumn('action', function($user){
            $btnEdit = '<a href="'. route('admin.users.edit', $user->id) .'" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = '
            <form action="'. route('admin.users.delete', $user->id) .'" method="POST" class="display:inline-block">
                '. csrf_field() .'
                '. method_field("DELETE") .'
                <button type="submit" class="btn btn-danger">Hapus</button>
                </form>';
                return '<div class="d-flex justify-content-center align-items-center gap-2">'. $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['role_badge', 'action'])
        ->make(true);
    }
}
