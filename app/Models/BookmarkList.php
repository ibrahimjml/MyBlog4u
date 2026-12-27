<?php

namespace App\Models;

use App\Enums\BookmarkList\DefaultBookmarkList;
use App\Models\Concerns\HasReports;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookmarkList extends Model
{
    use HasFactory, HasUuids, HasReports;

    public const TABLE = 'bookmarklists';

    public $primaryKey = 'list_id';
    public $table = self::TABLE;
    protected $fillable = ['user_id', 'name', 'slug', 'description', 'is_public'];
    protected $casts = ['is_public' => 'boolean'];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function resolveRouteBindingQuery($query, $value, $field = null)
    {
        $user = auth()->user();

        $query = $user !== null
            ? $user->bookmarkLists()
            : $query->whereRaw('1 = 0');

        return parent::resolveRouteBindingQuery($query, $value, $field);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function posts()
    {
        return $this->belongsToMany(Post::class, 'bookmarklist_post', 'list_id', 'post_id')
            ->withPivot('note')
            ->withTimestamps();
    }

    public function savers()
    {
        return $this->belongsToMany(User::class, 'bookmarklist_savings', 'list_id', 'user_id')
            ->withTimestamps();
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopePrivate($query)
    {
        return $query->where('is_public', false);
    }

    public function isOwnedBy(?User $user): bool
    {
        return $user !== null && (int) $this->user_id === (int) $user->id;
    }

    public function isDefault(): bool
    {
        return $this->slug === DefaultBookmarkList::default()->slug();
    }

    public static function findOwned(User $user, int $listId): ?self
    {
        return $user->bookmarkLists()->whereKey($listId)->first();
    }

    public static function slugExists(User $user, string $slug): bool
    {
        return $user->bookmarkLists()->where('slug', $slug)->exists();
    }
}
