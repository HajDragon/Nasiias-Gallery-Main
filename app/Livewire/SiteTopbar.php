<?php

namespace App\Livewire;

use Filament\Livewire\Topbar;
use Illuminate\Contracts\View\View;

/** Filament's top bar, restyled to match the public site header. */
class SiteTopbar extends Topbar
{
    public function render(): View
    {
        return view('filament.site-topbar');
    }
}
