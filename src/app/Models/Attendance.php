<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\belongsTo;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'work_date',
        'clock_in',
        'clock_out',
    ];

    protected $casts = [
        'clock_in' => 'datetime',
        'clock_out' => 'datetime',
        'work_date' => 'date',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function breaks(){
        return $this->hasMany(BreakTime::class);
    }

    public function applications(){
        return $this->hasMany(Apply::class);
    }

    public function getBreakMinutesAttribute(){
        return $this->breaks->sum(function($break){
            if(!$break->break_in || !$break->break_out){
                return 0;
            }
            return $break->break_in->diffInMinutes($break->break_out);
        });
    }

    public function getBreakTimeAttribute(){
        return sprintf('%02d:%02d', intdiv($this->break_minutes, 60), $this->break_minutes % 60);
    }

    public function getTotalWorkTimeAttribute(){
        if(!$this->clock_out){
            return "";
        }
        $workMinutes = $this->clock_in->diffInMinutes($this->clock_out);

        $totalWork = $workMinutes - $this->break_minutes;

        return sprintf('%02d:%02d', intdiv($totalWork, 60), $totalWork % 60);
    }
}
