<?php

namespace App\Actions\Message;

use App\Models\Message;
use Illuminate\Support\Facades\DB;

/**
 * Tambah message. Dibuat oleh CRUD generator.
 *
 * Dipakai bersama controller Web & API. Taruh aturan bisnis saat
 * menambah (nomor otomatis, nilai bawaan, cek stok, ...) di sini.
 */
class CreateMessageAction
{
    public function __construct(
        private readonly CreateMessageDetailAction $createMessageDetail,
    ) {}

    /**
     * Message + baris details disimpan dalam SATU transaksi:
     * bila satu baris gagal, header & baris lain ikut dibatalkan.
     * Setiap baris lewat Create<Detail>Action yang sama dengan halaman detail.
     *
     * @param  array<string, mixed>  $data  data header yang sudah lolos validasi
     * @param  array<string, list<array<array-key, mixed>>>  $details  baris per detail, mis. ['details' => [[...], ...]]
     */
    public function execute(array $data, array $details = []): Message
    {
        return DB::connection('sqlserver')->transaction(function () use ($data, $details) {
            $message = Message::create($data);

            foreach ($details['details'] ?? [] as $row) {
                $this->createMessageDetail->execute($message, $row);
            }

            return $message;
        });
    }
}
