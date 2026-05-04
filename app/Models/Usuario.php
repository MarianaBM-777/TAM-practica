<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    // Nombre de la tabla
    protected $table = 'usuarios';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'estado',
        'fecha_registro',
        'name',
        'identificacion',
        'email',
        'password',
        'user_name',
        'rol_id',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class, 'rol_id'); // o el nombre de tu FK
    }
    
}
