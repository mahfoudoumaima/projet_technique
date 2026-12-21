<?php

namespace App\Http\Controllers;

use App\Services\CalculatriceService;

class CalculatriceController extends Controller
{
    public function index(CalculatriceService $service)
    {
        $resultat = $service->somme(10, 20);

        return view('somme', compact('resultat'));
    }
}