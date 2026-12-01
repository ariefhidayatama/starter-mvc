<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Kwitansi\CreateKwitansiAction;
use App\Actions\Kwitansi\DeleteKwitansiAction;
use App\Actions\Kwitansi\UpdateKwitansiAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\IndexKwitansiRequest;
use App\Http\Requests\Admin\SaveKwitansiRequest;
use App\Http\Resources\V1\KwitansiKwitansiDetResource;
use App\Http\Resources\V1\KwitansiResource;
use App\Models\Kwitansi;
use App\Models\KwitansiKwitansiDet;
use App\Services\Kwitansi\KwitansiQueryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Admin → Kwitansis (Web / Inertia). Dibuat oleh CRUD generator.
 *
 *   Request → Form Request (validasi + Policy) → Controller (tipis)
 *           → Action / QueryService → Model → Resource → Inertia
 *
 * Controller API (Api\V1\KwitansiController) memakai Form Request, Action,
 * QueryService & Resource yang SAMA; yang berbeda hanya bentuk response.
 * Hanya kolom yang ditulis di KwitansiResource yang sampai ke browser.
 */
class KwitansiController extends Controller
{
    public function index(IndexKwitansiRequest $request, KwitansiQueryService $query): Response
    {
        /** @var array{search?: string|null, sort?: string|null, per_page?: int|string|null} $filters */
        $filters = $request->validated();

        return Inertia::render('admin/kwitansis/index', [
            // Resource yang sama dengan API membentuk data tabel.
            'items' => $query->paginate($filters)
                ->through(fn (Kwitansi $kwitansi) => KwitansiResource::make($kwitansi)->resolve($request)),
            'filters' => [
                'search' => $filters['search'] ?? '',
                'sort' => $filters['sort'] ?? KwitansiQueryService::DEFAULT_SORT,
                'per_page' => (int) ($filters['per_page'] ?? KwitansiQueryService::PER_PAGE[0]),
            ],
            'abilities' => $this->abilities(),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Kwitansi::class);

        return Inertia::render('admin/kwitansis/create', [
            'maxDetails' => SaveKwitansiRequest::MAX_DETAILS,
        ]);
    }

    /**
     * Kwitansi + baris kwitansi dets disimpan dalam SATU transaksi
     * oleh CreateKwitansiAction. Validasi semua baris sudah selesai di
     * SaveKwitansiRequest sebelum transaksi dimulai.
     */
    public function store(SaveKwitansiRequest $request, CreateKwitansiAction $createKwitansi): RedirectResponse
    {
        $createKwitansi->execute($request->headerData(), [
            'kwitansi_dets' => $request->detailRows('kwitansi_dets'),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Kwitansi created.']);

        return to_route('admin.kwitansis.index');
    }

    public function edit(Kwitansi $kwitansi): Response
    {
        Gate::authorize('update', $kwitansi);

        return Inertia::render('admin/kwitansis/edit', [
            'item' => KwitansiResource::make($kwitansi)->resolve(),
            'abilities' => $this->abilities(),
            // Kwitansi dets milik kwitansi ini, 10 per halaman (?kwitansi_dets_page=2).
            'kwitansiDets' => $kwitansi->kwitansiDets()->orderByDesc('id')->paginate(10, ['*'], 'kwitansi_dets_page')->withQueryString()
                ->through(fn (KwitansiKwitansiDet $row) => KwitansiKwitansiDetResource::make($row)->resolve()),
        ]);
    }

    public function update(SaveKwitansiRequest $request, Kwitansi $kwitansi, UpdateKwitansiAction $updateKwitansi): RedirectResponse
    {
        $updateKwitansi->execute($kwitansi, $request->headerData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Kwitansi updated.']);

        return to_route('admin.kwitansis.index');
    }

    public function destroy(Kwitansi $kwitansi, DeleteKwitansiAction $deleteKwitansi): RedirectResponse
    {
        Gate::authorize('delete', $kwitansi);

        $deleteKwitansi->execute($kwitansi);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Kwitansi deleted.']);

        return to_route('admin.kwitansis.index');
    }

    /**
     * Tombol yang boleh tampil: permission aplikasi DAN izin akun database.
     *
     * @return array{create: bool, update: bool, delete: bool}
     */
    private function abilities(): array
    {
        return [
            'create' => Gate::allows('create', Kwitansi::class),
            'update' => Gate::allows('update', new Kwitansi),
            'delete' => Gate::allows('delete', new Kwitansi),
        ];
    }
}
