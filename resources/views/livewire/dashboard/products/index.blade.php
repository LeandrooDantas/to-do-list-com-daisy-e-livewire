<div>
    <div class="flex justify-center">
        <div class="w-full max-w-xl mt-10 mb-10 border border-base-300 rounded-xl p-8 bg-white shadow-lg">
            <div class="w-full flex justify-between">
                <a href="{{ route('todolist') }}" class="btn btn-primary">Ir Para TDL</a>
                <a href="{{ route('dashboard.products.create') }}" class="btn btn-primary">Adicionar Novo </a>
                <input type="text" placeholder="Procurar" wire:model.live="search" class="input input-bordered w-24 md:w-auto" />

            </div>
        <table class="table">
            <thead>
            <tr>
                <th>Nome</th>
                <th>Preço</th>
                <th>Quantidade</th>
                <th>Ações</th>
            </tr>
            </thead>
            <tbody>
            @forelse($products as $product)
                <tr>
                    <td> {{$product->name}} </td>
                    <td> {{$product->price}} </td>
                    <td> {{$product->quantity}} </td>
                    <td>
                        <div class="flex gap-2">
                            <a class="btn btn-sm btn-primary text-white" href="{{route('dashboard.products.update',['id'=>$product->id])}}">Editar</a>
                            <button wire:click="delete({{ $product->id }})" wire:confirm="Você realmente quer excluir o token?"
                                    class="btn btn-md btn-outline btn-error btn-sm">Excluir</button>
                        </div>
                    </td>
                </tr>
            @empty

                <tr>
                    <td colspan="4" class="text-center py-4">
                        Nenhum produto cadastrado.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
            <div class="mt-4">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
