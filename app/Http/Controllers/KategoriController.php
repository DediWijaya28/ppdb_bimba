<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index ()
    {
        $kategori = Kategori::all();
        return view('kategori.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        $id = $request->id;
        $request->validate([
            'nama_kategori' => 'required|unique:kategories,nama_kategori,'.$id,
            'deskripsi'     => 'required|max:100|min:10'
        ], [
            'nama_kategori.required' => 'Nama Kategori Harus Diisi',
            'nama_kategori.unique' => 'Nama Kategori Sudah Ada',
            'deskripsi.required' => 'Deskripsi Harus Diisi',
            'deskripsi.max' => 'Deskripsi Maksimal 100 Karakter',
            'deskripsi.min' => 'Deskripsi Minimal 10 Karakter',

        ]);
        dd($request->all());
    }
}
