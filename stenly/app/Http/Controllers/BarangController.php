<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    function index(){
        $listbarang = Barang::all(); //select * from barangs
        $title = "Daftar Barang";
        //return view("barang.index", compact($listbarang, $title));
        return view("barang.index", 
            [
                "listbarang" => $listbarang, 
                "title" => $title
            ]
        );
    }

    function create(){
        return view("barang.create", ['title' => 'Tambah Barang']);
    }
    
    
    //detail/show
    function show ()
    {
       return view("barang.index",['title'=>'tampilkan barang']);
    }

    //edit
    function edit ()
    {
       return view("barang.edit",['title'=>'edit barang']);
    }

    //update
    function update ()
    {
       return view("barang.edit",['title'=>'update barang']);
    }

    //save
    function save ()
    {
       return view("barang.create",['title'=>'simpan barang']);
    }

    //delete
    function destroy ()
    {
       return view("barang.edit",['title'=>'hapus barang']);
    }
   
}
