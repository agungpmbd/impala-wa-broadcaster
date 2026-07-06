<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappDevice extends Model
{
    use HasFactory;

    // Tambahkan baris sakti ini:
    protected $fillable = [
        'user_id', 
        'instance_name', 
        'phone_number', 
        'status'
    ];
}
