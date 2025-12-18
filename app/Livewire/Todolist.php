<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Products;

class Todolist extends Component
{
    public array $products = [];
    public array $selected = [];

    #[Layout('components.layouts.app')]
    #[Title('TodoList')]
    public function render()
    {
        return view('livewire.todolist');
    }

    public function mount(): void
    {
        $this->products = Products::all()->toArray();
    }
}
