<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Term extends Model
{
    protected $table = 'terms';

    protected $connection = 'wordpress';

    protected $primaryKey = 'term_id';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'slug',
        'term_group',
    ];

    /**
     * Get the term taxonomies for this term.
     */
    public function termTaxonomies()
    {
        return $this->hasMany(TermTaxonomy::class, 'term_id', 'term_id');
    }
}
