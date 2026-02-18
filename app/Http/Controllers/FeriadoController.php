<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\Feriado;
use Illuminate\Http\JsonResponse;
class FeriadoController extends Controller
{



public function feriadosNacionais()
{
    $response = Http::withToken(env('API_FERIADO'))
       ->get('https://www.feriadosapi.com/api/v1/feriados/nacionais?ano=2026');

    $feriadosApi = $response->json();



foreach ($feriadosApi['feriados'] as &$feriado) {
       $feriado['ano'] = $feriadosApi['ano'];

    Feriado::updateOrCreate(
    ['id' => $feriado['id']], // condição
    [
        'data' => str_replace('/', '-', $feriado['data']),
        'nome' => $feriado['nome'],
        'tipo' => $feriado['tipo'],
        'descricao' => $feriado['descricao'],
        'uf' => $feriado['uf'],
        'codigo_ibge' => $feriado['codigo_ibge'],
        'ano' => $feriado['ano'],
    ]
);

}

//$populaNacional = Feriado::update([$feriadosApi['feriados']]);

    return view('welcome', compact('feriado'));
}



}


