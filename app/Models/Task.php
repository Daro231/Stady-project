<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    // use SoftDeletes;
    protected $fillable = [
        'title',
        'description',
        'due_date',
        'is_completed',
        'status',
        'category_id',
        'image_path',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class );
    }
}
