<?php

namespace App\Models;

use App\Enums\ReportReason;
use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * @property-read Post|Profile|Comment|BookmarkList|null $reportable
 * @property-read User|null $reporter
 * @property ReportReason $reason
 * @property ReportStatus $status
 */
class Report extends Model
{
    use HasFactory;

    public const TYPE_LABELS = [
        Post::TABLE => 'Post',
        Profile::TABLE => 'Profile',
        Comment::TABLE => 'Comment',
        BookmarkList::TABLE => 'Bookmark List',
    ];

    protected $fillable = [
        'reporter_id',
        'reportable_type',
        'reportable_id',
        'reason',
        'other',
        'status',
    ];

    protected $casts = [
        'reason' => ReportReason::class,
        'status' => ReportStatus::class,
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reportable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getReasonLabelAttribute(): string
    {
        return $this->reason instanceof ReportReason
            ? $this->reason->label()
            : ReportReason::from($this->reason)->label();
    }

    public static function typeOptions(): array
    {
        return self::TYPE_LABELS;
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPE_LABELS[$this->reportable_type]
            ?? Str::headline(class_basename((string) $this->reportable_type));
    }

    public function getReportableTitleAttribute(): string
    {
        $reportable = $this->reportable;

        if (! $reportable) {
            return 'Deleted '.Str::lower($this->type_label);
        }

        return match (true) {
            $reportable instanceof Post => $reportable->title,
            $reportable instanceof Profile => $reportable->user
                ? '@'.$reportable->user->username
                : 'Profile #'.$reportable->getKey(),
            $reportable instanceof Comment => Str::limit($reportable->content, 80),
            $reportable instanceof BookmarkList => $reportable->name,
            default => class_basename($reportable).' #'.$reportable->getKey(),
        };
    }

    public function getReportableContextAttribute(): ?string
    {
        $reportable = $this->reportable;

        return match (true) {
            $reportable instanceof Profile => $reportable->user?->name,
            $reportable instanceof Comment => $reportable->post?->title,
            $reportable instanceof BookmarkList => $reportable->description
                ? Str::limit($reportable->description, 80)
                : null,
            default => null,
        };
    }

    public function getReportableOwnerAttribute(): ?User
    {
        $reportable = $this->reportable;

        return match (true) {
            $reportable instanceof Post,
            $reportable instanceof Profile,
            $reportable instanceof Comment,
            $reportable instanceof BookmarkList => $reportable->user,
            default => null,
        };
    }

    public function getReportableUrlAttribute(): ?string
    {
        $reportable = $this->reportable;

        return match (true) {
            $reportable instanceof Post => Route::has('single.post')
                ? route('single.post', $reportable->slug)
                : null,
            $reportable instanceof Profile => $reportable->user && Route::has('profile.home')
                ? route('profile.home', $reportable->user->username)
                : null,
            $reportable instanceof Comment => $reportable->post && Route::has('single.post')
                ? route('single.post', $reportable->post->slug)
                : null,
            $reportable instanceof BookmarkList => $reportable->user && Route::has('profile.list')
                ? route('profile.list', [
                    'user' => $reportable->user->username,
                    'listSlug' => $reportable->slug,
                ])
                : null,
            default => null,
        };
    }

    public function getReportableImageAttribute(): ?string
    {
        $reportable = $this->reportable;

        return match (true) {
            $reportable instanceof Post => $reportable->image_url,
            $reportable instanceof Profile => $reportable->user?->avatar_url,
            $reportable instanceof Comment => $reportable->post?->image_url,
            $reportable instanceof BookmarkList => $reportable->user?->avatar_url,
            default => null,
        };
    }
}
