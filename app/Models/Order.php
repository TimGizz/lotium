<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        "auction_id",
        "buyer_id",
        "seller_id",
        "final_price",
        "status"
    ];

}
