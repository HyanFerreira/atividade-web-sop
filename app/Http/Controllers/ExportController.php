<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Endereco;
use App\Models\Usuario;
use Illuminate\Http\Response;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    // 1) CSV dos endereços dos usuários
    public function enderecosCsv()
    {
        $fileName = 'enderecos_usuarios.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');

            // Cabeçalho
            fputcsv($handle, [
                'Usuario',
                'Email',
                'Logradouro',
                'Numero',
                'Bairro',
                'Cidade',
                'Estado',
                'CEP',
            ], ';');

            $enderecos = Endereco::with('usuario')->get();

            foreach ($enderecos as $endereco) {
                fputcsv($handle, [
                    $endereco->usuario->nome ?? '',
                    $endereco->usuario->email ?? '',
                    $endereco->logradouro,
                    $endereco->numero,
                    $endereco->bairro,
                    $endereco->cidade,
                    $endereco->estado,
                    $endereco->cep,
                ], ';');
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    // 2) JSON dos documentos
    public function documentosJson()
    {
        $documentos = Documento::with('usuario:id,nome,email')->get()->map(function ($doc) {
            return [
                'usuario' => [
                    'id'    => $doc->usuario->id,
                    'nome'  => $doc->usuario->nome,
                    'email' => $doc->usuario->email,
                ],
                'tipo'          => $doc->tipo,
                'numero'        => $doc->numero,
                'orgao_emissor' => $doc->orgao_emissor,
                'data_emissao'  => optional($doc->data_emissao)->format('Y-m-d'),
            ];
        });

        return response()->json($documentos);
    }

    // 3) PDF com nomes de usuários
    public function usuariosPdf()
    {
        $usuarios = Usuario::orderBy('nome')->get();

        $pdf = Pdf::loadView('pdf.usuarios', compact('usuarios'));

        return $pdf->download('usuarios.pdf');
    }
}
