@extends('layouts/appAdmin')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendList.css') }}">
@endsection

@section('content')

<div class="attend-list__content">
    <div class="attend-list__header">
        <h2>{{ $user->name }}の勤怠</h2>
    </div>
    <div class="attend-list__month">
        <a href="{{ route('specificAttendance', ['user_id' => $user_id, 'month' => $currentMonth->copy()->subMonth()    ->format('Y-m')]) }}" class="attend-list__month-btn">
            <i class="fa-solid fa-chevron-left"></i>
            前月
        </a>
        <div class="current-month">
            <i class="fa-solid fa-calendar-days"></i>
            <span>{{ $currentMonth->format('Y/m') }}</span>
        </div>
        <a href="{{ route('specificAttendance', ['user_id' => $user_id, 'month' => $currentMonth->copy()->addMonth()->format('Y-m')]) }}" class="attend-list__month-btn">
            翌月
            <i class="fa-solid fa-chevron-right"></i>
        </a>
    </div>
    <div class="attend-list__table">
        <table>
            <thead>
                <tr>
                    <th>日付</th>
                    <th>出勤</th>
                    <th>退勤</th>
                    <th>休憩</th>
                    <th>合計</th>
                    <th>詳細</th>
                </tr>
            </thead>
            <tbody>
                @foreach($period as $date)
                    @php
                        $attendance = $attendances[$date->format('Y-m-d')] ?? null;
                    @endphp
                    <tr>
                        <td>{{ $date->locale('ja')->isoFormat('MM/DD(ddd)') }}</td>
                        <td>{{ $attendance?->clock_in?->format('H:i') }}</td>
                        <td>{{ $attendance?->clock_out?->format('H:i') }}</td>
                        <td>{{ $attendance?->break_time }}</td>
                        <td>{{ $attendance?->total_work_time }}</td>
                        <td>
                            @if($attendance)
                            <a href="{{ route('detailAdmin', ['attendance_id' => $attendance->id]) }}">詳細</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection