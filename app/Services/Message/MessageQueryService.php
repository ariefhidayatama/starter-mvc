<?php

namespace App\Services\Message;

use App\Models\Message;
use App\Support\QuerySort;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Query BACA messages, dipakai bersama Web & API. Dibuat oleh CRUD generator.
 *
 * Tambahkan filter, kolom pencarian atau eager load di sini; controller
 * Web dan API otomatis ikut berubah.
 */
class MessageQueryService
{
    /** Kunci ?sort= → kolom (whitelist, lihat App\Support\QuerySort). */
    public const SORTS = [
        'whs_code' => 'whs_code',
        'owner_code' => 'owner_code',
        'msg_group' => 'msg_group',
        'photo1' => 'photo1',
        'photo2' => 'photo2',
        'photo3' => 'photo3',
        'photo4' => 'photo4',
        'photo5' => 'photo5',
        'document1' => 'document1',
        'document2' => 'document2',
        'document3' => 'document3',
        'created_date' => 'created_date',
    ];

    public const DEFAULT_SORT = '-created_date';

    /** Pilihan ?per_page=; yang pertama adalah bawaan. */
    public const PER_PAGE = [10, 25, 50, 100];

    /**
     * @param  array{search?: string|null, sort?: string|null, per_page?: int|string|null}  $filters
     * @return LengthAwarePaginator<int, Message>
     */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $search = trim((string) ($filters['search'] ?? ''));

        $query = Message::query()
            ->when($search !== '', fn (Builder $q) => $q->where(fn (Builder $q) => $q
                ->where('whs_code', 'like', "%{$search}%")
                ->orWhere('owner_code', 'like', "%{$search}%")
                ->orWhere('msg_group', 'like', "%{$search}%")
                ->orWhere('photo1', 'like', "%{$search}%")
                ->orWhere('photo2', 'like', "%{$search}%")
                ->orWhere('photo3', 'like', "%{$search}%")
                ->orWhere('photo4', 'like', "%{$search}%")
                ->orWhere('photo5', 'like', "%{$search}%")
                ->orWhere('document1', 'like', "%{$search}%")
                ->orWhere('document2', 'like', "%{$search}%")
                ->orWhere('document3', 'like', "%{$search}%")));

        return QuerySort::apply($query, $filters['sort'] ?? null, self::SORTS, self::DEFAULT_SORT)
            ->paginate((int) ($filters['per_page'] ?? self::PER_PAGE[0]))
            ->withQueryString();
    }
}
