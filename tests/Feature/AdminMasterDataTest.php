<?php

namespace Tests\Feature;

use App\Models\Advertisement;
use App\Models\AgeGroup;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMasterDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sidebar_links_to_each_master(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('id="sidebarToggle"', false)
            ->assertSee('aria-controls="adminSidebar"', false)
            ->assertSee('class="sidebar-backdrop"', false)
            ->assertSee(route('admin.branches.index'))
            ->assertSee(route('admin.unifi-sites.index'))
            ->assertSee(route('admin.age-groups.index'))
            ->assertSee(route('admin.advertisements.index'));
    }

    public function test_each_master_page_provides_modal_forms_for_create_and_edit(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $branch = Branch::create([
            'code' => 'JKT01',
            'name' => 'Kang Idin Jakarta',
            'is_active' => true,
        ]);
        $ageGroup = AgeGroup::create([
            'name' => 'Dewasa',
            'min_age' => 18,
            'max_age' => 59,
            'is_active' => true,
        ]);
        $site = $branch->unifiSites()->create([
            'name' => 'Jakarta Main',
            'site_id' => 'site-jkt01',
            'is_active' => true,
        ]);
        $advertisement = Advertisement::create([
            'title' => 'Informasi layanan',
            'video_path' => 'advertisements/layanan.mp4',
            'is_active' => true,
        ]);
        $advertisement->ageGroups()->attach($ageGroup);

        $this->actingAs($admin)
            ->get(route('admin.branches.index'))
            ->assertOk()
            ->assertSee('data-bs-target="#branchesModal"', false)
            ->assertSee('data-mode="edit"', false)
            ->assertSee('id="branchesForm"', false);

        $this->get(route('admin.unifi-sites.index'))
            ->assertOk()
            ->assertSee('data-bs-target="#unifiSitesModal"', false)
            ->assertSee('data-mode="edit"', false)
            ->assertSee('id="unifiSitesForm"', false);

        $this->get(route('admin.age-groups.index'))
            ->assertOk()
            ->assertSee('data-bs-target="#ageGroupsModal"', false)
            ->assertSee('data-mode="edit"', false)
            ->assertSee('id="ageGroupsForm"', false);

        $this->get(route('admin.advertisements.index'))
            ->assertOk()
            ->assertSee('data-bs-target="#advertisementsModal"', false)
            ->assertSee('data-mode="edit"', false)
            ->assertSee('id="advertisementsForm"', false);
    }

    public function test_validation_error_reopens_master_form_modal_with_old_input(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->from(route('admin.branches.index'))
            ->post(route('admin.branches.store'), [
                'code' => 'invalid code',
                'name' => 'Cabang uji',
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.branches.index'))
            ->assertSessionHas('open_modal', 'branches')
            ->assertSessionHasErrors('code');

        $this->get(route('admin.branches.index'))
            ->assertOk()
            ->assertSee('data-open="true"', false)
            ->assertSee('value="invalid code"', false)
            ->assertSee('name="is_active" value="0"', false)
            ->assertDontSee('id="branchActive" type="checkbox" name="is_active" value="1" checked', false)
            ->assertSee('id="branchesModal"', false);
    }

    public function test_update_validation_error_reopens_the_edit_modal_for_that_record(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $branch = Branch::create([
            'code' => 'JKT01',
            'name' => 'Kang Idin Jakarta',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.branches.update', $branch), [
                'record_id' => $branch->id,
                'code' => 'invalid code',
                'name' => 'Nama baru',
                '_method' => 'PUT',
            ])
            ->assertRedirect(route('admin.branches.index'))
            ->assertSessionHas('open_modal', 'branches')
            ->assertSessionHasErrors('code');

        $this->get(route('admin.branches.index'))
            ->assertOk()
            ->assertSee('data-open="true"', false)
            ->assertSee('value="Nama baru"', false)
            ->assertSee('action="'.route('admin.branches.update', $branch).'"', false)
            ->assertSee('name="_method" value="PUT"', false);
    }

    public function test_admin_can_create_a_branch_and_map_a_unifi_site(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.branches.store'), [
                'code' => 'JKT01',
                'name' => 'Kang Idin Jakarta',
                'address' => 'Jakarta',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.branches.index'));

        $branch = Branch::query()->where('code', 'JKT01')->firstOrFail();

        $this->post(route('admin.unifi-sites.store'), [
            'branch_id' => $branch->id,
            'name' => 'Jakarta Main',
            'site_id' => 'site-jkt01',
            'controller_name' => 'Controller Pusat',
            'is_active' => '1',
        ])->assertRedirect(route('admin.unifi-sites.index'));

        $this->assertDatabaseHas('unifi_sites', [
            'branch_id' => $branch->id,
            'site_id' => 'site-jkt01',
        ]);

        $this->delete(route('admin.branches.destroy', $branch))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('branches', ['id' => $branch->id]);
    }

    public function test_age_group_accepts_a_valid_range_and_rejects_an_invalid_range(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.age-groups.store'), [
                'name' => 'Dewasa',
                'min_age' => 18,
                'max_age' => 59,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.age-groups.index'));

        $this->post(route('admin.age-groups.store'), [
            'name' => 'Rentang tidak valid',
            'min_age' => 60,
            'max_age' => 18,
            'is_active' => '1',
        ])->assertSessionHasErrors('max_age');

        $this->assertDatabaseHas('age_groups', ['name' => 'Dewasa']);
        $this->assertDatabaseMissing('age_groups', ['name' => 'Rentang tidak valid']);
    }

    public function test_admin_can_upload_and_preview_a_100_mb_targeted_mp4(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $ageGroup = AgeGroup::create([
            'name' => 'Dewasa',
            'min_age' => 18,
            'max_age' => 59,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.advertisements.store'), [
                'title' => 'Informasi layanan',
                'video' => UploadedFile::fake()->create('layanan.mp4', 102400, 'video/mp4'),
                'age_groups' => [$ageGroup->id],
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.advertisements.index'));

        $advertisement = Advertisement::query()->firstOrFail();
        Storage::disk('public')->assertExists($advertisement->video_path);

        $this->get(route('admin.advertisements.video', $advertisement))
            ->assertOk()
            ->assertHeader('Content-Type', 'video/mp4');
    }

    public function test_admin_cannot_upload_a_video_larger_than_100_mb(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $ageGroup = AgeGroup::create([
            'name' => 'Semua umur',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.advertisements.store'), [
                'title' => 'Video terlalu besar',
                'video' => UploadedFile::fake()->create('besar.mp4', 102401, 'video/mp4'),
                'age_groups' => [$ageGroup->id],
            ])
            ->assertSessionHasErrors('video');

        $this->assertDatabaseCount('advertisements', 0);
    }
}
