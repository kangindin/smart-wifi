<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\UnifiSite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UnifiSiteController extends Controller
{
    public function index(): View
    {
        return view('admin.masters.unifi-sites.index', [
            'sites' => UnifiSite::query()->with('branch')->orderBy('name')->paginate(15),
            'branches' => Branch::query()->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.masters.unifi-sites.form', [
            'site' => null,
            'branches' => Branch::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $data = $this->validated($request);
        } catch (ValidationException $exception) {
            return redirect()->route('admin.unifi-sites.index')
                ->withErrors($exception->errors())
                ->withInput()
                ->with('open_modal', 'unifi-sites');
        }

        $data['is_active'] = $request->boolean('is_active');

        UnifiSite::create($data);

        return redirect()->route('admin.unifi-sites.index')->with('success', 'Site UniFi berhasil ditambahkan.');
    }

    public function edit(UnifiSite $unifi_site): View
    {
        return view('admin.masters.unifi-sites.form', [
            'site' => $unifi_site,
            'branches' => Branch::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, UnifiSite $unifi_site): RedirectResponse
    {
        try {
            $data = $this->validated($request, $unifi_site);
        } catch (ValidationException $exception) {
            return redirect()->route('admin.unifi-sites.index')
                ->withErrors($exception->errors())
                ->withInput()
                ->with('open_modal', 'unifi-sites');
        }

        $data['is_active'] = $request->boolean('is_active');
        $unifi_site->update($data);

        return redirect()->route('admin.unifi-sites.index')->with('success', 'Site UniFi berhasil diperbarui.');
    }

    public function destroy(UnifiSite $unifi_site): RedirectResponse
    {
        $unifi_site->delete();

        return redirect()->route('admin.unifi-sites.index')->with('success', 'Site UniFi berhasil dihapus.');
    }

    private function validated(Request $request, ?UnifiSite $site = null): array
    {
        return $request->validate([
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'name' => ['required', 'string', 'max:255'],
            'site_id' => [
                'required',
                'string',
                'max:120',
                Rule::unique('unifi_sites', 'site_id')
                    ->where('branch_id', $request->input('branch_id'))
                    ->ignore($site?->id),
            ],
            'controller_name' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }
}
