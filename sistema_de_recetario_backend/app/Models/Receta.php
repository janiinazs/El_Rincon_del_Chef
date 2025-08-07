<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Usuario;
use App\Models\Ingrediente;
use App\Models\RecetaPaso;
use App\Models\RecetaImagen;
use App\Models\RecetaVideo;
use App\Models\Comentario;
use App\Models\ContactoReceta;
use App\Models\RecetaMegusta;
use App\Models\RecetaCompartida;

class Receta extends Model
{
    protected $table = 'recetas';
    protected $primaryKey = 'id_receta';

    protected $fillable = [
        'titulo',
        'descripcion',
        'id_usuario',
        'imagen',
    ];

    public $timestamps = true;

    /** RELACIONES **/

    // Usuario que creó la receta
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    // Ingredientes asociados con cantidad desde tabla pivote
    public function ingredientes()
    {
        return $this->belongsToMany(Ingrediente::class, 'receta_ingredientes', 'id_receta', 'id_ingrediente')
                    ->withPivot('cantidad');
    }

    // Pasos secuenciales de la receta
    public function pasos()
    {
        return $this->hasMany(RecetaPaso::class, 'id_receta')->orderBy('numero_orden');
    }

    // Imágenes extra asociadas
    public function imagenes()
    {
        return $this->hasMany(RecetaImagen::class, 'id_receta');
    }

    // Videos asociados a la receta
    public function videos()
    {
        return $this->hasMany(RecetaVideo::class, 'id_receta');
    }

    // Comentarios que los usuarios han dejado
    public function comentarios()
    {
        return $this->hasMany(Comentario::class, 'id_receta');
    }

    // Contactos (sugerencias, reportes, etc.)
    public function contactos()
    {
        return $this->hasMany(ContactoReceta::class, 'id_receta');
    }

    // Likes / "Me gusta"
    public function megustas()
    {
        return $this->hasMany(RecetaMegusta::class, 'id_receta');
    }

    // Recetas que han sido compartidas por usuarios
    public function compartidas()
    {
        return $this->hasMany(RecetaCompartida::class, 'id_receta');
    }
}
