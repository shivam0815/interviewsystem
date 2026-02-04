<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WalletTransaction extends Model
{
    use HasFactory;

    // App\Models\WalletTransaction
protected $fillable = [
  'user_id','amount','status','reason','reference_type','reference_id','note',
  'available_at','processed_at'
];
protected $casts = [
  'available_at' => 'datetime',
  'processed_at' => 'datetime',
];

}
