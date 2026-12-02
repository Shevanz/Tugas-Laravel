<?php

namespace App\Http\Controllers;

// load model
use App\Models\Employe;

use Illuminate\Http\Request;

class EmployeController extends Controller
{
    // READ: tampil semua data
    public function index()
    {
        $data['judul'] = 'CRUD data Pegawai';
        $data['employes'] = Employe::all();
        return view('tampil_data', $data);
    }

    // CREATE: form tambah data
    public function create()
    {
        $data['judul'] = 'Tambah data Pegawai';
        return view('tambah_data', $data);
    }

    // CREATE: simpan data dari form
    public function store(Request $request)
    {
        $request->validate([
            'id'     => 'required|integer|unique:employes,id',
            'nama'   => 'required|max:30',
            'alamat' => 'required',
            'gender' => 'required|in:L,P',
            'gaji'   => 'required|integer|min:0',
        ]);

        //ambil data di form
        $employe = new Employe;

        $employe->id = $request->id;
        $employe->nama = $request->nama;
        $employe->alamat = $request->alamat;
        $employe->gender = $request->gender;
        $employe->gaji = $request->gaji;

        //simpan dalam database
        $employe->save();

        //jika berhasil kembali ke tampil data
        return redirect('/employe');
    }

    // UPDATE: form edit untuk data yang dipilih
    public function show(Employe $employe)
    {
        $data['judul'] = 'Edit data Pegawai';
        $data['employe'] = $employe;
        return view('edit_data', $data);
    }

    // UPDATE: ubah data dalam database
    public function update(Request $request, Employe $employe)
    {
        $request->validate([
            'nama'   => 'required|max:30',
            'alamat' => 'required',
            'gender' => 'required|in:L,P',
            'gaji'   => 'required|integer|min:0',
        ]);

        //update data berdasarkan id
        $employe = Employe::find($employe->id);
        //ambil data dari form edit
        $employe->nama = $request->nama;
        $employe->alamat = $request->alamat;
        $employe->gender = $request->gender;
        $employe->gaji = $request->gaji;
        //ubah data dalam database
        $employe->save();
        //kembali ke tabel utama
        return redirect('/employe');
    }

    // DELETE: hapus data
    public function destroy(Employe $employe)
    {
        //cari data yang akan di hapus
        $employe = Employe::find($employe->id);
        //hapus data dari database
        $employe->delete();
        //kembali ke tabel utama
        return redirect('/employe');
    }
}
