<?php

namespace App\Livewire\Web\Setting;

use Livewire\Component;
use App\Models\Setting;

class Index extends Component
{
    public $settings = [];

    public function mount()
    {
        $this->loadSettings();
    }

    public function loadSettings()
    {
        $settings = Setting::all()->pluck('value', 'name');

        $this->settings = $settings->mapWithKeys(function ($value, $key) {
            // Jika sudah array, langsung dikembalikan
            if (is_array($value)) {
                return [$key => $value];
            }

            // Jika bukan string, langsung dikembalikan tanpa decode
            if (!is_string($value)) {
                return [$key => $value];
            }

            // Decode JSON hanya jika string
            $decoded = json_decode($value, true);

            // Jika JSON tidak valid, catat error dan tetap gunakan nilai awal
            if (json_last_error() !== JSON_ERROR_NONE) {
                logger()->error('JSON Decode Error: ' . json_last_error_msg(), ['key' => $key, 'data' => $value]);
                return [$key => $value];
            }

            return [$key => $decoded];
        })->toArray();
    }

    public function render()
    {
        return view('livewire.web.setting.index', [
            'settings' => $this->settings
        ]);
    }
}
