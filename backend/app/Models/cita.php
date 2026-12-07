<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cita extends Model
{
    protected $fillable = [
        'paciente_id',
        'fecha',
        'hora_inicio',
        'hora_fin','motivo',
        'estado','recordatorio_enviado'
    ];
    public function paciente()
    {
        return $this->belongsTo(User::class, 'paciente_id');
    }
    public function informe (){
        return $this->hasOne(informe::class,'cita_id');
    }
}
