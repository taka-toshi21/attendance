<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Attendance;
use App\Models\ChangeBreak;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\belongsTo;

class Apply extends Model
{
    use HasFactory;

    protected $table = 'applications';

    protected $fillable = [
        'user_id',
        'attendance_id',
        'status',
        'name',
        'work_date',
        'clock_in',
        'clock_out',
        'reason',
    ];

    protected $casts = [
        'clock_in' => 'datetime',
        'clock_out' => 'datetime',
        'work_date' => 'date',
    ];

    public function breaks(){
        return $this->hasMany(ChangeBreak::class, 'application_id');
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function attendance(){
        return $this->belongsTo(Attendance::class);
    }

    public function getStatusLabelAttribute(){
        return match ($this->status) {
            null => '承認待ち',
            0 => '却下',
            1 => '承認済み',
        };
    }
}
