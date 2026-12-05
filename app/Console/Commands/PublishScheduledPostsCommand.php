<?php

namespace App\Console\Commands;

use App\Jobs\PublishScheduledPostJob;
use App\Models\Post;
use Illuminate\Console\Command;

class PublishScheduledPostsCommand extends Command
{
    protected $signature = 'posts:publish-scheduled';

    protected $description = 'Queue due scheduled posts for publishing.';

    public function handle(): int
    {
        $batchSize = max(1, (int) config('posts.scheduled_publishing.batch_size', 500));
        $queued = 0;

        Post::query()
            ->due()
            ->select(['id'])
            ->chunkById($batchSize, function ($posts) use (&$queued) {
                foreach ($posts as $post) {
                    PublishScheduledPostJob::dispatch($post->id);
                    $queued++;
                }
            });

        $this->info("Queued {$queued} scheduled post(s) for publishing.");

        return self::SUCCESS;
    }
}
