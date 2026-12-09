<?php

namespace App\Livewire\Member;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProfilePhotoUpload extends Component
{
    use WithFileUploads;

    public $photo;

    public function updatedPhoto(): void
    {
        $this->validate([
            'photo' => 'image|max:2048',
        ]);

        $path = $this->photo->store('profile-photos', 'public');

        $user = Auth::user();
        if ($user && $user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        if ($user) {
            $user->photo = $path;
            $user->save();
        }

        $this->reset('photo');
        $this->dispatch('profile-photo-updated');
    }

    public function render()
    {
        return view('livewire.member.profile-photo-upload');
    }
}