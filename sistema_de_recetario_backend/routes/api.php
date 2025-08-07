<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    RoleController,
    UsuarioController,
    EstadoController,
    RecetaController,
    IngredienteController,
    CategoriaController,
    AuthController,
    PerfilController,
    FollowController,
    Receta_IngredienteController,
    Receta_PasoController,
    ComentarioController,
    LoginController
};

// ----------------------------------
// 🔐 AUTENTICACIÓN
// ----------------------------------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [LoginController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/usuario', [AuthController::class, 'user']); // alias para compatibilidad con el frontend

    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sesión cerrada']);
    });

    Route::get('/me', function (Request $request) {
        return response()->json($request->user());
    });
});

// ----------------------------------
// 👤 PERFIL Y FOLLOW (restringido)
// ----------------------------------
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/perfil/{user}', [PerfilController::class, 'show'])->name('perfil.show');
    Route::get('/perfil/{user}/editar', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil/{user}', [PerfilController::class, 'update'])->name('perfil.update');
    Route::post('/perfil/{user}/follow', [FollowController::class, 'toggleFollow'])->name('perfil.follow');

    // ✅ Rutas correctas para seguidores/siguiendo
    Route::get('/usuarios/{id}/seguidores', [FollowController::class, 'seguidores']);
    Route::get('/usuarios/{id}/siguiendo', [FollowController::class, 'siguiendo']);
});

// ----------------------------------
// 👥 USUARIOS
// ----------------------------------
Route::get('/usuarios', [UsuarioController::class, 'index']);
Route::post('/usuarios', [UsuarioController::class, 'store']);
Route::get('/usuarios/{id}', [UsuarioController::class, 'show']);
Route::put('/usuarios/{id}', [UsuarioController::class, 'update']);
Route::put('/usuarios/{id}/contrasena', [UsuarioController::class, 'updateContrasena']);
Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy']);

// ----------------------------------
// 🛡️ ROLES
// ----------------------------------
Route::get('/roles', [RoleController::class, 'index']);
Route::post('/roles', [RoleController::class, 'store']);
Route::get('/roles/{id}', [RoleController::class, 'show']);
Route::put('/roles/{id}', [RoleController::class, 'update']);
Route::delete('/roles/{id}', [RoleController::class, 'destroy']);

// ----------------------------------
// 🔄 ESTADOS
// ----------------------------------
Route::get('/estados', [EstadoController::class, 'index']);
Route::post('/estados', [EstadoController::class, 'store']);
Route::get('/estados/{id}', [EstadoController::class, 'show']);
Route::put('/estados/{id}', [EstadoController::class, 'update']);
Route::delete('/estados/{id}', [EstadoController::class, 'destroy']);

// ----------------------------------
// 🍽️ RECETAS
// ----------------------------------

// Públicas
Route::get('/recetas', [RecetaController::class, 'index']);
Route::get('/recetas/{id}', [RecetaController::class, 'show']);
Route::get('/recetas/{id}/ingredientes', [RecetaController::class, 'ingredientesPorReceta']);
Route::get('/recetas/{id}/pasos', [RecetaController::class, 'pasosPorReceta']);

// Protegidas
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/recetas', [RecetaController::class, 'store']);
    Route::put('/recetas/{id}', [RecetaController::class, 'update']);
    Route::delete('/recetas/{id}', [RecetaController::class, 'destroy']);
    Route::put('/ingredientes-receta/{id}', [IngredienteController::class, 'updatePorReceta']);


    // 👍 Me gusta
    Route::post('/recetas/{id}/me-gusta', [RecetaController::class, 'like']);
    Route::delete('/recetas/{id}/me-gusta', [RecetaController::class, 'unlike']);

    // 💬 Comentarios
    Route::post('/comentarios', [ComentarioController::class, 'store']);
    Route::delete('/comentarios/{id}', [ComentarioController::class, 'destroy']);
});

// ----------------------------------
// 📂 CATEGORÍAS
// ----------------------------------
Route::get('/categorias', [CategoriaController::class, 'index']);
Route::post('/categorias', [CategoriaController::class, 'store']);
Route::get('/categorias/{id}', [CategoriaController::class, 'show']);
Route::put('/categorias/{id}', [CategoriaController::class, 'update']);
Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy']);

// ----------------------------------
// 🧂 INGREDIENTES Y PASOS
// ----------------------------------
Route::get('/ingredientes', [IngredienteController::class, 'index']);
Route::post('/ingredientes-receta', [Receta_IngredienteController::class, 'store']);
Route::post('/pasos-receta', [Receta_PasoController::class, 'store']);

// ----------------------------------
// ⚙️ CORS: Responder a preflight OPTIONS
// ----------------------------------
Route::options('{any}', function () {
    return response()->json([], 204);
})->where('any', '.*');
