<?php

namespace App\Actions\Kwitansi;

use App\Models\KwitansiKwitansiDet;

/**
 * Ubah satu baris kwitansi det milik kwitansi. Dibuat oleh CRUD generator.
 */
class UpdateKwitansiKwitansiDetAction
{
    /**
     * @param  array<string, mixed>  $data  data baris yang sudah lolos validasi
     */
    public function execute(KwitansiKwitansiDet $kwitansiDet, array $data): KwitansiKwitansiDet
    {
        $kwitansiDet->update($data);

        return $kwitansiDet;
    }
}
