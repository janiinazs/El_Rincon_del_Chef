<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

use App\Models\Role;
use App\Models\Estado;
use App\Models\Receta;
use App\Models\Asignacion;
use App\Models\Comentario;
use App\Models\RecetaMegusta;
use App\Models\RecetaCompartida;
use App\Models\Post;

class Usuario extends Authenticatable
{
    use HasFactory, HasApiTokens, Notifiable;

    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'correo',
        'contrasena',
        'id_rol',
        'id_estado',
        'foto_perfil'
    ];

    protected $hidden = ['contrasena', 'remember_token'];

    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    public function rol()
    {
        return $this->belongsTo(Role::class, 'id_rol');
    }

    public function estado()
    {
        return $this->belongsTo(Estado::class, 'id_estado');
    }

    public function recetas()
    {
        return $this->hasMany(Receta::class, 'id_usuario');
    }

    public function asignaciones()
    {
        return $this->hasMany(Asignacion::class, 'id_usuario');
    }

    public function comentarios()
    {
        return $this->hasMany(Comentario::class, 'id_usuario');
    }

    public function megustas()
    {
        return $this->hasMany(RecetaMegusta::class, 'id_usuario');
    }

    public function compartidas()
    {
        return $this->hasMany(RecetaCompartida::class, 'id_usuario');
    }

    // RELACIONES DE FOLLOW
    public function seguidores()
    {
        return $this->belongsToMany(Usuario::class, 'follows', 'siguiendo_id', 'seguidor_id');
    }

    public function siguiendo()
    {
        return $this->belongsToMany(Usuario::class, 'follows', 'seguidor_id', 'siguiendo_id');
    }

    public function posts()
    {
        return $this->hasMany(Post::class, 'id_usuario');
    }
}
