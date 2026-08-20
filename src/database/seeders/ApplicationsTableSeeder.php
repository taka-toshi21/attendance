<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Apply;

class ApplicationsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Apply::insert([
            [
                'user_id' => '2',
                'attendance_id' => '1',
                'status' => null,
                'name' => 'test2',
                'work_date' => '2026-07-13',
                'clock_in' => '09:00:00',
                'clock_out' => '18:30:00',
                'reason' => '問い合わせ対応のため',
            ],
            [
                'user_id' => '3',
                'attendance_id' => '4',
                'status' => null,
                'name' => 'test3',
                'work_date' => '2026-07-14',
                'clock_in' => '09:00:00',
                'clock_out' => '21:00:00',
                'reason' => '申請対応のため',
            ],
        ]);
    }
}
