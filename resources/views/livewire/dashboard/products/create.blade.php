<div>
    <div class="flex h-full items-center justify-center">
        <div class="w-full max-w-xl mt-10 mb-10 border border-base-300 rounded-xl p-8 bg-white shadow-lg">
            <div>
            <a href="{{ route('dashboard.products.index') }}" class="btn btn-primary">Voltar</a>
            </div>
                <label for="text" class="label">Nome</label>
                <input type="text" wire:model="name" class="input input-bordered w-full" placeholder="Nome do Produto">
                <label for="text" class="label">Marca</label>
                <input type="text" wire:model="brand" class="input input-bordered w-full" placeholder="Marca do Produto">
                <label for="float" class="label">Preço</label>
                <input type="number" wire:model="price" class="input input-bordered w-full" placeholder="Preço do Produto">
                <label for="integer" class="label">Quantidade</label>
                <input type="number" wire:model="quantity" class="input input-bordered w-full" placeholder="Quantidade em Estoque">

                <button type="submit" class="btn btn-primary w-full mt-3" wire:click="save">Salvar</button>
        </div>
    </div>
</div>
