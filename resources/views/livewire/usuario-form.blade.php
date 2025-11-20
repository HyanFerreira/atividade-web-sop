<div class="card">
    <form wire:submit.prevent="salvar">
        @if ($mensagem)
            <div class="alert-success">
                {{ $mensagem }}
            </div>
        @endif

        <h2>Dados do Usuário</h2>
        <div class="row">
            <div class="field">
                <label>Nome *</label>
                <input type="text" wire:model="nome">
                @error('nome') <span class="erro">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label>E-mail *</label>
                <input type="email" wire:model="email">
                @error('email') <span class="erro">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="row">
            <div class="field">
                <label>Data de nascimento</label>
                <input type="date" wire:model="data_nascimento">
                @error('data_nascimento') <span class="erro">{{ $message }}</span> @enderror
            </div>
        </div>

        <h2>Endereço</h2>
        <div class="row">
            <div class="field">
                <label>Logradouro *</label>
                <input type="text" wire:model="logradouro">
                @error('logradouro') <span class="erro">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label>Número</label>
                <input type="text" wire:model="numero">
                @error('numero') <span class="erro">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="row">
            <div class="field">
                <label>Bairro</label>
                <input type="text" wire:model="bairro">
                @error('bairro') <span class="erro">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label>Cidade *</label>
                <input type="text" wire:model="cidade">
                @error('cidade') <span class="erro">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="row">
            <div class="field">
                <label>Estado (UF) *</label>
                <input type="text" wire:model="estado" maxlength="2">
                @error('estado') <span class="erro">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label>CEP</label>
                <input type="text" wire:model="cep">
                @error('cep') <span class="erro">{{ $message }}</span> @enderror
            </div>
        </div>

        <h2>Documento</h2>
        <div class="row">
            <div class="field">
                <label>Tipo (RG, CPF...)*</label>
                <input type="text" wire:model="doc_tipo">
                @error('doc_tipo') <span class="erro">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label>Número *</label>
                <input type="text" wire:model="doc_numero">
                @error('doc_numero') <span class="erro">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="row">
            <div class="field">
                <label>Órgão Emissor</label>
                <input type="text" wire:model="doc_orgao_emissor">
                @error('doc_orgao_emissor') <span class="erro">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label>Data de Emissão</label>
                <input type="date" wire:model="doc_data_emissao">
                @error('doc_data_emissao') <span class="erro">{{ $message }}</span> @enderror
            </div>
        </div>

        <button type="submit" class="btn">
            Salvar
        </button>
    </form>
</div>
