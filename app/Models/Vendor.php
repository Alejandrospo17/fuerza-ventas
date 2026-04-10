<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vendor extends Model
{
    protected $fillable = [
        'external_id',
        'name',
        'username',
        'email',
        'phone',
        'website',
        'lot_id',
        'imported_at',
    ];

    protected $casts = [
        'external_id' => 'integer',
        'lot_id' => 'integer',
        'imported_at' => 'datetime',
    ];

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }
}
