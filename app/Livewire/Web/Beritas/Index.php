<?php

namespace App\Livewire\Web\Beritas;

use Livewire\Component;
use App\Models\Berita;
use App\Models\Category;
use Illuminate\Support\Facades\Request;

class Index extends Component
{
    public function render()
    {
        // GET BERITA (hanya berita yang sudah waktunya terbit)
        $beritas = Berita::query()
            ->with('category')
            ->when(Request::has('search'), function ($query) {
                $query->where('title', 'like', '%' . Request::input('search') . '%');
            })
            ->whereDate('tanggal', '<=', now()) // Hanya berita yang sudah boleh tayang
            ->orderBy('tanggal', 'desc')
            ->simplePaginate(3);

        // GET CATEGORIES dengan berita yang hanya menampilkan yang sudah waktunya terbit
        $categories = Category::with(['beritas' => function ($query) {
            $query->whereDate('tanggal', '<=', now()) // Pastikan berita dalam kategori juga difilter
                ->orderBy('tanggal', 'desc');
        }])->get();

        return view('livewire.web.beritas.index', compact('beritas', 'categories'));
    }
}
