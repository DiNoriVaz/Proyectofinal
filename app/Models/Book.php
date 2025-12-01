<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'author_id',
        'category_id',
        'publication_year'
    ];

    // Un libro pertenece a UN autor
    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    // Un libro pertenece a UNA categoría
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
