<?php

namespace Tests\Feature;

use App\Models\Advertisement;
use App\Models\AgeGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PortalAdvertisementTest extends TestCase
{
    use RefreshDatabase;

    public function test_portal_renders_and_streams_a_current_active_video(): void
    {
        Storage::fake('public');
        $ageGroup = AgeGroup::create([
            'name' => 'Dewasa',
            'is_active' => true,
        ]);
        $videoPath = UploadedFile::fake()
            ->create('layanan.mp4', 64, 'video/mp4')
            ->store('advertisements', 'public');
        $advertisement = Advertisement::create([
            'title' => 'Informasi layanan',
            'description' => 'Informasi terbaru untuk pengunjung.',
            'video_path' => $videoPath,
            'starts_at' => now()->subDay()->toDateString(),
            'ends_at' => now()->addDay()->toDateString(),
            'is_active' => true,
        ]);
        $advertisement->ageGroups()->attach($ageGroup);

        $this->get('/')
            ->assertOk()
            ->assertSeeText('Pilih rentang usia')
            ->assertDontSeeText('Informasi layanan');

        $this->get(route('portal.advertisements.video', $advertisement))
            ->assertNotFound();

        $this->post(route('portal.age-group'), [
            'age_group_id' => $ageGroup->id,
        ])->assertRedirect(route('portal.home'));

        $this->get('/')
            ->assertOk()
            ->assertSeeText('Video informasi')
            ->assertSeeText('Informasi layanan')
            ->assertSeeText('Informasi terbaru untuk pengunjung.')
            ->assertSee('id="connectWifi" type="button" disabled', false)
            ->assertSee('requiredSeconds = 20', false)
            ->assertSee(route('portal.advertisements.video', $advertisement), false)
            ->assertSee('preload="metadata"', false);

        $this->get(route('portal.advertisements.video', $advertisement))
            ->assertOk()
            ->assertHeader('Content-Type', 'video/mp4');
    }

    public function test_portal_hides_inactive_out_of_date_and_untargeted_videos(): void
    {
        $activeAgeGroup = AgeGroup::create([
            'name' => 'Remaja',
            'is_active' => true,
        ]);
        $inactiveAgeGroup = AgeGroup::create([
            'name' => 'Kategori nonaktif',
            'is_active' => false,
        ]);
        $otherActiveAgeGroup = AgeGroup::create([
            'name' => 'Anak',
            'is_active' => true,
        ]);

        $current = $this->createAdvertisement('Video aktif');
        $current->ageGroups()->attach($activeAgeGroup);

        $inactive = $this->createAdvertisement('Video nonaktif', ['is_active' => false]);
        $inactive->ageGroups()->attach($activeAgeGroup);

        $future = $this->createAdvertisement('Video terjadwal', [
            'starts_at' => now()->addDay()->toDateString(),
        ]);
        $future->ageGroups()->attach($activeAgeGroup);

        $expired = $this->createAdvertisement('Video kedaluwarsa', [
            'ends_at' => now()->subDay()->toDateString(),
        ]);
        $expired->ageGroups()->attach($activeAgeGroup);

        $untargeted = $this->createAdvertisement('Video target nonaktif');
        $untargeted->ageGroups()->attach($inactiveAgeGroup);

        $otherTarget = $this->createAdvertisement('Video target rentang lain');
        $otherTarget->ageGroups()->attach($otherActiveAgeGroup);

        $this->post(route('portal.age-group'), [
            'age_group_id' => $activeAgeGroup->id,
        ])->assertRedirect(route('portal.home'));

        $this->get('/')
            ->assertOk()
            ->assertSeeText('Video aktif')
            ->assertDontSeeText('Video nonaktif')
            ->assertDontSeeText('Video terjadwal')
            ->assertDontSeeText('Video kedaluwarsa')
            ->assertDontSeeText('Video target nonaktif')
            ->assertDontSeeText('Video target rentang lain');

        $this->get(route('portal.advertisements.video', $inactive))
            ->assertNotFound();

        $this->get(route('portal.advertisements.video', $otherTarget))
            ->assertNotFound();
    }

    private function createAdvertisement(string $title, array $attributes = []): Advertisement
    {
        return Advertisement::create(array_merge([
            'title' => $title,
            'video_path' => 'advertisements/'.Str::slug($title).'.mp4',
            'is_active' => true,
        ], $attributes));
    }
}
