<?php

namespace App\Models;

use App\Enums\FollowingList;
use App\Models\Concerns\HasReports;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    use HasFactory, HasReports;

    public const TABLE = 'profiles';

    protected $fillable = [
        'user_id',
        'is_public',
        'following_list',
    ];

    protected $casts = [
        'is_public'      => 'boolean',
        'following_list' => FollowingList::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function hidesFollowingList(): bool
    {
        return ($this->following_list ?? FollowingList::default())->isHidden();
    }
}
