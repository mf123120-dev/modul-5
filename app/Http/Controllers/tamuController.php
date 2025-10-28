<?php

namespace App\Http\Controllers;
use App\Models\tamu;
use Illuminate\Http\Request;

class tamuController extends Controller
{
    public function formtamu(){
        return view('formtamu');
    }

    public function simpantamu(Request $request){
        tamu::create([
            'nama' => $request->nama,
            'nokamar' => $request->nokamar,
            'tglin' => $request->tglin,
            'tglo' => $request->tglo,
            'statuspembayaran' => $request->statuspembayaran,
        ]);
        return "Data Tamu Berhasil Disimpan!";
    }

    public function daftartamu(){
        $data = tamu::all();
        return view('tamu', ['tamu'=> $data]);
    }
}
