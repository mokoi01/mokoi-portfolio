<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interest extends Model
{
    protected $fillable = [
        'category', 'title', 'title_id', 'description', 'description_id', 'accent', 'sort_order',
    ];
}
