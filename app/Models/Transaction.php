<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = ['category_id', 'description', 'amount', 'type', 'date'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

    protected function casts(): array
{
    return [
        'date' => 'date',
    ];
}
}