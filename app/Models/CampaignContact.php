<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignContact extends Model
{
    use HasFactory;

    // Tambahkan baris sakti ini:
    protected $fillable = [
        'broadcast_campaign_id', 
        'name', 
        'phone_number', 
        'status', 
        'error_message'
    ];
}
