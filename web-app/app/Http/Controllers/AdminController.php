<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index()
    {
        $data['judul'] = 'Data Admin';
        $data['admins'] = Admin::all();
        return view('admin.index', $data);
    }

    public function create()
    {
        $data['judul'] = 'Tambah Admin';
        return view('admin.create', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|max:100|unique:admins,username',
            'password' => 'required|min:6|max:100',
        ]);

        Admin::create([
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect('/admin')->with('sukses', 'Admin berhasil ditambahkan');
    }

    public function show(Admin $admin)
    {
        return redirect('/admin/'.$admin->id_admin.'/edit');
    }

    public function edit(Admin $admin)
    {
        $data['judul'] = 'Edit Admin';
        $data['admin'] = $admin;
        return view('admin.edit', $data);
    }

    public function update(Request $request, Admin $admin)
    {
        $validated = $request->validate([
            'username' => ['required', 'max:100', Rule::unique('admins', 'username')->ignore($admin->id_admin, 'id_admin')],
            'password' => 'nullable|min:6|max:100',
        ]);

        $admin->username = $validated['username'];
        // password hanya diganti jika diisi
        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }
        $admin->save();

        return redirect('/admin')->with('sukses', 'Admin berhasil diperbarui');
    }

    public function destroy(Admin $admin)
    {
        $admin->delete();
        return redirect('/admin')->with('sukses', 'Admin berhasil dihapus');
    }
}
