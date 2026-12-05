<?php

namespace App\View\Components;

use App\Enums\PostStatus;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatusBanner extends Component
{
    public function __construct(public Post $post) {}

    public function render(): View
    {
        return view('components.status-banner', [
            'banner' => $this->bannerData(),
        ]);
    }

    protected function bannerData(): ?array
    {
        return match ($this->post->status) {
            PostStatus::DRAFT => [
                'icon' => 'fa-exclamation-triangle',
                'label' => 'Draft',
                'message' => 'This secure URL is only visible to you.',
                'linkText' => 'Edit to publish',
                'linkRoute' => fn () => route('edit.post', $this->post->slug),
            ],
            PostStatus::SCHEDULED => [
                'icon' => 'fa-clock',
                'label' => 'Scheduled',
                'message' => 'This secure URL is only visible to you. It will be published on',
                'linkText' => 'Change schedule',
                'linkRoute' => fn () => route('edit.post', $this->post->slug),
                'showScheduledAt' => true,
            ],
            PostStatus::PENDING => [
                'icon' => 'fa-exclamation-triangle',
                'label' => 'Pending review',
                'message' => 'This secure URL is only visible to you. It will be published when approved.',
                'linkText' => 'Return to dashboard',
                'linkRoute' => fn () => route('dashboard.index'),
            ],
            default => null,
        };
    }
}