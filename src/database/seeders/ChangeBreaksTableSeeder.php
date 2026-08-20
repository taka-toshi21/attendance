<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ChangeBreak;

class ChangeBreaksTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ChangeBreak::insert([
            [
                'application_id' => '1',
                'break_in' => '12:00:00',
                'break_out' => '13:00:00',
            ],
            [
                'application_id' => '2',
                'break_in' => '12:00:00',
                'break_out' => '13:00:00',
            ],
            [
                'application_id' => '2',
                'break_in' => '18:00:00',
                'break_out' => '19:00:00',
            ],
            [
                'application_id' => '2',
                'break_in' => '20:00:00',
                'break_out' => '20:30:00',
            ],
        ]);
    }
}
