<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Message\CreateMessageAction;
use App\Actions\Message\DeleteMessageAction;
use App\Actions\Message\UpdateMessageAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\IndexMessageRequest;
use App\Http\Requests\Admin\SaveMessageRequest;
use App\Http\Resources\V1\MessageResource;
use App\Models\Message;
use App\Services\Message\MessageQueryService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

/**
 * REST API /api/v1/messages. Dibuat oleh CRUD generator.
 *
 * Siapa boleh apa diatur di Admin → Permissions (permission yang SAMA
 * dengan halaman web):
 *
 *   GET    /api/v1/messages            messages.view
 *   GET    /api/v1/messages/{id}       messages.view
 *   POST   /api/v1/messages            messages.create
 *   PUT    /api/v1/messages/{id}       messages.update
 *   DELETE /api/v1/messages/{id}       messages.delete
 *
 * Semua endpoint wajib token + role ber-"api.access" (routes/api/v1.php).
 * Form Request, Action & QueryService SAMA dengan controller web
 * (Admin\MessageController); yang berbeda hanya bentuk response.
 */
class MessageController extends Controller
{
    /**
     * Daftar ber-halaman: ?search=, ?sort= (awali "-" untuk menurun), ?per_page= (10/25/50/100).
     */
    public function index(IndexMessageRequest $request, MessageQueryService $query): JsonResponse
    {
        /** @var array{search?: string|null, sort?: string|null, per_page?: int|string|null} $filters */
        $filters = $request->validated();

        return ApiResponse::paginated($query->paginate($filters), MessageResource::class);
    }

    public function show(Message $message): JsonResponse
    {
        Gate::authorize('view', $message);

        return ApiResponse::success(MessageResource::make($message->load(['details'])));
    }

    /**
     * Message + baris details disimpan dalam SATU transaksi oleh
     * CreateMessageAction. Validasi semua baris sudah selesai di
     * SaveMessageRequest sebelum transaksi dimulai.
     */
    public function store(SaveMessageRequest $request, CreateMessageAction $createMessage): JsonResponse
    {
        $message = $createMessage->execute($request->headerData(), [
            'details' => $request->detailRows(),
        ]);

        return ApiResponse::created(MessageResource::make($message->load(['details'])), 'Message created.');
    }

    public function update(SaveMessageRequest $request, Message $message, UpdateMessageAction $updateMessage): JsonResponse
    {
        $updateMessage->execute($message, $request->headerData());

        return ApiResponse::success(MessageResource::make($message->load(['details'])), 'Message updated.');
    }

    public function destroy(Message $message, DeleteMessageAction $deleteMessage): Response
    {
        Gate::authorize('delete', $message);

        $deleteMessage->execute($message);

        return ApiResponse::noContent();
    }
}
