<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\WhatsappDevice;
use Illuminate\Support\Facades\Auth;

class WhatsappDeviceController extends Controller
{
    // Menampilkan halaman daftar nomor WA
    public function index()
    {
        $devices = WhatsappDevice::where('user_id', Auth::id())->get();
        return view('whatsapp.index', compact('devices'));
    }

    // Mengirim perintah ke VPS untuk membuat Sesi & Generate QR Code
    public function createInstance(Request $request)
    {
        $request->validate([
            'instance_name' => 'required|string|alpha_dash|unique:whatsapp_devices'
        ]);

        $instanceName = $request->instance_name;

        // Tembak API VPS (Evolution)
        $response = Http::withHeaders([
            'apikey' => env('EVOLUTION_API_KEY')
        ])->post(env('EVOLUTION_API_URL') . '/instance/create', [
            'instanceName' => $instanceName,
            'qrcode' => true,
            'integration' => 'WHATSAPP-BAILEYS'
        ]);

        if ($response->successful()) {
            // Simpan ke Database Lokal
            WhatsappDevice::create([
                'user_id' => Auth::id(),
                'instance_name' => $instanceName,
                'status' => 'CONNECTING'
            ]);

            // Ambil gambar QR Code dari VPS
            $qrCodeBase64 = $response->json()['qrcode']['base64'] ?? null;

            return back()->with([
                'success' => 'Mesin berhasil dibuat! Silakan Scan QR Code.',
                'qr_code' => $qrCodeBase64,
                'instance_name' => $instanceName
            ]);
        }

        return back()->with('error', 'Gagal terhubung ke VPS Evolution API!');
    }
// Mengecek status koneksi ke Evolution API
    public function checkStatus($instance_name)
    {
        $response = Http::withHeaders([
            'apikey' => env('EVOLUTION_API_KEY')
        ])->get(env('EVOLUTION_API_URL') . '/instance/connectionState/' . $instance_name);

        if ($response->successful()) {
            $state = $response->json()['instance']['state'] ?? 'unknown';
            $device = WhatsappDevice::where('instance_name', $instance_name)->first();

            if ($state === 'open') {
                $device->update(['status' => 'CONNECTED']);
                return back()->with('success', "WhatsApp $instance_name berhasil terhubung.");
            } else {
                // PERBAIKAN: Update database jika terputus
                $device->update(['status' => 'DISCONNECTED']);
                return back()->with('error', "Koneksi terputus. Status saat ini: $state");
            }
        }

        return back()->with('error', 'Gagal menghubungi peladen (server) untuk cek status.');
    }
    // Meminta ulang QR Code untuk mesin yang terputus
    public function reconnect($instance_name)
    {
        $response = Http::withHeaders([
            'apikey' => env('EVOLUTION_API_KEY')
        ])->get(env('EVOLUTION_API_URL') . '/instance/connect/' . $instance_name);

        if ($response->successful()) {
            $qrCodeBase64 = $response->json()['base64'] ?? null;

            if ($qrCodeBase64) {
                WhatsappDevice::where('instance_name', $instance_name)->update(['status' => 'CONNECTING']);
                return back()->with([
                    'success' => 'Silakan pindai ulang QR Code untuk menghubungkan kembali.',
                    'qr_code' => $qrCodeBase64,
                    'instance_name' => $instance_name
                ]);
            }
        }

        return back()->with('error', 'Gagal meminta QR Code baru. Pastikan mesin belum terhubung.');
    }

    // Menghapus mesin WA secara permanen
    public function destroy($id)
    {
        $device = WhatsappDevice::where('user_id', Auth::id())->findOrFail($id);
        $instanceName = $device->instance_name;

        // Logout dan Hapus dari VPS (Sistem Evolution API)
        Http::withHeaders(['apikey' => env('EVOLUTION_API_KEY')])
            ->delete(env('EVOLUTION_API_URL') . '/instance/logout/' . $instanceName);
        Http::withHeaders(['apikey' => env('EVOLUTION_API_KEY')])
            ->delete(env('EVOLUTION_API_URL') . '/instance/delete/' . $instanceName);

        // Hapus dari Database Lokal
        $device->delete();

        return back()->with('success', "Data mesin WhatsApp $instanceName berhasil dihapus.");
    }
    // Menjawab ping dari JavaScript tanpa me-refresh halaman
    public function apiCheckStatus($instance_name)
    {
        $response = Http::withHeaders([
            'apikey' => env('EVOLUTION_API_KEY')
        ])->get(env('EVOLUTION_API_URL') . '/instance/connectionState/' . $instance_name);

        if ($response->successful()) {
            $state = $response->json()['instance']['state'] ?? 'unknown';
            
            if ($state === 'open') {
                $device = WhatsappDevice::where('instance_name', $instance_name)->first();
                if ($device) {
                    $device->update(['status' => 'CONNECTED']);
                }
                return response()->json(['connected' => true]);
            }
            return response()->json(['connected' => false, 'state' => $state]);
        }
        
        return response()->json(['connected' => false]);
    }
}
