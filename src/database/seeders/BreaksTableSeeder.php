<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BreakTime;

class BreaksTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        BreakTime::insert([
            [
                'Attendance_id' => '1',
                'break_in' => '12:00:00',
                'break_out' => '13:00:00',
            ],
            [
                'Attendance_id' => '2',
                'break_in' => '12:00:00',
                'break_out' => '13:00:00',
            ],
            [
                'Attendance_id' => '3',
                'break_in' => '12:00:00',
                'break_out' => '13:00:00',
            ],
            [
                'Attendance_id' => '4',
                'break_in' => '12:00:00',
                'break_out' => '13:00:00',
            ],
            [
                'Attendance_id' => '4',
                'break_in' => '18:00:00',
                'break_out' => '19:00:00',
            ],
            [
                'Attendance_id' => '5',
                'break_in' => '12:00:00',
                'break_out' => '13:00:00',
            ],
            [
                'Attendance_id' => '6',
                'break_in' => '12:00:00',
                'break_out' => '13:00:00',
            ],
            [
                'Attendance_id' => '6',
                'break_in' => '18:00:00',
                'break_out' => '18:30:00',
            ],
        ]);
    }
}
