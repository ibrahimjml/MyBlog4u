<?php

namespace App\Models;

use App\Enums\SearchScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SearchLog extends Model
{
    use MassPrunable;

    protected $fillable = ['user_id', 'scope', 'query', 'results_count'];

    protected $casts = [
        'scope' => SearchScope::class,
        'results_count' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForScope(Builder $query, ?SearchScope $scope): Builder
    {
        return $query->when(
            $scope && $scope !== SearchScope::All,
            fn (Builder $query): Builder => $query->where('scope', $scope->value),
        );
    }

    public function prunable(): Builder
    {
        return static::query()->where('created_at', '<=', now()->subDays(90));
    }
}
