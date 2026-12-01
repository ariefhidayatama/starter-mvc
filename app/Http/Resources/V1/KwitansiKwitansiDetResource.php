<?php

namespace App\Http\Resources\V1;

use App\Models\KwitansiKwitansiDet;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk data satu kwitansi kwitansi det, dipakai BERSAMA halaman admin (Inertia)
 * dan REST API. Dibuat oleh CRUD generator.
 *
 * Hanya kolom yang ditulis di sini yang dikirim ke browser / klien API, jadi
 * kolom baru di tabel TIDAK otomatis bocor. Tambah / hapus sesuai kebutuhan
 * (dan sesuaikan tipe TypeScript di form komponen bila halaman memakainya).
 *
 * @mixin KwitansiKwitansiDet
 */
class KwitansiKwitansiDetResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            // Pengenal acak (bila tabel punya kolom ulid); URL API memakainya.
            'ulid' => $this->whenHas('ulid'),
            'kwitansi_id' => $this->getAttribute('kwitansi_id'),
            'customer_po' => $this->customer_po,
            'si_no' => $this->si_no,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
