<?php

namespace App\Http\Controllers;

use App\Http\Requests\TenantRequest;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TenantController extends Controller
{
    private const DOCUMENT_COLUMNS = [
        'ktp' => 'ktp_path',
        'kk' => 'kk_path',
        'marriage_book' => 'marriage_book_path',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('cari', ''));

        $tenants = Tenant::with('activeRental.room')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('spouse_name', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->get();

        $viewName = $request->ajax() ? 'tenants._list' : 'tenants.index';

        return view($viewName, compact('tenants', 'search'));
    }

    public function create(): View
    {
        return view('tenants.create');
    }

    public function store(TenantRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $isMarried = $data['marital_status'] === Tenant::MARITAL_MARRIED;

        $attributes = [
            'name' => trim($data['name']),
            'phone' => isset($data['phone']) && trim($data['phone']) !== '' ? trim($data['phone']) : null,
            'marital_status' => $data['marital_status'],
            'spouse_name' => $isMarried && isset($data['spouse_name']) && trim($data['spouse_name']) !== ''
                ? trim($data['spouse_name'])
                : null,
            'notes' => $data['notes'] ?? null,
        ];

        if ($request->hasFile('ktp_file')) {
            $attributes['ktp_path'] = Storage::disk('local')->putFile('tenant-documents', $request->file('ktp_file'));
        }

        if ($isMarried && $request->hasFile('kk_file')) {
            $attributes['kk_path'] = Storage::disk('local')->putFile('tenant-documents', $request->file('kk_file'));
        }

        if ($isMarried && $request->hasFile('marriage_book_file')) {
            $attributes['marriage_book_path'] = Storage::disk('local')->putFile('tenant-documents', $request->file('marriage_book_file'));
        }

        $tenant = Tenant::create($attributes);

        return redirect()->route('tenants.show', $tenant)
            ->with('success', "Data penghuni {$tenant->name} berhasil disimpan.");
    }

    public function show(Tenant $tenant): View
    {
        $tenant->load([
            'activeRental.room',
            'rentals' => fn ($query) => $query->with('room')->latest('start_date'),
        ]);

        return view('tenants.show', compact('tenant'));
    }

    public function edit(Tenant $tenant): View
    {
        return view('tenants.edit', compact('tenant'));
    }

    public function update(TenantRequest $request, Tenant $tenant): RedirectResponse
    {
        $data = $request->validated();
        $isMarried = $data['marital_status'] === Tenant::MARITAL_MARRIED;

        $attributes = [
            'name' => trim($data['name']),
            'phone' => isset($data['phone']) && trim($data['phone']) !== '' ? trim($data['phone']) : null,
            'marital_status' => $data['marital_status'],
            'spouse_name' => $isMarried && isset($data['spouse_name']) && trim($data['spouse_name']) !== ''
                ? trim($data['spouse_name'])
                : null,
            'notes' => $data['notes'] ?? null,
        ];

        $fileMap = [
            'ktp_file' => 'ktp_path',
            'kk_file' => 'kk_path',
            'marriage_book_file' => 'marriage_book_path',
        ];

        foreach ($fileMap as $inputKey => $column) {
            if (! $isMarried && $column !== 'ktp_path') {
                $oldPath = $tenant->{$column};
                if ($oldPath && Storage::disk('local')->exists($oldPath)) {
                    Storage::disk('local')->delete($oldPath);
                }
                $attributes[$column] = null;

                continue;
            }

            if ($request->hasFile($inputKey)) {
                $oldPath = $tenant->{$column};
                $attributes[$column] = Storage::disk('local')->putFile('tenant-documents', $request->file($inputKey));

                if ($oldPath && Storage::disk('local')->exists($oldPath)) {
                    Storage::disk('local')->delete($oldPath);
                }
            }
        }

        $tenant->update($attributes);

        return redirect()->route('tenants.show', $tenant)
            ->with('success', "Data penghuni {$tenant->name} berhasil diperbarui.");
    }

    public function destroy(Tenant $tenant): RedirectResponse
    {
        if ($tenant->rentals()->exists()) {
            return redirect()->route('tenants.show', $tenant)
                ->with('error', "Penghuni {$tenant->name} tidak bisa dihapus karena sudah memiliki riwayat penyewaan.");
        }

        foreach (self::DOCUMENT_COLUMNS as $column) {
            $path = $tenant->{$column};
            if ($path && Storage::disk('local')->exists($path)) {
                Storage::disk('local')->delete($path);
            }
        }

        $name = $tenant->name;
        $tenant->delete();

        return redirect()->route('tenants.index')
            ->with('success', "Data penghuni {$name} berhasil dihapus.");
    }

    /**
     * Menyajikan dokumen pribadi penghuni (KTP/KK/Buku Nikah) dari storage privat.
     * Hanya dapat diakses oleh admin yang sudah login.
     */
    public function document(Tenant $tenant, string $type): StreamedResponse
    {
        $column = self::DOCUMENT_COLUMNS[$type] ?? null;

        abort_if($column === null, 404);

        $path = $tenant->{$column};

        abort_if(blank($path) || ! Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }
}
