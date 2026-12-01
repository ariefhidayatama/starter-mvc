<?php

namespace App\Services\Kwitansi;

use App\Models\Kwitansi;
use App\Support\QuerySort;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Query BACA kwitansis, dipakai bersama Web & API. Dibuat oleh CRUD generator.
 *
 * Tambahkan filter, kolom pencarian atau eager load di sini; controller
 * Web dan API otomatis ikut berubah.
 */
class KwitansiQueryService
{
    /** Kunci ?sort= → kolom (whitelist, lihat App\Support\QuerySort). */
    public const SORTS = [
        'kwitansi_no' => 'kwitansi_no',
        'customer' => 'customer',
        'ship_to' => 'ship_to',
        'ttf_no' => 'ttf_no',
        'created_at' => 'created_at',
    ];

    public const DEFAULT_SORT = '-created_at';

    /** Pilihan ?per_page=; yang pertama adalah bawaan. */
    public const PER_PAGE = [10, 25, 50, 100];

    /**
     * @param  array{search?: string|null, sort?: string|null, per_page?: int|string|null}  $filters
     * @return LengthAwarePaginator<int, Kwitansi>
     */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $search = trim((string) ($filters['search'] ?? ''));

        $query = Kwitansi::query()
            ->when($search !== '', fn (Builder $q) => $q->where(fn (Builder $q) => $q
                ->where('kwitansi_no', 'like', "%{$search}%")
                ->orWhere('customer', 'like', "%{$search}%")
                ->orWhere('ship_to', 'like', "%{$search}%")
                ->orWhere('ttf_no', 'like', "%{$search}%")));

        return QuerySort::apply($query, $filters['sort'] ?? null, self::SORTS, self::DEFAULT_SORT)
            ->paginate((int) ($filters['per_page'] ?? self::PER_PAGE[0]))
            ->withQueryString();
    }
}
