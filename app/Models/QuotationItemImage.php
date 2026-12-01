<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuotationItemImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'quotation_item_id',
        'image_path',
    ];

    public function quotationItem()
    {
        return $this->belongsTo(QuotationItem::class);
    }
}
