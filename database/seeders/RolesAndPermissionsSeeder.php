<?php

namespace Database\Seeders;

use App\Services\Authorization\RolePermissionSetupService;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(RolePermissionSetupService $setup): void
    {
        $setup->sync();
    }
}
