<?php

namespace App\Http\Controllers\authentications;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller as RoutingController;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use DataTables;

class AuthController extends RoutingController
{
    /**
     * Menampilkan form login user
     */
    public function showLoginForm()
    {
        $pageConfigs = ['myLayout' => 'blank'];
        return view('content.authentications.auth-login-user', compact('pageConfigs'));
    }

    /**
     * Login user
     */
    public function loginUser(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->role !== 'USER') {
                Auth::logout();
                return back()->withErrors(['email' => 'Anda tidak memiliki akses sebagai User']);
            }

            session([
                'userData' => (object) [
                    'id' => $user->id,
                    'nama' => $user->nama ?? $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
                'login_time' => now()
            ]);

            return redirect()->route('home');
        }

        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    /**
     * Login Admin
     */
    public function loginAdmin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->role !== 'ADMIN') {
                Auth::logout();
                return back()->withErrors(['email' => 'Anda tidak memiliki akses sebagai User']);
            }

            session([
                'userData' => (object) [
                    'id' => $user->id,
                    'nama' => $user->nama ?? $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
                'login_time' => now()
            ]);

            return redirect()->route('admin-dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    /**
     * logout
     */
    public function logout()
    {
        Auth::logout();
        session()->forget(['userData', 'login_time']);
        return redirect('/')->with(['logoutMessage' => 'Berhasil Logout']);
    }

    /**
     * List User
     */
    public function user()
    {
        $users = User::all(); // Eloquent, bukan DB::table
        return view('content.pages.master-user.user', compact('users'));
    }

    public function datatableUser()
    {
        $query = User::query(); // Eloquent, bukan DB::table

        return DataTables::eloquent($query)
            ->editColumn('created_at', function ($row) {
                return Carbon::parse($row->created_at)->translatedFormat('d F Y'); 
            })
            ->toJson();
    }

     /**
     * Detail data user
     */
    public function detail($id)
    {
        $user = User::findOrFail($id); // Cari user berdasarkan ID
        return view('content.pages.master-user.user-detail', compact('user'));
    }


    /**
     * add user (register)
     */
    public function store(Request $request)
    {    
        try {
            // Validasi input
            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'email' => 'required|email|unique:m_user,email',
                'password' => 'required|string|min:8|confirmed',
                'role' => 'required|in:ADMIN,USER',
            ]);

            // Simpan user baru
            $user = new User();
            $user->nama = $validated['nama'];
            $user->email = $validated['email'];
            $user->password = Hash::make($validated['password']);
            $user->role = $validated['role'];
            $user->save();

            return redirect()->route('master-user')->with('success', 'User berhasil ditambahkan');
        } catch (\Exception $th) {
            throw $th;
        }    
    }

    /**
     * Update data user
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:m_user,email,' . $id . ',id_user',
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:ADMIN,USER',
        ]);

        $user = User::where('id_user', $id)->first();
        
        // Lanjutkan update user
        $user->nama = $validated['nama'];
        $user->email = $validated['email'];

        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->role = $validated['role'];
        $user->save();

        return redirect()->route('master-user')->with('success', 'User berhasil diperbarui');
    }
    

    /**
     * Destroy user
     */
    public function destroy($id)
    {
        $user = User::where('id_user', $id);
        $user->delete();

        return redirect()->route('master-user')->with('success', 'User berhasil dihapus');
    }
}