<div>
    @if (session()->has('message'))
        <div style="color: green; margin-bottom: 15px; font-weight: bold;">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit="save">
        <div>
            <label for="name">Nome da Categoria:</label>
            
            <input type="text" id="name" wire:model="name" placeholder="Ex: Eletrônicos">
            
            @error('name') 
                <span style="color: red; display: block; margin-top: 5px;">{{ $message }}</span> 
            @enderror
        </div>

        <button type="submit" style="margin-top: 10px; padding: 5px 10px;">Salvar Categoria</button>
    </form>

    <hr style="margin: 20px 0;">

    <h3>Categorias Cadastradas:</h3>
    <ul>
        @forelse($categories as $category)
            <li>{{ $category->name }}</li>
        @empty
            <li>Nenhuma categoria cadastrada ainda.</li>
        @endforelse
    </ul>
</div>