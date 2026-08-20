<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;

class AttendancesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Attendance::insert([
            [
                'user_id' => '2',
                'work_date' => '2026-07-13',
                'clock_in' => '09:00:00',
                'clock_out' => '18:00:00',
            ],
            [
                'user_id' => '3',
                'work_date' => '2026-07-13',
                'clock_in' => '09:00:00',
                'clock_out' => '20:00:00',
            ],
            [
                'user_id' => '2',
                'work_date' => '2026-07-14',
                'clock_in' => '09:00:00',
                'clock_out' => '18:00:00',
            ],
            [
                'user_id' => '3',
                'work_date' => '2026-07-14',
                'clock_in' => '09:00:00',
                'clock_out' => '20:00:00',
            ],
            [
                'user_id' => '2',
                'work_date' => '2026-07-15',
                'clock_in' => '09:00:00',
                'clock_out' => '18:00:00',
            ],
            [
                'user_id' => '3',
                'work_date' => '2026-07-15',
                'clock_in' => '09:00:00',
                'clock_out' => '20:00:00',
            ],
        ]);
    }
}
