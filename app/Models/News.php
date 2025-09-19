<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
        'tags',
        'status',
        'user_id',
        'published_at'
    ];

    // Accessor untuk array tags
    public function getTagsArrayAttribute()
    {
        return $this->tags ? array_map('trim', explode(',', $this->tags)) : [];
    }

    protected $casts = [
        'published_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($news) {
            if (empty($news->slug)) {
                $news->slug = $news->generateUniqueSlug();
            }
        });
    }

    /**
     * Generate unique slug
     */
    public function generateUniqueSlug()
    {
        $slug = Str::slug($this->title);
        $originalSlug = $slug;
        $counter = 1;
        
        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                    ->whereNull('deleted_at');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft')
                    ->whereNull('deleted_at');
    }

    public function getExcerptAttribute()
    {
        return Str::limit(strip_tags($this->content), 150);
    }

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/default-news.jpg');
    }

    /**
     * Check if news is actually published
     */
    public function isActuallyPublished()
    {
        return $this->status === 'published' && is_null($this->deleted_at);
    }

    /**
     * Get formatted status for display (returns text only, HTML should be in view)
     */
    public function getStatusBadgeAttribute()
    {
        if ($this->isActuallyPublished()) {
            return 'Published';
        } elseif ($this->status === 'draft') {
            return 'Draft';
        } else {
            return 'Unknown';
        }
    }

    /**
     * Get status badge class for styling
     */
    public function getStatusBadgeClassAttribute()
    {
        if ($this->isActuallyPublished()) {
            return 'bg-success';
        } elseif ($this->status === 'draft') {
            return 'bg-warning';
        } else {
            return 'bg-secondary';
        }
    }

    /**
     * Render status badge HTML
     */
    public function renderStatusBadge()
    {
        return view('components.status-badge', ['status' => $this->status])->render();
    }
}
