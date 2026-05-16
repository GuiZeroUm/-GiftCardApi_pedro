<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionLog extends Model
{
     protected $fillable = [
        'gift_card_id',
        'amount',
        'previous_balance',
        'new_balance'
    ];
}
