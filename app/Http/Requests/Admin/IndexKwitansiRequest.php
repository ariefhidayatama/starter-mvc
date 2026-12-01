<?php

namespace App\Http\Requests\Admin;

use App\Models\Kwitansi;
use App\Services\Kwitansi\KwitansiQueryService;
use App\Support\QuerySort;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Query string daftar kwitansis (Web & API). Dibuat oleh CRUD generator.
 *
 *   ?search=abc&sort=-created_at&per_page=25
 */
class IndexKwitansiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('viewAny', Kwitansi::class);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', Rule::in(QuerySort::options(array_keys(KwitansiQueryService::SORTS)))],
            'per_page' => ['nullable', 'integer', Rule::in(KwitansiQueryService::PER_PAGE)],
        ];
    }
}
