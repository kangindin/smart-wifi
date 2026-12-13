<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\AgeGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PortalController extends Controller
{
    public function index(Request $request): View
    {
        $ageGroups = AgeGroup::query()
            ->where('is_active', true)
            ->orderBy('min_age')
            ->orderBy('name')
            ->get();
        $selectedAgeGroupId = (int) $request->session()->get('portal_age_group_id');
        $selectedAgeGroup = $ageGroups->firstWhere('id', $selectedAgeGroupId);

        if ($selectedAgeGroupId !== 0 && $selectedAgeGroup === null) {
            $request->session()->forget('portal_age_group_id');
        }

        return view('portal.welcome', [
            'ageGroups' => $ageGroups,
            'selectedAgeGroup' => $selectedAgeGroup,
            'advertisements' => $selectedAgeGroup
                ? $this->availableAdvertisements($selectedAgeGroup->id)
                    ->with('ageGroups')
                    ->orderByDesc('created_at')
                    ->get()
                : collect(),
        ]);
    }

    public function selectAgeGroup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'age_group_id' => [
                'required',
                'integer',
                Rule::exists('age_groups', 'id')->where('is_active', true),
            ],
        ]);

        $request->session()->put('portal_age_group_id', (int) $validated['age_group_id']);

        return redirect()->route('portal.home');
    }

    public function video(Advertisement $advertisement): BinaryFileResponse
    {
        $ageGroupId = (int) request()->session()->get('portal_age_group_id');
        abort_if($ageGroupId === 0, 404);

        abort_unless(
            $this->availableAdvertisements($ageGroupId)->whereKey($advertisement->getKey())->exists(),
            404,
        );

        $disk = Storage::disk('public');
        abort_unless($disk->exists($advertisement->video_path), 404);

        return response()->file(
            $disk->path($advertisement->video_path),
            ['Content-Type' => 'video/mp4'],
        );
    }

    private function availableAdvertisements(int $ageGroupId): Builder
    {
        $today = now()->toDateString();

        return Advertisement::query()
            ->where('is_active', true)
            ->where(fn (Builder $query) => $query->whereNull('starts_at')->orWhereDate('starts_at', '<=', $today))
            ->where(fn (Builder $query) => $query->whereNull('ends_at')->orWhereDate('ends_at', '>=', $today))
            ->whereHas(
                'ageGroups',
                fn (Builder $query) => $query
                    ->where('age_groups.is_active', true)
                    ->whereKey($ageGroupId),
            );
    }
}
