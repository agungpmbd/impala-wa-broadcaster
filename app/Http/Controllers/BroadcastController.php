<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WhatsappDevice;
use App\Models\BroadcastCampaign;
use App\Models\CampaignContact;
use App\Imports\ContactsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Jobs\ProcessBroadcast;

class BroadcastController extends Controller
{
    // Menampilkan halaman Broadcast
    public function index()
    {
        // Ambil mesin WA yang CONNECTED saja
        $devices = WhatsappDevice::where('user_id', Auth::id())
                                 ->where('status', 'CONNECTED')
                                 ->get();
                                 
        $campaigns = BroadcastCampaign::where('user_id', Auth::id())->orderBy('id', 'desc')->get();
        
        return view('broadcast.index', compact('devices', 'campaigns'));
    }

    // Menyimpan form pesan, file, dan pilihan WA
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'message' => 'required|string',
            'excel_file' => 'required|mimes:xlsx,xls,csv',
            'media_file' => 'nullable|image|max:2048',
            'devices' => 'required|array|min:1' // Wajib pilih minimal 1 mesin WA
        ]);

        $imagePath = null;
        if ($request->hasFile('media_file')) {
            $imagePath = $request->file('media_file')->store('media', 'public');
        }

        $campaign = BroadcastCampaign::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'message' => $request->message,
            'image_url' => $imagePath,
            'selected_devices' => $request->devices, // Simpan daftar WA yang dipilih
            'status' => 'PENDING'
        ]);

        Excel::import(new \App\Imports\ContactsImport($campaign->id), $request->file('excel_file'));

        return back()->with('success', 'Peluru berserta konfigurasi Mesin WA berhasil disimpan!');
    }

    // Mendelegasikan tugas ke Pasukan Latar Belakang
    public function executeBroadcast($id)
    {
        $campaign = BroadcastCampaign::findOrFail($id);
        
        $campaign->update(['status' => 'PROCESSING']);

        // Kita hanya perlu melempar ID Campaign, mesinnya sudah dicatat di database
        ProcessBroadcast::dispatch($campaign->id);

        return back()->with('success', '🚀 Operasi Load Balancing dikerahkan! Sistem sedang bekerja di latar belakang.');
    }
    // Menampilkan detail laporan broadcast
    public function showReport($id)
    {
        // Cari campaign berdasarkan ID, pastikan milik user yang sedang login
        $campaign = BroadcastCampaign::where('user_id', Auth::id())->findOrFail($id);
        
        // Ambil semua kontak target dari campaign ini
        $contacts = CampaignContact::where('broadcast_campaign_id', $id)->get();
        
        return view('broadcast.report', compact('campaign', 'contacts'));
    }
    // Menghapus data kampanye beserta kontak dan gambarnya secara permanen
    public function destroy($id)
    {
        // Pastikan hanya pemilik data yang bisa menghapus
        $campaign = BroadcastCampaign::where('user_id', Auth::id())->findOrFail($id);
        
        // 1. Hapus file gambar dari penyimpanan lokal (jika ada)
        if ($campaign->image_url && \Illuminate\Support\Facades\Storage::disk('public')->exists($campaign->image_url)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($campaign->image_url);
        }

        // 2. Hapus semua data kontak target yang terkait di database
        CampaignContact::where('broadcast_campaign_id', $campaign->id)->delete();

        // 3. Hapus data kampanye utama
        $campaign->delete();

        return back()->with('success', 'Data Kampanye beserta seluruh lampirannya berhasil dihapus secara permanen.');
    }
}
