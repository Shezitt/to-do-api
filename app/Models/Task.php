<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'order_index',
        'completed_date',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_date' => 'date:Y-m-d',
            'completed_at' => 'datetime',
            'order_index' => 'integer',
        ];
    }
}
