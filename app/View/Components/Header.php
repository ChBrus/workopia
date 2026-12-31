<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class Header extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        // Generate the URL for the avatar
        $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name);

        return view('components.header', compact('avatarUrl'));
    }
}
