<?php

use App\Models\Category;
use Livewire\Attributes\Rule;
use Livewire\Component;

new class extends Component
{
    #[Rule('required|min:3')]
    public string $name = '';

    public function save(): void
    {
        $this->validate();

        Category::create([
            'name' => $this->name,
        ]);

        $this->reset('name');

        session()->flash('message', 'Categoria criada com sucesso!');
    }

    public function render(): mixed
    {
        return $this->view([
            'categories' => Category::query()->latest()->get(),
        ])->layout('layouts::app');
    }
};
