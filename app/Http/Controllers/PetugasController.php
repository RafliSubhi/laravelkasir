<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $query = User::where('role', 'petugas');
        if ($search) {
            $query->where('name', 'like', "%$search%");
        }
        $users = $query->latest()->get();

        return view('petugas.index', compact('users', 'search'));
    }

    public function create()
    {
        return view('petugas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'alamat' => 'required',
            'email' => 'required|email|unique:users,email',
            'no_hp' => 'required',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'password' => Hash::make($request->password),
            'role' => 'petugas'
        ]);

        return redirect()->route('petugas.index')->with('success', 'Petugas berhasil ditambahkan.');
    }

    public function edit(User $petuga)
    {
        return view('petugas.edit', ['user' => $petuga]);
    }

    public function update(Request $request, User $petuga)
    {
        $request->validate([
            'name' => 'required',
            'alamat' => 'required',
            'email' => 'required|email|unique:users,email,' . $petuga->id,
            'no_hp' => 'required',
            'password' => 'nullable|min:6',
        ]);

        $petuga->update([
            'name' => $request->name,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'password' => $request->password ? Hash::make($request->password) : $petuga->password,
        ]);

        return redirect()->route('petugas.index')->with('success', 'Petugas berhasil diperbarui.');
    }

    public function destroy(User $petuga)
    {
        $petuga->delete();
        return redirect()->route('petugas.index')->with('success', 'Petugas berhasil dihapus.');
    }
}
