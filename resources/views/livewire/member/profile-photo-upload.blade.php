<div>
    <input type="file" id="profile_photo_input" class="hidden" wire:model="photo" accept="image/*" />
    @error('photo')
        <p class="mt-1 text-xs text-red-200">{{ $message }}</p>
    @enderror
</div>