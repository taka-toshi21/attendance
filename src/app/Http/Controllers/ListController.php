<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use App\Models\Apply;

class ListController extends Controller
{
    public function attendList(Request $request){
        $currentMonth = $request->month
            ? Carbon::createFromFormat('Y-m', $request->month):now();

        $period = CarbonPeriod::create(
            $currentMonth->copy()->startOfMonth(),
            $currentMonth->copy()->endOfMonth()
        );

        $attendances = Attendance::with('breaks')
            ->where('user_id', Auth::id())
            ->whereMonth('work_date', $currentMonth->month)
            ->whereYear('work_date', $currentMonth->year)
            ->get()
            ->keyBy(function($attendance){
                return Carbon::parse($attendance->work_date)->format('Y-m-d');
            });

        return view('attendList', compact('currentMonth', 'period', 'attendances'));
    }


    public function detail($attendance_id){
        $attendance = Attendance::find($attendance_id);

        return view('detail', compact('attendance'));
    }


    public function applyList(){
        $yetApplications = Apply::where('user_id', Auth::id())
            ->where('status', null)
            ->get();

        $doneApplications = Apply::where('user_id', Auth::id())
            ->where('status', 1)
            ->get();

        return view('applyList', compact('yetApplications', 'doneApplications'));
    }


    public function apply(Request $request, $attendance_id){
        $apply = Apply::create([
            'user_id' => Auth::id(),
            'attendance_id' => $attendance_id,
            'status' => null,
            'name' => $request->name,
            'work_date' => $request->work_date,
            'clock_in' => $request->clock_in,
            'clock_out' => $request->clock_out,
            'reason' => $request->reason
        ]);

        foreach ($request->break_in as $index => $breakIn){
            if (empty($breakIn)) {
                continue;
            }

            $apply->breaks()->create([
                'break_in'  => $breakIn,
                'break_out' => $request->break_out[$index],
            ]);
        }

        return redirect()->route('applyList');
    }


    public function applyDetail($application_id){
        $attendance = Apply::with(['user', 'breaks'])->findOrFail($application_id);

        return view('detail', [
            'attendance' => $attendance,
            'isApplicationDetail' => true,
        ]);
    }

}
