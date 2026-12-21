<?php

namespace App\Http\Controllers;
use App\Services\CalculatriceService;
use Illuminate\Http\Request;

class CalculatriceController extends Controller
{
    public function somme(int $x ,int $y, CalculatriceService $service){

        $resultat = $service->calculer($x,$y);
        return view('somme',["x"=>$x,"y"=>$y,"resultat"=>$resultat]);
    }

}
