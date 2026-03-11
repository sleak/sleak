<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TermRelationship extends Model
{
    protected $table = 'term_relationships';

    protected $connection = 'wordpress';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'object_id',
        'term_taxonomy_id',
        'term_order',
    ];

    /**
     * Get the term taxonomy.
     */
    public function termTaxonomy()
    {
        return $this->belongsTo(TermTaxonomy::class, 'term_taxonomy_id', 'term_taxonomy_id');
    }

    /**
     * Get the post (when object_id refers to a post).
     */
    public function post()
    {
        return $this->belongsTo(Post::class, 'object_id', 'ID');
    }
}
