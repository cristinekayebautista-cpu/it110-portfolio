<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category',
        'project_url',
        'tech_stack',
        'featured',
    ];

    protected $casts = [
        'featured' => 'boolean',
    ];
}
