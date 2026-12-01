<?php

namespace App\Actions\Message;

use App\Models\MessageDetail;

/**
 * Ubah satu baris detail milik message. Dibuat oleh CRUD generator.
 */
class UpdateMessageDetailAction
{
    /**
     * @param  array<string, mixed>  $data  data baris yang sudah lolos validasi
     */
    public function execute(MessageDetail $detail, array $data): MessageDetail
    {
        $detail->update($data);

        return $detail;
    }
}
