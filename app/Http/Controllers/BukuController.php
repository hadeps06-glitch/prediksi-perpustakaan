<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;


class BukuController extends Controller
{


public function index()
{

$buku = Buku::latest()->get();


return view('buku.index',compact('buku'));

}



public function store(Request $request)
{


$request->validate([

'judul'=>'required',
'penulis'=>'required',
'kategori'=>'required',
'stok'=>'required'

]);


Buku::create([

'judul'=>$request->judul,

'penulis'=>$request->penulis,

'kategori'=>$request->kategori,

'stok'=>$request->stok


]);


return back();


}



public function destroy($id)
{

Buku::find($id)->delete();


return back();

}



}