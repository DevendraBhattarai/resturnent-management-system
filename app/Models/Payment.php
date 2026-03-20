<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    //

    protected $fillable = [
    'transaction_uuid',
    'amount',
    'status',
    'ref_id',
    'order_id'
];
public function order()
{
    return $this->belongsTo(\App\Models\Order::class);
}

}
