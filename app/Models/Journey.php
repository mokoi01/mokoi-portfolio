<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Journey extends Model
{
    protected $fillable = [
        'type', 'title', 'title_id', 'period', 'description', 'description_id', 'sort_order',
    ];
}
