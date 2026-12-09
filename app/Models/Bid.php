<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bid extends Model
{
    use HasFactory;

    protected $fillable = [
        "auction_id",
        "user_id",
        "amount"
    ];

    public function scopeUser($query){
        $query->select("bids.*", "users.name as user_name", "users.avatar as user_avatar")->join("users", "bids.user_id", "users.id");
    }

}
