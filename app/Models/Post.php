<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $table = 'posts';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $connection = 'wordpress';

    protected $fillable = [
        'post_title',
        'post_content',
        'post_status',
        'post_type',
        'post_name',
        'post_date',
        'post_modified'
    ];

    /**
     * Get all post meta fields
     */
    public function meta()
    {
        return $this->hasMany(PostMeta::class, 'post_id', 'ID');
    }

    /**
     * Get schedules for event posts
     */
    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'event_id', 'ID');
    }

    /**
     * Get term relationships (for taxonomy filtering).
     */
    public function termRelationships()
    {
        return $this->hasMany(TermRelationship::class, 'object_id', 'ID');
    }

    /**
     * Get the post type instance
     */
    public static function type($type)
    {
        return static::where('post_type', $type);
    }

    /**
     * Get events
     */
    public static function events()
    {
        return static::type('event');
    }

    /**
     * Scope a query to only include published posts
     */
    public function scopePublished($query)
    {
        return $query->where('post_status', 'publish');
    }

    /**
     * Scope a query to only include posts of a specific type
     */
    public function scopeType($query, $type)
    {
        return $query->where('post_type', $type);
    }

    /**
     * Scope a query to include posts with specific meta value
     */
    public function scopeWithMeta($query, $key, $value)
    {
        return $query->whereHas('meta', function ($query) use ($key, $value) {
            $query->where('meta_key', $key)
                ->where('meta_value', $value);
        });
    }
}