<?php

namespace App\View\Composers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HeaderComposer
{
    public function compose(View $view)
    {
        $balance = Auth::user()->wallet?->balance ?? 0;
        $view->with("balance", $balance);
    }
}