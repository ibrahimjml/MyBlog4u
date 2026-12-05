<?php

namespace App\View\Components;

use App\Models\Post;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class UndoPostToast extends Component
{

    public function __construct(
        public string $routeName = 'restore.post',
        public int $seconds = Post::RESCUE_FOR_SECONDS,
    ){}

    public function render(): View|Closure|string
    {
        return view('components.undo-post-toast');
    }

   public function shouldRender(): bool
  {
    $undo = session('undo_post');

    if (! $undo) return false;

    if (now()->timestamp >= ($undo['expires_at'] ?? 0)) {
        session()->forget('undo_post');
        return false;
    }

    return true;
 }
}
