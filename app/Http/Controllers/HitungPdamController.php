<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HitungPdamController extends Controller
{
    public function index()
    {
        return view('pdam');
    }

    public function hitung(Request $request)
    {
        $pemakaian = $request->pemakaian;

        if($pemakaian <= 10){
            $tarif = $pemakaian * 2000;
        }else if($pemakaian <= 20){
            $tarif = (10 * 2000) + (($pemakaian - 10) * 3000);
        }else{
            $tarif = (10 * 2000) + (10 * 3000) + (($pemakaian - 20) * 4000);
        }

        return view('pdam', compact('tarif','pemakaian'));
    }
}