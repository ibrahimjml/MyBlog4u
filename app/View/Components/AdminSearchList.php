<?php

namespace App\View\Components;

use App\Helpers\AdminMenuHelper;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AdminSearchList extends Component
{
    public function render(): View|Closure|string
    {
        return view('components.admin-search-list', [
            'groups' => AdminMenuHelper::getMenuGroups(),
        ]);
    }
}
