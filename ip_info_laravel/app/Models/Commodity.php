<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commodity extends Model
{
    use HasFactory;

    protected $table = 'commodities';

    protected $fillable = [
        'commodity_type_id',
        'vendor_id',
        'model',
        'value'
    ];

    public function commodityType(){
        return $this->belongsTo(CommodityType::class);
    }

    public function vendor(){
        return $this->belongsTo(Vendor::class);
    }
}
