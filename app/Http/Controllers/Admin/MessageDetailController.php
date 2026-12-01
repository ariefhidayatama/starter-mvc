<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Message\CreateMessageDetailAction;
use App\Actions\Message\DeleteMessageDetailAction;
use App\Actions\Message\UpdateMessageDetailAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveMessageDetailRequest;
use App\Http\Resources\V1\MessageDetailResource;
use App\Http\Resources\V1\MessageResource;
use App\Models\Message;
use App\Models\MessageDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Baris DETAIL milik satu message (master–detail). Dibuat oleh CRUD generator.
 *
 * Route bertingkat & "scoped": /admin/messages/{message}/details/{detail}
 * Laravel memastikan detail itu memang milik induk di URL (404 bila bukan).
 * Hak akses mengikuti induk: boleh mengubah message = boleh mengelola detailnya.
 *
 *   Request → SaveMessageDetailRequest (validasi + Policy induk) → Controller (tipis)
 *           → App\Actions\Message\*MessageDetailAction → Model
 */
class MessageDetailController extends Controller
{
    public function create(Message $message): Response
    {
        Gate::authorize('update', $message);

        return Inertia::render('admin/messages/details/create', [
            'parent' => MessageResource::make($message)->resolve(),
        ]);
    }

    public function store(SaveMessageDetailRequest $request, Message $message, CreateMessageDetailAction $createMessageDetail): RedirectResponse
    {
        $createMessageDetail->execute($message, $request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Detail added.']);

        return to_route('admin.messages.edit', $message);
    }

    public function edit(Message $message, MessageDetail $detail): Response
    {
        Gate::authorize('update', $message);

        return Inertia::render('admin/messages/details/edit', [
            'parent' => MessageResource::make($message)->resolve(),
            'item' => MessageDetailResource::make($detail)->resolve(),
        ]);
    }

    public function update(SaveMessageDetailRequest $request, Message $message, MessageDetail $detail, UpdateMessageDetailAction $updateMessageDetail): RedirectResponse
    {
        $updateMessageDetail->execute($detail, $request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Detail updated.']);

        return to_route('admin.messages.edit', $message);
    }

    public function destroy(Message $message, MessageDetail $detail, DeleteMessageDetailAction $deleteMessageDetail): RedirectResponse
    {
        Gate::authorize('update', $message);

        $deleteMessageDetail->execute($detail);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Detail deleted.']);

        return to_route('admin.messages.edit', $message);
    }
}
