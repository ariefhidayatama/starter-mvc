<?php

namespace App\Actions\Message;

use App\Models\Message;
use App\Models\MessageDetail;

/**
 * Tambah satu baris detail ke message. Dibuat oleh CRUD generator.
 *
 * Dipakai halaman detail DAN CreateMessageAction (baris di form
 * tambah message), jadi aturan bisnis per baris cukup ditulis di sini.
 */
class CreateMessageDetailAction
{
    /**
     * @param  array<array-key, mixed>  $data  data baris yang sudah lolos validasi
     */
    public function execute(Message $message, array $data): MessageDetail
    {
        // msg_det.msg_id diisi otomatis lewat relasi details().
        return $message->details()->create($data);
    }
}
