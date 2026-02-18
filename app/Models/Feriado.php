<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
class Feriado extends Model
{
    //
    use HasFactory, Notifiable;

    protected $fillable = [
        'data',
        'nome',
        'tipo',
        'descricao',
        'uf',
        'codigo_ibge',
        'ano',
    ];
}
