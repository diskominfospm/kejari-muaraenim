<?php

namespace App\Livewire\Web\Category;

use Livewire\Component;
use App\Models\Category;

class Show extends Component
{
    public Category $category; // Simpan langsung dalam properti model

    public function mount($slug)
    {
        // Ambil kategori berdasarkan slug dan simpan di properti
        $this->category = Category::with(['beritas' => function ($query) {
            $query->whereDate('tanggal', '<=', now())->latest();
        }])->where('slug', $slug)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.web.category.show', [
            'category' => $this->category // Tidak perlu query ulang
        ]);
    }
}
