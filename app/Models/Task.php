<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'order_index',
        'completed_date',
        'completed_at',
        'category_id',
    ];

    protected function casts(): array
    {
        return [
            'completed_date' => 'date:Y-m-d',
            'completed_at' => 'datetime',
            'order_index' => 'integer',
            'category_id' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
