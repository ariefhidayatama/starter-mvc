<?php

namespace App\Actions\Kwitansi;

use App\Models\KwitansiKwitansiDet;

/**
 * Hapus satu baris kwitansi det milik kwitansi. Dibuat oleh CRUD generator.
 *
 * Bila baris tidak boleh dihapus (mis. sudah diproses), tolak di sini
 * dengan App\Exceptions\BusinessException (pesan jelas, HTTP 409).
 */
class DeleteKwitansiKwitansiDetAction
{
    public function execute(KwitansiKwitansiDet $kwitansiDet): void
    {
        $kwitansiDet->delete();
    }
}
