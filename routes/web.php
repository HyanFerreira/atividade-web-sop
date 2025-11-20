<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExportController;

Route::get('/', function () {
    return view('usuario');
});

// CSV dos endereços
Route::get('/export/enderecos-csv', [ExportController::class, 'enderecosCsv'])->name('export.enderecos');

// JSON dos documentos
Route::get('/export/documentos-json', [ExportController::class, 'documentosJson'])->name('export.documentos');

// PDF com nomes dos usuários
Route::get('/export/usuarios-pdf', [ExportController::class, 'usuariosPdf'])->name('export.usuarios');
