<?php

namespace App\Imports;

use App\Models\CampaignContact;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class ContactsImport implements ToModel, WithStartRow
{
    private $campaignId;

    // Menangkap ID Broadcast agar kontak masuk ke kelompok yang benar
    public function __construct($campaignId)
    {
        $this->campaignId = $campaignId;
    }

    // Mulai baca dari baris kedua (Baris pertama biasanya untuk Judul Kolom)
    public function startRow(): int
    {
        return 2;
    }

    public function model(array $row)
    {
        // Pastikan baris tidak kosong
        if (!isset($row[0]) || !isset($row[1])) {
            return null; 
        }

        return new CampaignContact([
            'broadcast_campaign_id' => $this->campaignId,
            'name'                  => $row[0], // Kolom A di Excel (Nama)
            'phone_number'          => $row[1], // Kolom B di Excel (Nomor WA)
            'status'                => 'PENDING',
        ]);
    }
}
