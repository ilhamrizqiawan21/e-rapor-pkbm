<?php

namespace Database\Seeders;

use App\Enums\RoleCode;
use App\Enums\UserStatus;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class E2eSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DatabaseSeeder::class);
        $this->call(AcademicProgressionE2eSeeder::class);

        $institution = Institution::query()->firstOrFail();

        $emptyInstitution = Institution::query()->create(['name' => 'PKBM Tanpa Periode']);
        User::factory()->withRole(RoleCode::Admin)->create([
            'institution_id' => $emptyInstitution->id,
            'username' => 'admin-tanpa-periode',
        ]);

        User::query()->updateOrCreate(
            ['username' => 'inactive'],
            [
                'institution_id' => $institution->getKey(),
                'name' => 'Pengguna Nonaktif E2E',
                'email' => 'inactive@erapor.test',
                'password' => Hash::make('password'),
                'status' => UserStatus::Inactive,
            ],
        );
    }
}
