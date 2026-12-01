<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Message\CreateMessageAction;
use App\Actions\Message\DeleteMessageAction;
use App\Actions\Message\UpdateMessageAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\IndexMessageRequest;
use App\Http\Requests\Admin\SaveMessageRequest;
use App\Http\Resources\V1\MessageDetailResource;
use App\Http\Resources\V1\MessageResource;
use App\Models\Message;
use App\Models\MessageDetail;
use App\Services\Message\MessageQueryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Admin → Messages (Web / Inertia). Dibuat oleh CRUD generator.
 *
 *   Request → Form Request (validasi + Policy) → Controller (tipis)
 *           → Action / QueryService → Model → Resource → Inertia
 *
 * Controller API (Api\V1\MessageController) memakai Form Request, Action,
 * QueryService & Resource yang SAMA; yang berbeda hanya bentuk response.
 * Hanya kolom yang ditulis di MessageResource yang sampai ke browser.
 */
class MessageController extends Controller
{
    public function index(IndexMessageRequest $request, MessageQueryService $query): Response
    {
        /** @var array{search?: string|null, sort?: string|null, per_page?: int|string|null} $filters */
        $filters = $request->validated();

        return Inertia::render('admin/messages/index', [
            // Resource yang sama dengan API membentuk data tabel.
            'items' => $query->paginate($filters)
                ->through(fn (Message $message) => MessageResource::make($message)->resolve($request)),
            'filters' => [
                'search' => $filters['search'] ?? '',
                'sort' => $filters['sort'] ?? MessageQueryService::DEFAULT_SORT,
                'per_page' => (int) ($filters['per_page'] ?? MessageQueryService::PER_PAGE[0]),
            ],
            'abilities' => $this->abilities(),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Message::class);

        return Inertia::render('admin/messages/create', [
            'maxDetails' => SaveMessageRequest::MAX_DETAILS,
        ]);
    }

    /**
     * Message + baris detail disimpan dalam SATU transaksi oleh
     * CreateMessageAction. Validasi semua baris sudah selesai di
     * SaveMessageRequest sebelum transaksi dimulai.
     */
    public function store(SaveMessageRequest $request, CreateMessageAction $createMessage): RedirectResponse
    {
        $details = $request->detailRows();

        $createMessage->execute($request->headerData(), ['details' => $details]);

        $count = count($details);
        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $count > 0
                ? "Message created with {$count} detail row".($count === 1 ? '' : 's').'.'
                : 'Message created.',
        ]);

        return to_route('admin.messages.index');
    }

    public function edit(Message $message): Response
    {
        Gate::authorize('update', $message);

        return Inertia::render('admin/messages/edit', [
            'item' => MessageResource::make($message)->resolve(),
            'abilities' => $this->abilities(),
            // Detail milik message ini, 10 per halaman (?details_page=2).
            'details' => $message->details()->orderByDesc('id')->paginate(10, ['*'], 'details_page')->withQueryString()
                ->through(fn (MessageDetail $row) => MessageDetailResource::make($row)->resolve()),
        ]);
    }

    public function update(SaveMessageRequest $request, Message $message, UpdateMessageAction $updateMessage): RedirectResponse
    {
        $updateMessage->execute($message, $request->headerData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Message updated.']);

        return to_route('admin.messages.index');
    }

    public function destroy(Message $message, DeleteMessageAction $deleteMessage): RedirectResponse
    {
        Gate::authorize('delete', $message);

        $deleteMessage->execute($message);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Message deleted.']);

        return to_route('admin.messages.index');
    }

    /**
     * Tombol yang boleh tampil: permission aplikasi DAN izin akun database.
     *
     * @return array{create: bool, update: bool, delete: bool}
     */
    private function abilities(): array
    {
        return [
            'create' => Gate::allows('create', Message::class),
            'update' => Gate::allows('update', new Message),
            'delete' => Gate::allows('delete', new Message),
        ];
    }
}
