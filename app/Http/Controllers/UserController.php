<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function indexAdmin()
    {
        $users = User::where('role', 'admin')->get();
        return view('admin.index', compact('users'));
    }

    public function indexPetugas()
    {
        $users = User::where('role', 'petugas')->get();
        return view('petugas.index', compact('users'));
    }

    public function createAdmin()
    {
        return view('admin.tambah');
    }

    public function createPetugas()
    {
        return view('petugas.tambah');
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'alamat' => 'required',
            'email' => 'required|email|unique:users,email',
            'no_telp' => 'required',
            'password' => 'required|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'no_telp' => $request->no_telp,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        return redirect()->route('admin.index')->with('success', 'Admin berhasil ditambahkan.');
    }

    public function storePetugas(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'alamat' => 'required',
            'email' => 'required|email|unique:users,email',
            'no_telp' => 'required',
            'password' => 'required|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'no_telp' => $request->no_telp,
            'password' => Hash::make($request->password),
            'role' => 'petugas',
        ]);

        return redirect()->route('petugas.index')->with('success', 'Petugas berhasil ditambahkan.');
    }
    public function editAdmin($id)
{
    $user = User::findOrFail($id);
    return view('admin.edit', compact('user'));
}

public function updateAdmin(Request $request, $id)
{
    $request->validate([
        'name' => 'required',
        'alamat' => 'required',
        'email' => 'required|email|unique:users,email,' . $id,
        'no_telp' => 'required',
        'password' => 'nullable|min:8',
    ]);

    $user = User::findOrFail($id);
    $user->update([
        'name' => $request->name,
        'alamat' => $request->alamat,
        'email' => $request->email,
        'no_telp' => $request->no_telp,
        'password' => $request->password ? bcrypt($request->password) : $user->password,
    ]);

    return redirect()->route('admin.index')->with('success', 'Data admin berhasil diperbarui.');
}
public function updatePetugas(Request $request, $id)
{
    $request->validate([
        'name' => 'required',
        'alamat' => 'required',
        'email' => 'required|email|unique:users,email,' . $id,
        'no_telp' => 'required',
        'password' => 'nullable|min:8',
    ]);

    $user = User::findOrFail($id);
    $user->update([
        'name' => $request->name,
        'alamat' => $request->alamat,
        'email' => $request->email,
        'no_telp' => $request->no_telp,
        'password' => $request->password ? bcrypt($request->password) : $user->password,
    ]);

    return redirect()->route('petugas.index')->with('success', 'Data admin berhasil diperbarui.');
}
public function destroyAdmin($id)
{
    User::where('id', $id)->where('role', 'admin')->delete();
    return redirect()->route('admin.index')->with('success', 'Admin berhasil dihapus.');
}

public function destroyPetugas($id)
{
    User::where('id', $id)->where('role', 'petugas')->delete();
    return redirect()->route('petugas.index')->with('success', 'Petugas berhasil dihapus.');
}
public function editPetugas($id)
{
    $user = User::where('role', 'petugas')->findOrFail($id);
    return view('petugas.edit', compact('user'));
}


}

