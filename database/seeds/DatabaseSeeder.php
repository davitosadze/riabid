<?php

namespace Database\Seeders;

use App\Permission;
use App\Role;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Role::create([
            'id' => 1,
            'name' => 'Super Admin',
            'guard_name' => 'web'
        ]);

        Role::create([
            'id' => 2,
            'name' => 'Curator',
            'guard_name' => 'web'
        ]);

        Role::create([
            'id' => 3,
            'name' => 'Customer',
            'guard_name' => 'web'
        ]);


        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $mainPermissions = [
            "users_access",
            "artworks_access",
            "artists_access",
            "auctions_access",

            "orders_access",
            "subscriptions_access",
            "collections_access",
            "press_access",

            "blog_access",
            "site_settings_access",
            "contact_access",
        ];

        foreach ($mainPermissions as $permission) {
            Permission::create([
                'name' => $permission,
                'guard_name' => 'web',
                'group' => 'Main'
            ]);
        }
    }
}
