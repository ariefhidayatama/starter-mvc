<?php

namespace App\Actions\Kwitansi;

use App\Models\Kwitansi;
use Illuminate\Support\Facades\DB;

/**
 * Hapus kwitansi. Dibuat oleh CRUD generator.
 *
 * Dipakai bersama controller Web & API. Bila data masih dipakai di
 * tempat lain, tolak di sini dengan App\Exceptions\BusinessException
 * (pesan jelas, HTTP 409) seperti App\Actions\Category\DeleteCategoryAction.
 */
class DeleteKwitansiAction
{
    public function execute(Kwitansi $kwitansi): void
    {
        // Hapus semua detail lalu induknya dalam SATU transaksi: berhasil semua atau batal semua.
        DB::connection()->transaction(function () use ($kwitansi) {
            $kwitansi->kwitansiDets()->delete();
            $kwitansi->delete();
        });
    }
}
