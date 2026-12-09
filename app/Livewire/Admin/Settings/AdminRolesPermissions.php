<?php

namespace App\Livewire\Admin\Settings;

use App\Models\Role;
use Livewire\Component;

class AdminRolesPermissions extends Component
{
    public bool $showRoleModal = false;

    public ?int $editingRoleId = null;

    /** @var array<string, array<string>> */
    public array $permissionGroups = [];

    public function openEditRole(int $id): void
    {
        $role = Role::query()->findOrFail($id);
        $this->editingRoleId = $role->id;
        $this->permissionGroups = [];
        foreach (array_keys(Role::PERMISSION_GROUPS) as $group) {
            $this->permissionGroups[$group] = is_array($role->{$group}) ? $role->{$group} : [];
        }
        $this->resetErrorBag();
        $this->showRoleModal = true;
    }

    public function closeRoleModal(): void
    {
        $this->showRoleModal = false;
        $this->editingRoleId = null;
    }

    public function saveRole(): void
    {
        if (! $this->editingRoleId) {
            return;
        }

        $this->validate([
            'permissionGroups' => ['array'],
        ]);

        $role = Role::query()->findOrFail($this->editingRoleId);

        $filtered = [];
        foreach (Role::PERMISSION_GROUPS as $group => $actions) {
            $capabilities = $this->permissionGroups[$group] ?? [];
            $filtered[$group] = array_values(array_intersect($capabilities, $actions));
        }

        $role->update($filtered);

        session()->flash('status', __('Permissions updated for :name.', ['name' => $role->name]));
        $this->closeRoleModal();
    }

    public function render()
    {
        $roles = Role::query()
            ->whereIn('slug', Role::PREDEFINED_SLUGS)
            ->orderBy('name', 'asc')
            ->get();

        return view('livewire.admin.settings.admin-roles-permissions', [
            'roles' => $roles,
        ]);
    }
}