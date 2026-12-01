<?php

namespace App\Actions\Message;

use App\Models\Message;

/**
 * Ubah message. Dibuat oleh CRUD generator.
 *
 * Dipakai bersama controller Web & API. Taruh aturan bisnis saat
 * mengubah (status yang tidak boleh diubah lagi, ...) di sini.
 */
class UpdateMessageAction
{
    /**
     * @param  array<string, mixed>  $data  data yang sudah lolos validasi (header saja, tanpa baris detail)
     */
    public function execute(Message $message, array $data): Message
    {
        $message->update($data);

        return $message;
    }
}
