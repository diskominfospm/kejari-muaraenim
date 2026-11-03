<?php

namespace App\Livewire\Web\Navigation;

use Livewire\Component;
use App\Models\Navigation;
use HTMLPurifier;
use HTMLPurifier_Config;

class Show extends Component
{
    public $navigation;
    public $submenus;

    public function mount($slug)
    {
        // Ambil data navigation dengan submenu (children)
        $this->navigation = Navigation::with('children')->where('slug', $slug)->firstOrFail();

        // Bersihkan HTML dari tag kosong
        $this->navigation->keterangan = $this->cleanHTML($this->navigation->keterangan);

        // Ambil submenu
        $this->submenus = $this->navigation->children;
    }

    /**
     * Membersihkan HTML dan memastikan hanya tag yang diizinkan tetap ada
     */
    private function cleanHTML($html)
    {
        if (empty($html)) {
            return '';
        }

        // Hapus paragraf kosong
        $html = preg_replace('/<p>(\s|&nbsp;)*<\/p>/', '', $html);

        // Bersihkan dengan HTML Purifier
        $config = HTMLPurifier_Config::createDefault();
        $config->set('HTML.Allowed', 'p,br,strong,em,u,b,i,a[href|target],table[class],ul,ol,li,h1,h2,h3,h4,h5,h6,span,div,table,tr,td,th,thead,tbody,tfoot,img[src|alt|width|height|style]');
        $config->set('CSS.AllowedProperties', 'text-align,float,width,height,color,background-color,border,table');
        $config->set('HTML.SafeIframe', true);
        $config->set('URI.SafeIframeRegexp', '%^(https?:)?//(www\.youtube\.com/embed/|player\.vimeo\.com/video/)%');

        $purifier = new HTMLPurifier($config);

        return $purifier->purify($html);
    }


    public function render()
    {
        return view('livewire.web.navigation.show', [
            'navigation' => $this->navigation,
            'submenus' => $this->submenus,
        ]);
    }
}
