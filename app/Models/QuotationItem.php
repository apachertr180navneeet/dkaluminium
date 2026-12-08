<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuotationItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'quotation_id',
        'item_name',
        'description',
        'width',
        'height',
        'rounded_width',
        'rounded_height',
        'quantity',
        'unit',
        'rate',
        'amount',
    ];

    protected $casts = [
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'rounded_width' => 'decimal:2',
        'rounded_height' => 'decimal:2',
        'quantity' => 'decimal:2',
        'rate' => 'decimal:2',
        'amount' => 'decimal:2',
    ];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }

    public function images()
    {
        return $this->hasMany(QuotationItemImage::class);
    }
}
