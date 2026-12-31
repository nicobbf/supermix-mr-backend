<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialPurchaseRequest extends Model
{
    protected $table = 'material_purchase_request';

    protected $fillable = [
        'number',
        'requester',
        'quantity',
        'unit',
        'description',
        'status',
        'image',
        'remarks',
    ];

    public function requesterUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester');
    }
}
