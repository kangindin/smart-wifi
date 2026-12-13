<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgeGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AgeGroupController extends Controller
{
    public function index(): View
    {
        return view('admin.masters.age-groups.index', [
            'ageGroups' => AgeGroup::query()->withCount('advertisements')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.masters.age-groups.form', ['ageGroup' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $data = $this->validated($request);
        } catch (ValidationException $exception) {
            return redirect()->route('admin.age-groups.index')
                ->withErrors($exception->errors())
                ->withInput()
                ->with('open_modal', 'age-groups');
        }

        $data['is_active'] = $request->boolean('is_active');
        AgeGroup::create($data);

        return redirect()->route('admin.age-groups.index')->with('success', 'Kelompok usia berhasil ditambahkan.');
    }

    public function edit(AgeGroup $age_group): View
    {
        return view('admin.masters.age-groups.form', ['ageGroup' => $age_group]);
    }

    public function update(Request $request, AgeGroup $age_group): RedirectResponse
    {
        try {
            $data = $this->validated($request, $age_group);
        } catch (ValidationException $exception) {
            return redirect()->route('admin.age-groups.index')
                ->withErrors($exception->errors())
                ->withInput()
                ->with('open_modal', 'age-groups');
        }

        $data['is_active'] = $request->boolean('is_active');
        $age_group->update($data);

        return redirect()->route('admin.age-groups.index')->with('success', 'Kelompok usia berhasil diperbarui.');
    }

    public function destroy(AgeGroup $age_group): RedirectResponse
    {
        if ($age_group->advertisements()->exists()) {
            return back()->with('error', 'Kelompok usia tidak dapat dihapus selama masih dipakai video promosi.');
        }

        $age_group->delete();

        return redirect()->route('admin.age-groups.index')->with('success', 'Kelompok usia berhasil dihapus.');
    }

    private function validated(Request $request, ?AgeGroup $ageGroup = null): array
    {
        $data = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('age_groups', 'name')->ignore($ageGroup?->id),
            ],
            'min_age' => ['nullable', 'integer', 'min:0', 'max:120'],
            'max_age' => ['nullable', 'integer', 'min:0', 'max:120'],
            'is_active' => ['sometimes', 'boolean'],
        ])->validate();

        if (
            isset($data['min_age'], $data['max_age'])
            && (int) $data['max_age'] < (int) $data['min_age']
        ) {
            throw ValidationException::withMessages([
                'max_age' => 'Usia maksimum harus sama dengan atau lebih besar dari usia minimum.',
            ]);
        }

        return $data;
    }
}
