<div>
    <div class="flex w-full h-full justify-center mt-10">
    <div class="w-[600px] border border-base-300 shadow shadow-primary rounded-md p-4">

        <form wire:submit="save" class="flex flex-col gap-2">
            <img class="h-30" src="{{ asset('todolist.jpg') }}">
            <div class="form-control">
                <input type="text" wire:model="employeeName" class="input input-bordered w-full input" placeholder="Puxar Usuário da Sessão Depois" disabled>
            </div>

            @for ($i = 0; $i < 15; $i++)
                <div class="flex items-center gap-2 mb-2">

                    <input type="checkbox" class="checkbox checkbox-xs" />
                    <select wire:model="selected.{{ $i }}" class="select select-primary w-full select-xs">
                        <option value="">Selecione o Produto</option>
                        @foreach ($products as $product)
                            <option value="{{ $product['id'] }}">
                                {{ $product['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endfor


            <div class="flex">
                <a href="{{ route('dashboard.products.index') }}" class="btn btn-primary mt-4 text-white ml-108">Ir Para Estoque</a>
            </div>
        </form>
    </div>
    </div>
</div>
