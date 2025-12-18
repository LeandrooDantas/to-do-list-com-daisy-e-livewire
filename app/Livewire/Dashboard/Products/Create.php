<?php

namespace App\Livewire\Dashboard\Products;

use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Products;

class Create extends Component
{
    public string $name;
    public string $brand;
    public float $price;
    public int $quantity;

    #[Title('Adicionar Produto')]
    #[Layout('components.layouts.app')]
    public function render(): View
    {
        return view('livewire.dashboard.products.create');

    }

    public function save(): void
    {
        $this->validate([
            'name' => ['required','string','min:3','max:255','unique:products,name'],
            'brand' => ['required','string','min:3','max:255'],
            'price' => ['required','numeric','min:1'],
            'quantity' => ['required','numeric','min:1','max:100'],
        ]);

        $products = Products::create([
            'name' => $this->name,
            'brand' => $this->brand,
            'price' => $this->price,
            'quantity' => $this->quantity,
        ]);

        session()->flash('toast', [
            'type' => 'success',
            'message' => 'Produto criado com sucesso!',
        ]);

        // Redirecionar para a listagem
        $this->redirectRoute('dashboard.products.index');
    }
}
