<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home.index')->with('nama', 'cikal')->with('umur', 99);
        // return view('home.index', [
        //     'name' => 'cikal',
        //     'age' => 20,
        // ]);
    }
    public function showRoom()
    {
        return view('car.showRoom', [
            'owner' => 'Cikal Autocar',
        ]);
    }
    public function wel(){
        return view('car.wellcome');
    }
}
