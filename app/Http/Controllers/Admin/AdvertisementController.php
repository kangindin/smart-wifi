<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\AgeGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdvertisementController extends Controller
{
    public function index(): View
    {
        $advertisements = Advertisement::query()
            ->with('ageGroups')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.masters.advertisements.index', [
            'advertisements' => $advertisements,
            'ageGroups' => AgeGroup::query()->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.masters.advertisements.form', [
            'advertisement' => null,
            'ageGroups' => AgeGroup::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $data = $this->validated($request);
        } catch (ValidationException $exception) {
            return redirect()->route('admin.advertisements.index')
                ->withErrors($exception->errors())
                ->withInput()
                ->with('open_modal', 'advertisements');
        }

        $ageGroupIds = $data['age_groups'] ?? [];
        unset($data['age_groups']);

        $videoPath = $request->file('video')->store('advertisements', 'public');
        if (! $videoPath) {
            throw new RuntimeException('Video gagal disimpan ke storage aplikasi.');
        }

        $data['video_path'] = $videoPath;
        $data['is_active'] = $request->boolean('is_active');
        $advertisement = Advertisement::create($data);
        $advertisement->ageGroups()->sync($ageGroupIds);

        return redirect()->route('admin.advertisements.index')->with('success', 'Video promosi berhasil ditambahkan.');
    }

    public function edit(Advertisement $advertisement): View
    {
        $advertisement->load('ageGroups');
        $selectedAgeGroupIds = $advertisement->ageGroups->modelKeys();

        return view('admin.masters.advertisements.form', [
            'advertisement' => $advertisement,
            'ageGroups' => AgeGroup::query()
                ->where('is_active', true)
                ->orWhereIn('id', $selectedAgeGroupIds)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function video(Advertisement $advertisement): BinaryFileResponse
    {
        abort_unless(Storage::disk('public')->exists($advertisement->video_path), 404);

        return response()->file(
            Storage::disk('public')->path($advertisement->video_path),
            ['Content-Type' => 'video/mp4'],
        );
    }

    public function update(Request $request, Advertisement $advertisement): RedirectResponse
    {
        try {
            $data = $this->validated($request, true);
        } catch (ValidationException $exception) {
            return redirect()->route('admin.advertisements.index')
                ->withErrors($exception->errors())
                ->withInput()
                ->with('open_modal', 'advertisements');
        }

        $ageGroupIds = $data['age_groups'] ?? [];
        unset($data['age_groups']);

        $oldVideoPath = $advertisement->video_path;
        $newVideoPath = null;
        if ($request->hasFile('video')) {
            $newVideoPath = $request->file('video')->store('advertisements', 'public');
            if (! $newVideoPath) {
                throw new RuntimeException('Video gagal disimpan ke storage aplikasi.');
            }

            $data['video_path'] = $newVideoPath;
        }

        $data['is_active'] = $request->boolean('is_active');
        $advertisement->update($data);
        $advertisement->ageGroups()->sync($ageGroupIds);

        if ($newVideoPath !== null && $oldVideoPath !== $newVideoPath) {
            Storage::disk('public')->delete($oldVideoPath);
        }

        return redirect()->route('admin.advertisements.index')->with('success', 'Video promosi berhasil diperbarui.');
    }

    public function destroy(Advertisement $advertisement): RedirectResponse
    {
        $videoPath = $advertisement->video_path;
        $advertisement->delete();
        Storage::disk('public')->delete($videoPath);

        return redirect()->route('admin.advertisements.index')->with('success', 'Video promosi berhasil dihapus.');
    }

    private function validated(Request $request, bool $isUpdate = false): array
    {
        $data = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'video' => $isUpdate
                ? ['nullable', 'file', 'mimetypes:video/mp4', 'max:102400']
                : ['required', 'file', 'mimetypes:video/mp4', 'max:102400'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'age_groups' => ['required', 'array', 'min:1'],
            'age_groups.*' => ['required', 'integer', 'exists:age_groups,id'],
            'is_active' => ['sometimes', 'boolean'],
        ])->validate();

        if (
            ! empty($data['starts_at'])
            && ! empty($data['ends_at'])
            && strtotime($data['ends_at']) < strtotime($data['starts_at'])
        ) {
            throw ValidationException::withMessages([
                'ends_at' => 'Tanggal akhir harus sama dengan atau setelah tanggal mulai.',
            ]);
        }

        return $data;
    }
}
