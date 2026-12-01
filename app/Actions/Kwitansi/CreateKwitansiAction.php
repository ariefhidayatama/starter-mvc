<?php

namespace App\Actions\Kwitansi;

use App\Models\Kwitansi;
use Illuminate\Support\Facades\DB;

/**
 * Tambah kwitansi. Dibuat oleh CRUD generator.
 *
 * Dipakai bersama controller Web & API. Taruh aturan bisnis saat
 * menambah (nomor otomatis, nilai bawaan, cek stok, ...) di sini.
 */
class CreateKwitansiAction
{
    public function __construct(
        private readonly CreateKwitansiKwitansiDetAction $createKwitansiKwitansiDet,
    ) {}

    /**
     * Kwitansi + baris kwitansi dets disimpan dalam SATU transaksi:
     * bila satu baris gagal, header & baris lain ikut dibatalkan.
     * Setiap baris lewat Create<Detail>Action yang sama dengan halaman detail.
     *
     * @param  array<string, mixed>  $data  data header yang sudah lolos validasi
     * @param  array<string, list<array<array-key, mixed>>>  $details  baris per detail, mis. ['kwitansi_dets' => [[...], ...]]
     */
    public function execute(array $data, array $details = []): Kwitansi
    {
        return DB::connection()->transaction(function () use ($data, $details) {
            $kwitansi = Kwitansi::create($data);

            foreach ($details['kwitansi_dets'] ?? [] as $row) {
                $this->createKwitansiKwitansiDet->execute($kwitansi, $row);
            }

            return $kwitansi;
        });
    }
}
