<?php

namespace App\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortfolioDemoSeeder extends Seeder
{
    public function run(): void
    {
        $allowed = app()->environment('testing') ? ':memory:' : database_path('p5_demo.sqlite');
        if (!app()->environment('local', 'testing') || DB::getDriverName() !== 'sqlite' || DB::getDatabaseName() !== $allowed) {
            throw new \RuntimeException('Only the isolated portfolio SQLite database is allowed.');
        }
        $password = app()->environment('testing') ? 'demo-test-only' : env('P5_DEMO_PASSWORD');
        if (!$password) {
            throw new \RuntimeException('Set P5_DEMO_PASSWORD before running the demo seeder.');
        }
        DB::transaction(function () use ($password): void {
            DB::table('users')->updateOrInsert(['email' => 'admin@example.test'], [
                'name' => 'Admin Demo', 'password' => bcrypt($password), 'role' => 1,
            ]);
            foreach ([2 => 'Orang Tua Demo', 3 => 'Pengasuh Demo'] as $role => $name) {
                DB::table('users')->updateOrInsert(['id' => $role], [
                    'name' => $name, 'email' => 'demo'.$role.'@example.test',
                    'password' => bcrypt($password), 'role' => $role,
                ]);
            }
            DB::table('biodataemployee')->updateOrInsert(['id_biodataEmployee' => 1], [
                'id_account' => 3, 'full_name' => 'Pengasuh Demo', 'gender' => 'F', 'join_date' => '2025-01-01',
                'brith_date' => '1994-01-01', 'brith_place' => 'Contoh', 'address' => 'Jalan Demo', 'phone_number' => 0,
                'status' => 'Aktif', 'religion' => '-', 'last_education' => '-', 'institution' => '-',
            ]);
            DB::table('biodataparent')->updateOrInsert(['id_biodataParent' => 1], [
                'id_account' => 2, 'first_name' => 'Wali', 'last_name' => 'Demo', 'father_name' => 'Ayah Demo',
                'mother_name' => 'Ibu Demo', 'birth_date' => '1993-01-01', 'brith_place' => 'Contoh',
                'gender' => '-', 'address' => 'Jalan Demo', 'phone_number' => 0,
            ]);
            foreach (['Bermain balok','Melukis','Membaca cerita','Bermain musik','Meronce','Berkebun'] as $index => $activity) {
                $id = $index + 1;
                DB::table('biodatachild')->updateOrInsert(['id_biodataChild' => $id], [
                    'id_biodataParent' => 1, 'full_name' => sprintf('Peserta %02d', $id),
                    'first_name' => 'Peserta', 'last_name' => (string) $id, 'nickname' => "P$id",
                    'brith_date' => '2022-01-01', 'brith_place' => '-', 'gender' => '-',
                    'child_outside_activity' => $activity,
                ]);

                DB::table('waitinglist')->updateOrInsert(['id_waitingList' => $id], [
                    'id_biodataChild' => $id, 'date' => today(), 'status' => 'Pending',
                ]);
                DB::table('transaction')->updateOrInsert(['id_transaction' => $id], [
                    'id_biodataChild' => $id, 'date' => today(), 'nominal' => 200000,
                    'packet' => '2 weeks', 'link_transfer' => '-', 'status' => 'Success',
                ]);
            }
        });
    }
}
