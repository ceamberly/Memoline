<?php

namespace App\Http\Controllers;

use App\Models\Memory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class MemoryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'story' => ['nullable', 'string'],
            'visibility' => ['required', 'in:private,public'],
            'photos' => ['required', 'array', 'min:1'],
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
                    $capturedAt = $this->getPhotoDate($photo->getRealPath());

                    $path = $photo->store(
                        'memories/' . $memory->id,
                        'public'
                    );

                    if (!$path) {
                        throw new \RuntimeException('Gagal menyimpan foto.');
                    }

                    $storedPaths[] = $path;

                    $memory->photos()->create([
                        'path' => $path,
                        'original_name' => $photo->getClientOriginalName(),
                        'mime_type' => $photo->getMimeType(),
                        'sort_order' => $index,
                        'captured_at' => $capturedAt,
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

            return Carbon::createFromFormat('Y:m:d H:i:s', $date);
        } catch (\Throwable $e) {
            return null;
        }
    }
}