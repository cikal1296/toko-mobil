<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(){
        return "ini adalah halaman car";
    }
    public function second(){
        return "ini adalah halaman my-second-car";
    }

    public function __invoke(){
        return "ini adalah halaman my-car";
    }
}
