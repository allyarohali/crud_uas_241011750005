<?php

namespace App\Http\Controllers;

use App\Models\JadwalPertandingan;

class HomeController extends Controller
{

    public function index()
    {

        $jadwal = JadwalPertandingan::latest()->take(6)->get();

        return view('home',compact('jadwal'));

    }

    public function detail($id)
    {

        $jadwal = JadwalPertandingan::findOrFail($id);

        return view('detail',compact('jadwal'));

    }

}
