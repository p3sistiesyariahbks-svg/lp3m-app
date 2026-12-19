<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\RoleType;
use App\Models\Role;
use Illuminate\Database\Seeder;

final class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::findOrCreate(RoleType::SuperAdmin);
        Role::findOrCreate(RoleType::Admin);
        Role::findOrCreate(RoleType::Operator);
        Role::findOrCreate(RoleType::Supervisor);
        Role::findOrCreate(RoleType::User);
    }
}
