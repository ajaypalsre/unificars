<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\FlagScope;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    protected $fillable = ['product_id','quantity','sale_price','order_no','buyer_name','date','status','dispatched_date','checked_and_received_date','returned','flag'];
    use HasFactory;


    public function products()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    protected static function boot()
    {
        parent::boot();

        return static::addGlobalScope(new FlagScope);
    }

    public static function getExport()
    {

        return  DB::table('orders')
            ->join('products', 'orders.product_id', '=', 'products.id')
            ->select('orders.id', 'products.sku', 'orders.order_no', 'orders.quantity', 'orders.buyer_name', 'orders.sale_price', 'orders.date')
            ->where('orders.flag', '!=', '2')
            ->get();
    }
}
