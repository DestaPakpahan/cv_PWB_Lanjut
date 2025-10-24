<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class productController extends Controller
{
    public function index(){
        return 'INI HALAMAN YANG DIAKSES DENGAN CONTROLLER';
    }
    public function call_nama(){
        $nama ="Desta Agustriani Pakpahan";
        return view('pages/home', compact('nama'));
    }
}
