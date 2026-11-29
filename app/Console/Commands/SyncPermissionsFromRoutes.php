<?php

namespace App\Console\Commands;

use App\Policies\PermissionPolicy;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SyncPermissionsFromRoutes extends Command
{
    protected $signature = 'permissions:sync';

    protected $description = 'Create permissions for named routes and policy abilities, and grant them all to the admin role';

    private const IGNORED_PREFIXES = ['debugbar', 'livewire', 'default.livewire', 'verification', 'password', 'storage', 'sanctum'];

    private const IGNORED_ROUTES = ['login', 'logout', 'register'];

    public function handle(): int
    {
        $names = $this->routePermissions()->merge($this->policyPermissions())->unique()->sort()->values();

        $created = 0;

        foreach ($names as $name) {
            $permission = Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);

            if ($permission->wasRecentlyCreated) {
                $created++;
                $this->line("Created permission: {$name}");
            }
        }

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web'])
            ->syncPermissions(Permission::all());

        $this->info("Done. Created {$created} new permissions; the admin role holds all {$names->count()}.");

        return self::SUCCESS;
    }

    /**
     * @return Collection<int, string>
     */
    private function routePermissions(): Collection
    {
        return collect(Route::getRoutes()->getRoutes())
            ->map(fn ($route) => $route->getName())
            ->filter(fn (?string $name) => $name !== null
                && ! in_array($name, self::IGNORED_ROUTES, true)
                && ! collect(self::IGNORED_PREFIXES)->contains(fn ($prefix) => str_starts_with($name, $prefix)));
    }

    /**
     * @return Collection<int, string>
     */
    private function policyPermissions(): Collection
    {
        return collect(Gate::policies())
            ->filter(fn (string $policy) => is_subclass_of($policy, PermissionPolicy::class))
            ->flatMap(fn (string $policy) => array_values($policy::permissions()));
    }
}
