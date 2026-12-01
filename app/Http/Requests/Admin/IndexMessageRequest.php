<?php

namespace App\Http\Requests\Admin;

use App\Models\Message;
use App\Services\Message\MessageQueryService;
use App\Support\QuerySort;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Query string daftar messages (Web & API). Dibuat oleh CRUD generator.
 *
 *   ?search=abc&sort=-created_date&per_page=25
 */
class IndexMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('viewAny', Message::class);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', Rule::in(QuerySort::options(array_keys(MessageQueryService::SORTS)))],
            'per_page' => ['nullable', 'integer', Rule::in(MessageQueryService::PER_PAGE)],
        ];
    }
}
