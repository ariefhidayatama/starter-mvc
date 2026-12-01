<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Kwitansi\CreateKwitansiKwitansiDetAction;
use App\Actions\Kwitansi\DeleteKwitansiKwitansiDetAction;
use App\Actions\Kwitansi\UpdateKwitansiKwitansiDetAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveKwitansiKwitansiDetRequest;
use App\Http\Resources\V1\KwitansiKwitansiDetResource;
use App\Http\Resources\V1\KwitansiResource;
use App\Models\Kwitansi;
use App\Models\KwitansiKwitansiDet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Baris kwitansi det milik satu kwitansi (master–detail). Dibuat oleh CRUD generator.
 *
 * Route bertingkat & "scoped": /admin/kwitansis/{kwitansi}/kwitansi-dets/{kwitansi_det}
 * Laravel memastikan baris itu memang milik induk di URL (404 bila bukan).
 * Hak akses mengikuti induk: boleh mengubah kwitansi = boleh mengelola kwitansi dets.
 *
 *   Request → SaveKwitansiKwitansiDetRequest (validasi + Policy induk) → Controller (tipis)
 *           → App\Actions\Kwitansi\*KwitansiKwitansiDetAction → Model
 */
class KwitansiKwitansiDetController extends Controller
{
    public function create(Kwitansi $kwitansi): Response
    {
        Gate::authorize('update', $kwitansi);

        return Inertia::render('admin/kwitansis/kwitansi-dets/create', [
            // Lewat Resource: kolom "ulid" hanya ada bila tabelnya punya (whenHas).
            'parent' => KwitansiResource::make($kwitansi)->resolve(),
        ]);
    }

    public function store(SaveKwitansiKwitansiDetRequest $request, Kwitansi $kwitansi, CreateKwitansiKwitansiDetAction $createKwitansiKwitansiDet): RedirectResponse
    {
        $createKwitansiKwitansiDet->execute($kwitansi, $request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Kwitansi det added.']);

        return to_route('admin.kwitansis.edit', $kwitansi);
    }

    public function edit(Kwitansi $kwitansi, KwitansiKwitansiDet $kwitansiDet): Response
    {
        Gate::authorize('update', $kwitansi);

        return Inertia::render('admin/kwitansis/kwitansi-dets/edit', [
            'parent' => KwitansiResource::make($kwitansi)->resolve(),
            'item' => KwitansiKwitansiDetResource::make($kwitansiDet)->resolve(),
        ]);
    }

    public function update(SaveKwitansiKwitansiDetRequest $request, Kwitansi $kwitansi, KwitansiKwitansiDet $kwitansiDet, UpdateKwitansiKwitansiDetAction $updateKwitansiKwitansiDet): RedirectResponse
    {
        $updateKwitansiKwitansiDet->execute($kwitansiDet, $request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Kwitansi det updated.']);

        return to_route('admin.kwitansis.edit', $kwitansi);
    }

    public function destroy(Kwitansi $kwitansi, KwitansiKwitansiDet $kwitansiDet, DeleteKwitansiKwitansiDetAction $deleteKwitansiKwitansiDet): RedirectResponse
    {
        Gate::authorize('update', $kwitansi);

        $deleteKwitansiKwitansiDet->execute($kwitansiDet);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Kwitansi det deleted.']);

        return to_route('admin.kwitansis.edit', $kwitansi);
    }
}
