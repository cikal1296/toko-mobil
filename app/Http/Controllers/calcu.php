<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class calcu extends Controller
{
    public function __invoke(int $a, int $b)
    {
        return "hasil dari $a x $b = " . ($a * $b);
    }
    public function sum(int $a, int $b){
        return "hasil dari $a + $b = " . ($a + $b);
    }

    public function sub(int $a, int $b){
        return  "hasil dari $a - $b = " . ($a - $b);
    }
}
