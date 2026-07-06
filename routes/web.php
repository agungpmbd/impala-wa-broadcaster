<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WhatsappDeviceController;
use App\Http\Controllers\BroadcastController; // <-- Ini yang baru ditambahkan

Route::get('/', function () {
    return view('welcome');
});

use App\Models\WhatsappDevice;
use App\Models\BroadcastCampaign;
use App\Models\CampaignContact;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; // Tambahkan ini untuk memanipulasi waktu

Route::get('/dashboard', function () {
    $userId = Auth::id();
    
    // Ambil ID semua campaign milik user ini
    $campaignIds = BroadcastCampaign::where('user_id', $userId)->pluck('id');

    // Kumpulkan data statistik akumulatif
    $stats = [
        'devices' => WhatsappDevice::where('user_id', $userId)->where('status', 'CONNECTED')->count(),
        'campaigns' => BroadcastCampaign::where('user_id', $userId)->count(),
        'sent' => CampaignContact::whereIn('broadcast_campaign_id', $campaignIds)->where('status', 'SENT')->count(),
        'failed' => CampaignContact::whereIn('broadcast_campaign_id', $campaignIds)->where('status', 'FAILED')->count(),
    ];

    // SIAPKAN DATA GRAFIK (7 HARI TERAKHIR)
    $chartData = [
        'labels' => [],
        'sent' => [],
        'failed' => []
    ];

    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::now()->subDays($i);
        $chartData['labels'][] = $date->format('d M'); // Contoh: "01 Jul"
        
        $chartData['sent'][] = CampaignContact::whereIn('broadcast_campaign_id', $campaignIds)
            ->where('status', 'SENT')
            ->whereDate('updated_at', $date->format('Y-m-d'))
            ->count();
            
        $chartData['failed'][] = CampaignContact::whereIn('broadcast_campaign_id', $campaignIds)
            ->where('status', 'FAILED')
            ->whereDate('updated_at', $date->format('Y-m-d'))
            ->count();
    }

    return view('dashboard', compact('stats', 'chartData'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // RUTE MANAJEMEN WHATSAPP KITA
    Route::get('/whatsapp', [WhatsappDeviceController::class, 'index'])->name('whatsapp.index');
    Route::post('/whatsapp/create', [WhatsappDeviceController::class, 'createInstance'])->name('whatsapp.create');
    Route::get('/whatsapp/check/{instance_name}', [WhatsappDeviceController::class, 'checkStatus'])->name('whatsapp.check');
    Route::get('/whatsapp/api-check/{instance_name}', [App\Http\Controllers\WhatsappDeviceController::class, 'apiCheckStatus'])->name('whatsapp.api_check');
    Route::get('/whatsapp/reconnect/{instance_name}', [App\Http\Controllers\WhatsappDeviceController::class, 'reconnect'])->name('whatsapp.reconnect');
    Route::delete('/whatsapp/{id}', [App\Http\Controllers\WhatsappDeviceController::class, 'destroy'])->name('whatsapp.destroy');

    // RUTE PUSAT BROADCAST (BARU DITAMBAHKAN)
    Route::get('/broadcast', [BroadcastController::class, 'index'])->name('broadcast.index');
    Route::post('/broadcast/store', [BroadcastController::class, 'store'])->name('broadcast.store');
    Route::post('/broadcast/execute/{id}', [BroadcastController::class, 'executeBroadcast'])->name('broadcast.execute');
    Route::get('/broadcast/report/{id}', [BroadcastController::class, 'showReport'])->name('broadcast.report');
    Route::delete('/broadcast/{id}', [App\Http\Controllers\BroadcastController::class, 'destroy'])->name('broadcast.destroy');
});

require __DIR__.'/auth.php';
