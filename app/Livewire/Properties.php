<?php

namespace App\Livewire;

use App\Models\Property;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\UsePagination;
use Livewire\Component;
use Livewire\WithPagination;

#[UsePagination(theme: 'bootstrap')]
class Properties extends Component
{
    use WithPagination;

    public function render(): View
    {
        return view('livewire.properties', [
            'properties' => Property::paginate(),
        ]);
    }
}
