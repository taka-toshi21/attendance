<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use App\Models\Apply;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dailyAttendance(Request $request){
        $currentDay = $request->day
            ? Carbon::createFromFormat('Y-m-d', $request->day):now();

        $attendances = Attendance::with('breaks')
            ->whereDay('work_date', $currentDay->day)
            ->whereMonth('work_date', $currentDay->month)
            ->whereYear('work_date', $currentDay->year)
            ->get();

        return view('attendListAdmin', compact('currentDay','attendances' ));
    }


    public function detailAdmin($attendance_id){
        $attendance = Attendance::find($attendance_id);

        return view('detailAdmin', compact('attendance'));
    }


    public function staff(){
        $staffs = User::where('role', null)->get();

        return view('staff', compact('staffs'));
    }


    public function specificAttendance(Request $request, $user_id){
        $currentMonth = $request->month
            ? Carbon::createFromFormat('Y-m', $request->month):now();

        $period = CarbonPeriod::create(
            $currentMonth->copy()->startOfMonth(),
            $currentMonth->copy()->endOfMonth()
        );

        $attendances = Attendance::with('breaks')
            ->where('user_id', $user_id)
            ->whereMonth('work_date', $currentMonth->month)
            ->whereYear('work_date', $currentMonth->year)
            ->get()
            ->keyBy(function($attendance){
                return Carbon::parse($attendance->work_date)->format('Y-m-d');
            });

        $user = User::findOrFail($user_id);

        return view('specificAttendance', compact('currentMonth', 'period', 'attendances', 'user_id', 'user'));
    }


    public function applyListAdmin(){
        $yetApplications = Apply::where('status', null)
            ->get();

        $doneApplications = Apply::where('status', 1)
            ->get();

        return view('applyListAdmin', compact('yetApplications', 'doneApplications'));
    }


    public function approval($attendance_correct_request_id){
        $attendance = Apply::find($attendance_correct_request_id);

        return view('approval', compact('attendance'));
    }


    public function approveStamp($attendance_correct_request_id){
        $application = Apply::with('breaks')
            ->findOrFail($attendance_correct_request_id);

        DB::transaction(function()use($application){
            $attendance = $application->attendance;

            $attendance->update([
                'work_date' => $application->work_date,
                'clock_in'  => $application->clock_in,
                'clock_out' => $application->clock_out,
            ]);

            $attendance->breaks()->delete();

            foreach($application->breaks as $changeBreak){
                $attendance->breaks()->create([
                    'break_in'  => $changeBreak->break_in,
                    'break_out' => $changeBreak->break_out,
                ]);
            }

            $application->update([
                'status' => 1,
            ]);
        });

        return redirect('/admin/stamp_correction_request/list');
    }
}
