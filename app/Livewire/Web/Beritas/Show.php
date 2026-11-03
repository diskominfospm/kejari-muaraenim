<?php

namespace App\Livewire\Web\Beritas;

use Livewire\Component;
use App\Models\Berita;
use App\Models\Category;

class Show extends Component
{

    public $slug;

    public function mount($slug)
    {
        $this->slug = $slug;
    }


    public function render()
    {
        // get berita by slug
        $berita = Berita::query()
            ->with('category')
            ->where('slug', $this->slug)
            ->firstOrFail();
        $berita->view = $berita->view+ 1;
        $berita->save();
        $categories = Category::with('beritas')->get();

        return view('livewire.web.beritas.show', compact('berita', 'categories'));
    }
}
