<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DatabaseSchemaController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\PostulanteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\StripePaymentController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
Route::post('/registro', [AuthController::class, 'register'])->name('register.post');
Route::get('/registro-postulantes', [PostulanteController::class, 'publicCreate'])->name('postulantes.public.create');
Route::post('/registro-postulantes', [PostulanteController::class, 'publicStore'])->name('postulantes.public.store');
Route::get('/registro-postulantes/confirmacion-pago/{inscripcion}', [PostulanteController::class, 'showPaymentConfirmation'])->name('postulantes.public.payment');
Route::post('/registro-postulantes/confirmacion-pago/{inscripcion}/checkout', [StripePaymentController::class, 'createCheckoutSession'])->name('stripe.checkout');
Route::get('/pago/stripe/exitoso', [StripePaymentController::class, 'success'])->name('stripe.success');
Route::get('/pago/stripe/cancelado/{inscripcion}', [StripePaymentController::class, 'cancel'])->name('stripe.cancel');
Route::post('/stripe/webhook', [StripePaymentController::class, 'webhook'])->name('stripe.webhook');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/recuperar-password', [AuthController::class, 'showRecoverPassword'])->name('password.recover');
Route::post('/recuperar-password', [AuthController::class, 'recoverPassword'])->name('password.recover.post');

Route::middleware('auth')->group(function () {
    Route::get('/mi-perfil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/mi-perfil/informacion', [ProfileController::class, 'updateInformation'])->name('profile.information.update');
    Route::put('/mi-perfil/foto', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');

    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
    Route::get('/dashboard/asistente', [DashboardController::class, 'asistente'])->name('dashboard.asistente');
    Route::get('/dashboard/coordinador', [DashboardController::class, 'coordinador'])->name('dashboard.coordinador');
    Route::get('/dashboard/docente', [DashboardController::class, 'docente'])->name('dashboard.docente');
    Route::get('/dashboard/postulante', [DashboardController::class, 'postulante'])->name('dashboard.postulante');
    Route::get('/dashboard/autoridad', [DashboardController::class, 'autoridad'])->name('dashboard.autoridad');
    Route::get('/esquema-base-datos', [DatabaseSchemaController::class, 'index'])->name('database.schema');

    Route::get('/postulantes/exportar/reporte', [PostulanteController::class, 'export'])->name('postulantes.export');
    Route::resource('postulantes', PostulanteController::class);
    Route::resource('grupos', GrupoController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::post('/postulantes/{postulante}/requisitos/{requisito}', [PostulanteController::class, 'updateRequirement'])
        ->name('postulantes.requisitos.update');

    Route::resource('notas', NotaController::class)->except(['show', 'destroy']);
    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/create', [UsuarioController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
    Route::get('/usuarios/{usuario}', [UsuarioController::class, 'show'])->name('usuarios.show');
    Route::post('/usuarios/{usuario}/estado', [UsuarioController::class, 'toggleState'])->name('usuarios.estado');
    Route::post('/usuarios/{usuario}/rol', [UsuarioController::class, 'assignRole'])->name('usuarios.rol');
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
});
