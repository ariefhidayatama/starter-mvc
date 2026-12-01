<?php

namespace App\Actions\Message;

use App\Models\Message;
use Illuminate\Support\Facades\DB;

/**
 * Hapus message. Dibuat oleh CRUD generator.
 *
 * Dipakai bersama controller Web & API. Bila data masih dipakai di
 * tempat lain, tolak di sini dengan App\Exceptions\BusinessException
 * (pesan jelas, HTTP 409) seperti App\Actions\Category\DeleteCategoryAction.
 */
class DeleteMessageAction
{
    public function execute(Message $message): void
    {
        // Hapus semua detail lalu induknya dalam SATU transaksi: berhasil semua atau batal semua.
        DB::connection('sqlserver')->transaction(function () use ($message) {
            $message->details()->delete();
            $message->delete();
        });
    }
}
