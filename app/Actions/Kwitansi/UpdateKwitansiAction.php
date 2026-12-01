<?php

namespace App\Actions\Kwitansi;

use App\Models\Kwitansi;

/**
 * Ubah kwitansi. Dibuat oleh CRUD generator.
 *
 * Dipakai bersama controller Web & API. Taruh aturan bisnis saat
 * mengubah (status yang tidak boleh diubah lagi, ...) di sini.
 */
class UpdateKwitansiAction
{
    /**
     * @param  array<string, mixed>  $data  data yang sudah lolos validasi (header saja, tanpa baris detail)
     */
    public function execute(Kwitansi $kwitansi, array $data): Kwitansi
    {
        $kwitansi->update($data);

        return $kwitansi;
    }
}
