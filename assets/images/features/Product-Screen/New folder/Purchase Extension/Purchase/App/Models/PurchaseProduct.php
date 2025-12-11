<?php

namespace Modules\Purchase\App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Purchase\Database\Factories\PurchaseProductFactory;

class PurchaseProduct extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = ['id'];

    // protected static function newFactory(): PurchaseProductFactory
    // {
    //     // return PurchaseProductFactory::new();
    // }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function productSkus()
    {
        return $this->hasMany(ProductSku::class);
    }
}
