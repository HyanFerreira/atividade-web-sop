<?php

namespace App\Livewire;

use App\Models\Documento;
use App\Models\Endereco;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class UsuarioForm extends Component
{
    // Dados do usuário
    public $nome;
    public $email;
    public $data_nascimento;

    // Endereço
    public $logradouro;
    public $numero;
    public $bairro;
    public $cidade;
    public $estado;
    public $cep;

    // Documento
    public $doc_tipo;
    public $doc_numero;
    public $doc_orgao_emissor;
    public $doc_data_emissao;

    public $mensagem;

    protected $rules = [
        'nome' => 'required|string|max:150',
        'email' => 'required|email|max:150',
        'data_nascimento' => 'nullable|date',

        'logradouro' => 'required|string|max:150',
        'numero' => 'nullable|string|max:10',
        'bairro' => 'nullable|string|max:100',
        'cidade' => 'required|string|max:100',
        'estado' => 'required|string|size:2',
        'cep' => 'nullable|string|max:9',

        'doc_tipo' => 'required|string|max:50',
        'doc_numero' => 'required|string|max:50',
        'doc_orgao_emissor' => 'nullable|string|max:50',
        'doc_data_emissao' => 'nullable|date',
    ];

    public function salvar()
    {
        $this->validate();

        DB::transaction(function () {
            // cria usuário
            $usuario = Usuario::create([
                'nome' => $this->nome,
                'email' => $this->email,
                'data_nascimento' => $this->data_nascimento ?: null,
            ]);

            // cria endereço vinculado
            Endereco::create([
                'usuario_id' => $usuario->id,
                'logradouro' => $this->logradouro,
                'numero' => $this->numero,
                'bairro' => $this->bairro,
                'cidade' => $this->cidade,
                'estado' => strtoupper($this->estado),
                'cep' => $this->cep,
            ]);

            // cria documento vinculado
            Documento::create([
                'usuario_id' => $usuario->id,
                'tipo' => $this->doc_tipo,
                'numero' => $this->doc_numero,
                'orgao_emissor' => $this->doc_orgao_emissor,
                'data_emissao' => $this->doc_data_emissao ?: null,
            ]);
        });

        $this->reset([
            'nome', 'email', 'data_nascimento',
            'logradouro', 'numero', 'bairro', 'cidade', 'estado', 'cep',
            'doc_tipo', 'doc_numero', 'doc_orgao_emissor', 'doc_data_emissao',
        ]);

        $this->mensagem = 'Usuário cadastrado com sucesso!';
    }

    public function render()
    {
        return view('livewire.usuario-form');
    }
}
