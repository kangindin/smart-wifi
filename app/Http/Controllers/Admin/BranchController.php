<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BranchController extends Controller
{
    public function index(): View
    {
        return view('admin.masters.branches.index', [
            'branches' => Branch::query()->withCount('unifiSites')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.masters.branches.form', ['branch' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $data = $this->validated($request);
        } catch (ValidationException $exception) {
            return redirect()->route('admin.branches.index')
                ->withErrors($exception->errors())
                ->withInput()
                ->with('open_modal', 'branches');
        }

        $data['is_active'] = $request->boolean('is_active');

        Branch::create($data);

        return redirect()->route('admin.branches.index')->with('success', 'Cabang berhasil ditambahkan.');
    }

    public function edit(Branch $branch): View
    {
        return view('admin.masters.branches.form', compact('branch'));
    }

    public function update(Request $request, Branch $branch): RedirectResponse
    {
        try {
            $data = $this->validated($request, $branch);
        } catch (ValidationException $exception) {
            return redirect()->route('admin.branches.index')
                ->withErrors($exception->errors())
                ->withInput()
                ->with('open_modal', 'branches');
        }

        $data['is_active'] = $request->boolean('is_active');
        $branch->update($data);

        return redirect()->route('admin.branches.index')->with('success', 'Cabang berhasil diperbarui.');
    }

    public function destroy(Branch $branch): RedirectResponse
    {
        if ($branch->unifiSites()->exists()) {
            return back()->with('error', 'Cabang tidak dapat dihapus selama masih memiliki site UniFi.');
        }

        $branch->delete();

        return redirect()->route('admin.branches.index')->with('success', 'Cabang berhasil dihapus.');
    }

    private function validated(Request $request, ?Branch $branch = null): array
    {
        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:32',
                'alpha_dash',
                Rule::unique('branches', 'code')->ignore($branch?->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }
}
