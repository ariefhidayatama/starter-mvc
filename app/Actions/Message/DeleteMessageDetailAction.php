<?php

namespace App\Actions\Message;

use App\Models\MessageDetail;

/**
 * Hapus satu baris detail milik message. Dibuat oleh CRUD generator.
 *
 * Bila baris tidak boleh dihapus (mis. sudah diproses), tolak di sini
 * dengan App\Exceptions\BusinessException (pesan jelas, HTTP 409).
 */
class DeleteMessageDetailAction
{
    public function execute(MessageDetail $detail): void
    {
        $detail->delete();
    }
}
