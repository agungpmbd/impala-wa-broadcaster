<?php

namespace App\Jobs;

use App\Models\BroadcastCampaign;
use App\Models\CampaignContact;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ProcessBroadcast implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 0;
    protected $campaignId;

    public function __construct($campaignId)
    {
        $this->campaignId = $campaignId;
    }

    public function handle()
    {
        $campaign = BroadcastCampaign::find($this->campaignId);
        if (!$campaign) return;

        $contacts = CampaignContact::where('broadcast_campaign_id', $campaign->id)
                                   ->where('status', 'PENDING')
                                   ->get();

        if ($contacts->isEmpty()) {
            $campaign->update(['status' => 'COMPLETED']);
            return;
        }

        // Ambil daftar WA yang dipilih dari database
        $devices = $campaign->selected_devices;
        if (empty($devices)) {
            $campaign->update(['status' => 'COMPLETED']); // Batal jika tidak ada WA
            return;
        }
        
        $deviceCount = count($devices);

        $base64Media = null;
        $mimeType = null;
        if ($campaign->image_url && Storage::disk('public')->exists($campaign->image_url)) {
            $filePath = Storage::disk('public')->path($campaign->image_url);
            $mimeType = mime_content_type($filePath);
            $base64Media = base64_encode(file_get_contents($filePath));
        }

        $index = 0; // Inisiasi penunjuk antrean WA

        // --- MULAI PENEMBAKAN GATLING GUN ---
        foreach ($contacts as $contact) {
            $pesanKustom = str_replace('[Nama]', $contact->name, $campaign->message);
            $waktuKetik = rand(1000, 3000);
            
            // LOGIKA ROUND-ROBIN: Menentukan giliran WA siapa yang menembak
            $instanceName = $devices[$index % $deviceCount];
            $index++;

            if ($base64Media) {
                $response = Http::withHeaders([
                    'apikey' => env('EVOLUTION_API_KEY')
                ])->post(env('EVOLUTION_API_URL') . '/message/sendMedia/' . $instanceName, [
                    'number' => $contact->phone_number,
                    'mediatype' => 'image',
                    'mimetype' => $mimeType,
                    'caption' => $pesanKustom,
                    'media' => $base64Media,
                    'delay' => $waktuKetik
                ]);
            } else {
                $response = Http::withHeaders([
                    'apikey' => env('EVOLUTION_API_KEY')
                ])->post(env('EVOLUTION_API_URL') . '/message/sendText/' . $instanceName, [
                    'number' => $contact->phone_number,
                    'text' => $pesanKustom,
                    'delay' => $waktuKetik
                ]);
            }

            if ($response->successful()) {
                $contact->update(['status' => 'SENT']);
            } else {
                $contact->update(['status' => 'FAILED', 'error_message' => $response->body()]);
            }

            sleep(rand(2, 5)); 
        }

        $campaign->update(['status' => 'COMPLETED']);
    }
}
