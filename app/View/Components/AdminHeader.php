<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AdminHeader extends Component
{
    public function __construct(
        public string $route,
        public string $linktext = 'Back',
        public string $name = 'search',
        public mixed $value = null,
        public string $placeholder = 'Search here...',
        public string $searchColor = 'bg-gray-600',
        public string $borderColor = 'border-gray-200',
        public string $backgroundColor = 'bg-gradient-to-br from-slate-900 via-slate-800 to-gray-700',
        public ?string $subtitle = null,
    ) {
    }

    public function render(): View
    {
        return view('components.admin-header');
    }
}
