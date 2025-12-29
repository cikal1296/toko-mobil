<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelloController extends Controller
{
    public function index()
    {
         return view('hello.welcome', [
            'nama' => 'cikal',
            'umur' => 20,
            'job' => '<b>programmer</b>',
            'hobi' => ['ngoding', 'baca buku', 'main game'],
            'negara' => 'indonesia',
        ]);  }
}
