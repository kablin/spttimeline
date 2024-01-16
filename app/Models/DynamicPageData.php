<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DynamicPageData extends Model
{
    protected $fillable = [
        'name',
        'page_data'
    ];
    use HasFactory;
}
