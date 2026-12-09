<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Auction extends Model
{
    use HasFactory;

    protected $fillable = [
        "user_id",
        "title",
        "description",
        "image",
        "starting_price",
        "current_price",
        "min_bid_steps",
        "ends_at",
        "status",
    ];

    protected $casts = [
        "starting_price" => "decimal:2",
        "current_price" => "decimal:2",
        "min_bid_steps" => "decimal:2",
        "ends_at" => "datetime",
    ];

    public function scopeWithSeller($query){
        $query->select("auctions.*", "users.name as seller_name", "users.avatar as seller_avatar")->join("users", "auctions.user_id", "users.id");
    }
}
