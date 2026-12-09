<?php

namespace Tests\Feature\Settings;

use App\Livewire\Member\ProfilePhotoUpload;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProfilePhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_upload_profile_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $this->actingAs($user);

        $file = UploadedFile::fake()->image('avatar.jpg');

        Livewire::test(ProfilePhotoUpload::class)
            ->set('photo', $file);

        $user->refresh();

        $this->assertNotNull($user->photo);
        Storage::disk('public')->assertExists($user->photo);
    }

    public function test_profile_photo_validation_rules(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $this->actingAs($user);

        $file = UploadedFile::fake()->create('document.pdf', 500);

        Livewire::test(ProfilePhotoUpload::class)
            ->set('photo', $file)
            ->assertHasErrors(['photo']);

        $user->refresh();
        $this->assertNull($user->photo);
    }
}