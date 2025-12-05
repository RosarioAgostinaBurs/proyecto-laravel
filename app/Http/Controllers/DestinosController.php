<?php

namespace App\Http\Controllers;

use App\Models\Destino;
use Illuminate\Http\Request;

class DestinosController extends Controller
{
    public function destinos() 
    {
        $destinos = Destino::with(['avion'])->get(); 

        return view('destinos', [
            'destinos' => $destinos,
        ]);
    }
}
