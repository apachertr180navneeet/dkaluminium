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
        'series',
        'location',
        'design_name',
        'description',
        'width',
        'height',
        'glazing',
        'profile_color',
        'mesh_type',
        'track',
        'track_ri',
        'sliding_sash',
        'sliding_sash_ri',
        'flyscreen_sash',
        'ai_rail',
        'accessories_type',
        'handle_type',
        'handle_color',
        'roller',
        'outer',
        'outer_ai',
        'quantity',
        'unit',
        'rate',
        'amount',
    ];

    protected $casts = [
        'width' => 'decimal:2',
        'height' => 'decimal:2',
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
