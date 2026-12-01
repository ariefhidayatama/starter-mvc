<?php

namespace App\Actions\Kwitansi;

use App\Models\Kwitansi;
use App\Models\KwitansiKwitansiDet;

/**
 * Tambah satu baris kwitansi det ke kwitansi. Dibuat oleh CRUD generator.
 *
 * Dipakai halaman detail DAN CreateKwitansiAction (baris di form
 * tambah kwitansi), jadi aturan bisnis per baris cukup ditulis di sini.
 */
class CreateKwitansiKwitansiDetAction
{
    /**
     * @param  array<array-key, mixed>  $data  data baris yang sudah lolos validasi
     */
    public function execute(Kwitansi $kwitansi, array $data): KwitansiKwitansiDet
    {
        // kwitansi_kwitansi_dets.kwitansi_id diisi otomatis lewat relasi kwitansiDets().
        return $kwitansi->kwitansiDets()->create($data);
    }
}
