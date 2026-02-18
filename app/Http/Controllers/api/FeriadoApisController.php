<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feriado;
use App\Http\Requests\BuscaFeriadoRequest;

class FeriadoApisController extends Controller
{

public function buscaFeriadoNacional(BuscaFeriadoRequest $request, $data)
{
    return response()->json(
        Feriado::where('data', '=', $data)->get(),
        200
    );
}



}
