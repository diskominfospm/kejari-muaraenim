<?php

namespace App\Livewire\Web\Home;

use App\Models\Slider;
use Livewire\Component;
use App\Models\Category;
use App\Models\Berita;

class Index extends Component
{
    protected function getBeritas()
    {
        return Berita::with('category')
            ->whereDate('tanggal', '<=', now())
            ->orderBy('tanggal', 'desc')
            ->limit(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.web.home.index', [

            //get sliders
            'sliders' => Slider::latest()->get(),

            //get categories
            'categories' => Category::latest()->get(),

            // get berita
            'getBeritas' => $this->getBeritas(),

        ]);
    }
}
