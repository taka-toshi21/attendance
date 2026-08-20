<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;

class AttendanceController extends Controller
{
    public function time(){
        $user = Auth::user();

        $attendance = Attendance::with('breaks')
            ->where('user_id', $user->id)
            ->where('work_date', today())
            ->first();

        $status = '勤務外';
        if($attendance){
            $lastBreak = $attendance->breaks()
                ->latest('id')
                ->first();

            if($attendance->clock_out){
                $status = '退勤済';
            }elseif($lastBreak && is_null($lastBreak->break_out)){
                $status = '休憩中';
            }else{
                $status = '出勤中';
            }
        }

        return view('attendance', compact('attendance', 'status'));
    }

    public function clockIn(){
        Attendance::create([
            'user_id' => Auth::id(),
            'work_date' => today(),
            'clock_in' => now(),
        ]);

        return redirect('/attendance');
    }

    public function breakIn(){
        $attendance = Attendance::where('user_id', Auth::id())
            ->where('work_date', today())
            ->firstOrFail();
        $attendance->breaks()->create([
            'break_in' => now(),
        ]);

        return redirect('/attendance');
    }

    public function breakOut(){
        $attendance = Attendance::where('user_id', Auth::id())
            ->where('work_date', today())
            ->firstOrFail();
        $attendance->breaks()->update(['break_out' => now(),]);

        return redirect('/attendance');
    }

    public function clockOut(){
        $attendance = Attendance::where('user_id', Auth::id())
            ->where('work_date', today())
            ->firstOrFail();
        $attendance->update(['clock_out' => now(),]);

        return redirect('/attendance');
    }
}
