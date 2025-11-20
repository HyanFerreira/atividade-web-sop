<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f5f5f5;
        }
        .page {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 15px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        .card {
            background: #fff;
            padding: 20px 24px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .row {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }
        .field {
            flex: 1 1 200px;
            margin-top: 10px;
        }
        label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 3px;
        }
        input {
            width: 100%;
            padding: 6px 8px;
            box-sizing: border-box;
            border-radius: 4px;
            border: 1px solid #cbd5e1;
        }
        .btn {
            margin-top: 20px;
            padding: 8px 16px;
            background: #0f766e;
            border: none;
            border-radius: 4px;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }
        .btn:hover {
            background: #0d635d;
        }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 8px 10px;
            border-radius: 4px;
            margin-bottom: 10px;
        }
        .erro {
            display: block;
            margin-top: 2px;
            font-size: 0.8rem;
            color: #b91c1c;
        }
        h2 {
            margin-top: 18px;
            margin-bottom: 6px;
        }
    </style>
    @livewireStyles
</head>
<body>
<div class="page">
    <h1>Cadastro de Usuário</h1>

    <div style="text-align:center; margin-bottom: 15px;">
        <a href="{{ route('export.enderecos') }}" target="_blank">Baixar CSV de Endereços</a> |
        <a href="{{ route('export.documentos') }}" target="_blank">Ver JSON de Documentos</a> |
        <a href="{{ route('export.usuarios') }}" target="_blank">Baixar PDF de Usuários</a>
    </div>

    @livewire('usuario-form')
</div>

@livewireScripts
</body>
</html>
