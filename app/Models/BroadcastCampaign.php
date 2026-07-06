<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BroadcastCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'title', 
        'message', 
        'image_url', 
        'selected_devices', // <-- Tambahkan ini
        'status'
    ];

    // Beri tahu sistem bahwa ini adalah data Array/JSON
    protected $casts = [
        'selected_devices' => 'array',
    ];
}
