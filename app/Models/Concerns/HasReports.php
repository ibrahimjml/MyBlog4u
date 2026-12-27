<?php

namespace App\Models\Concerns;

use App\Models\Report;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasReports
{
    public static function bootHasReports(): void
    {
        static::deleting(function (Model $model): void {
            $model->reports()->get()->each->delete();
        });
    }

    public function reports(): MorphMany
    {
        return $this->morphMany(Report::class, 'reportable');
    }
}
