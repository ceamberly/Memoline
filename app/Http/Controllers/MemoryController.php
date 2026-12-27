<?php

namespace App\Http\Controllers;

use App\Models\Memory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class MemoryController extends Controller
{
    /**
     * Menampilkan detail sebuah memory.
     */
    public function show(Memory $memory)
    {
        $memory->load('photos');

        return view('memories.show', compact('memory'));
    }

    /**
     * Menampilkan halaman edit memory.
     */
    public function edit(Memory $memory)
    {
        $memory->load('photos');

        return view('memories.edit', compact('memory'));
    }

    /**
     * Menyimpan memory baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'story' => ['nullable', 'string'],
            'visibility' => ['required', 'in:private,public'],
            'photos' => ['required', 'array', 'min:1', 'max:20'],
            'photos.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
        ]);

        $storedPaths = [];

        try {
            $memory = DB::transaction(function () use (
                $request,
                $validated,
                &$storedPaths
            ) {
                $memory = Memory::create([
                    'user_id' => auth()->id(),
                    'title' => $validated['title'],
                    'story' => $validated['story'] ?? null,
                    'visibility' => $validated['visibility'],
                ]);

                foreach ($request->file('photos') as $index => $photo) {
                    $path = $photo->store(
                        'memories/' . $memory->id,
                        'public'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'Gagal menyimpan foto.'
                        );
                    }

                    $storedPaths[] = $path;

                    $memory->photos()->create([
                        'path' => $path,
                        'original_name' => $photo->getClientOriginalName(),
                        'mime_type' => $photo->getMimeType(),
                        'sort_order' => $index,
                        'captured_at' => $this->getPhotoDate(
                            $photo->getRealPath()
                        ),
                    ]);
                }

                return $memory;
            });

            return redirect()
                ->route('dashboard')
                ->with('success', 'Memory berhasil disimpan!');

        } catch (\Throwable $e) {
            foreach ($storedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'photos' => 'Memory gagal disimpan. Silakan coba lagi.',
                ]);
        }
    }

    /**
     * Memperbarui informasi dan foto memory.
     */
    public function update(Request $request, Memory $memory)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'story' => ['nullable', 'string'],
            'visibility' => ['required', 'in:private,public'],

            'photos' => ['nullable', 'array', 'max:20'],
            'photos.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],

            'remove_photos' => ['nullable', 'array'],
            'remove_photos.*' => [
                'integer',
                'exists:memory_photos,id',
            ],
        ]);

        $newPaths = [];
        $deletedPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $memory,
                &$newPaths,
                &$deletedPaths
            ) {
                $memory->update([
                    'title' => $validated['title'],
                    'story' => $validated['story'] ?? null,
                    'visibility' => $validated['visibility'],
                ]);

                // Hapus foto yang dipilih.
                $removeIds = $validated['remove_photos'] ?? [];

                if (!empty($removeIds)) {
                    $photosToRemove = $memory->photos()
                        ->whereIn('id', $removeIds)
                        ->get();

                    foreach ($photosToRemove as $photo) {
                        $deletedPaths[] = $photo->path;
                        $photo->delete();
                    }
                }

                // Tambahkan foto baru.
                $newPhotos = $request->file('photos', []);

                $lastOrder = $memory->photos()->max('sort_order') ?? -1;

                foreach ($newPhotos as $index => $photo) {
                    $path = $photo->store(
                        'memories/' . $memory->id,
                        'public'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'Gagal menyimpan foto baru.'
                        );
                    }

                    $newPaths[] = $path;

                    $memory->photos()->create([
                        'path' => $path,
                        'original_name' => $photo->getClientOriginalName(),
                        'mime_type' => $photo->getMimeType(),
                        'sort_order' => $lastOrder + $index + 1,
                        'captured_at' => $this->getPhotoDate(
                            $photo->getRealPath()
                        ),
                    ]);
                }

                // Setiap album harus memiliki minimal satu foto.
                if ($memory->photos()->count() < 1) {
                    throw new \RuntimeException(
                        'Memory harus memiliki minimal satu foto.'
                    );
                }
            });

            // Hapus file fisik setelah transaksi berhasil.
            foreach ($deletedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            return redirect()
                ->route('memories.show', $memory)
                ->with('success', 'Memory berhasil diperbarui!');

        } catch (\Throwable $e) {
            foreach ($newPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'photos' => $e->getMessage() ===
                        'Memory harus memiliki minimal satu foto.'
                        ? $e->getMessage()
                        : 'Memory gagal diperbarui. Silakan coba lagi.',
                ]);
        }
    }

    /**
     * Menghapus seluruh memory beserta foto-fotonya.
     */
    public function destroy(Memory $memory)
    {
        $photoPaths = $memory->photos()
            ->pluck('path')
            ->toArray();

        DB::transaction(function () use ($memory) {
            $memory->delete();
        });

        foreach ($photoPaths as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('dashboard')
            ->with('success', 'Memory berhasil dihapus.');
    }

    /**
     * Membaca tanggal asli foto melalui EXIF.
     */
    private function getPhotoDate(string $filePath): ?Carbon
    {
        if (!function_exists('exif_read_data')) {
            return null;
        }

        try {
            $exif = @exif_read_data($filePath, 'EXIF', true);

            $date = $exif['EXIF']['DateTimeOriginal']
                ?? $exif['EXIF']['DateTimeDigitized']
                ?? $exif['IFD0']['DateTime']
                ?? null;

            if (!$date) {
                return null;
            }

            return Carbon::createFromFormat(
                'Y:m:d H:i:s',
                $date
            );

        } catch (\Throwable $e) {
            return null;
        }
    }
}