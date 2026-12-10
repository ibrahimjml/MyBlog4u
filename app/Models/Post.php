<?php

namespace App\Models;


use App\Builders\PostBuilder;
use App\Enums\PostStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Laravel\Scout\Searchable;

class Post extends Model
{
  use HasFactory,Searchable;

  public const RESCUE_FOR_SECONDS = 30;

  protected $fillable = [
    'title',
    'slug',
    'short_excerpt',
    'description',
    'status',
    'user_id',
    'image_path',
    'is_featured',
    'is_pinned',
    'pinned_at',
    'is_reported',
    'report_count',
    'likes_count',
    'views',
    'allow_comments',
    'published_at',
    'scheduled_at',
    'banned_at',
    'trashed_at'
  ];
  protected $attributes = [
    'status' => PostStatus::PUBLISHED->value,
  ];
   protected $casts = [
        'is_pinned' => 'boolean',
        'pinned_at' => 'datetime',  
        'published_at' => 'datetime',  
        'scheduled_at' => 'datetime',  
        'banned_at' => 'datetime',  
        'trashed_at' => 'datetime',  
        'status' => PostStatus::class
    ];
  public function newEloquentBuilder($query): PostBuilder
    {
        return new PostBuilder($query);
    }
  public function user()
  {  
    return $this->belongsTo(User::class, 'user_id');
  }

  public function likes(){
    return $this->hasMany(Like::class);
  }
  public function hashtags(){
    return $this->belongsToMany(Hashtag::class,'post_hashtag')
                 ->where('status',\App\Enums\TagStatus::ACTIVE);
  }
    public function allHashtags(){
    return $this->belongsToMany(Hashtag::class,'post_hashtag');
  }
  public function categories()
  {
    return $this->belongsToMany(Category::class,'post_category');
  }
  public function views()
  {
    return $this->hasMany(ProfileView::class);
  }
  public function viewers()
  {
    return $this->belongsToMany(User::class,'post_views','post_id','viewer_id');
  }
  public function reports()
  {
    return $this->hasMany(PostReport::class);
  }

  public function lists()
 {
    return $this->belongsToMany(BookmarkList::class, 'bookmarklist_post', 'post_id', 'list_id')
        ->withPivot('note')
        ->withTimestamps();
 }

  public function toSearchableArray()
  {
    return [
      'id' =>$this->id,
      'title'=>$this->title,
      'description'=>$this->description,
      'hashtags' => $this->hashtags->pluck('name')->implode(' '),
    ];
  }

  public function shouldBeSearchable(): bool
  {
    return $this->status === PostStatus::PUBLISHED && $this->trashed_at === null;
  }

  public function is_liked(){
    return $this->likes()->where('user_id',auth()->user()->id)->exists();
  }

  public function scopeFeatured($query)
  {
    return  $query->where('is_featured', true);
  }
  public function scopeEnabled($query)
  {
    return  $query->where('allow_comments', true);
  }
  public function scopeStatus($query, $status)
  {
    return  $query->where('status', $status);
  }
  public function scopePublished($query)
  {
    return  $query->where('status', PostStatus::PUBLISHED->value)
                  ->whereNull('trashed_at')
                  ->whereHas('user', fn ($q) => $q->where('is_blocked', false));
  }
  public function scopeNotTrashed($query)
  {
    return  $query->whereNull('trashed_at');
  }
  public function scopeDraft($query)
  {
    return  $query->where('status', PostStatus::DRAFT->value);
  }
  public function scopePending($query)
  {
    return  $query->where('status', PostStatus::PENDING->value);
  }
  public function scopeScheduled($query)
  {
    return  $query->where('status', PostStatus::SCHEDULED->value);
  }
  public function scopeDue($query)
  {
    return  $query->scheduled()
                  ->notTrashed()
                  ->whereNotNull('scheduled_at')
                  ->where('scheduled_at', '<=', now());
  }
  public function getImageUrlAttribute()
{
    return $this->image_path 
        ? Storage::url( 'uploads/' .$this->image_path)
        : route('posts.cover', ['type' => 'cover', 'post' => $this->slug]).'?v='.($this->updated_at?->timestamp ?? time());
}
  public function comments(){
    return $this->hasMany(Comment::class)
                ->whereNull('parent_id')
                ->orderBy('created_at','DESC');
  }
  
  public function totalcomments(){
    return $this->hasMany(Comment::class, 'post_id');
  }

  protected function readingMinutes(): Attribute
      {
          return Attribute::make(
              get: function () {
                  $text = strip_tags(($this->description ?? '') . ' ' . ($this->short_excerpt ?? ''));
                  $words = str_word_count($text);
                  
                  return max(1, (int) ceil($words / 200));
              }
          );
      }

}
