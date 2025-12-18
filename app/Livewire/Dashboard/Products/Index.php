<?php

namespace App\Livewire\Dashboard\Products;

use App\Models\Products;
use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Index extends Component
{
    #[Title('Produtos')]
    #[Layout('components.layouts.app')]
    public function render(): View
    {
        return view('livewire.dashboard.products.index', [
            'products' => Products::paginate(10)]);
    }

    public function delete(int $id): void
    {
        $product = Products::findOrFail($id);
        $product->delete();

        session()->flash('toast', [
            'type' => 'success',
            'message' => 'Produto removido com sucesso.',
        ]);

        redirect()->route('dashboard.products.index');
    }
}
