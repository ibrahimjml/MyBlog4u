<?php

namespace App\Jobs;

use App\Actions\Search\PersistSearchLogAction;
use App\Enums\SearchScope;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RecordSearchLogJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public readonly int $userId,
        public readonly string $scope,
        public readonly string $query,
        public readonly int $resultsCount,
    ) {
        $this->onQueue('scout');
    }

    public function handle(PersistSearchLogAction $action): void
    {
        $action->execute(
            $this->userId,
            SearchScope::from($this->scope),
            $this->query,
            $this->resultsCount,
        );
    }
}
