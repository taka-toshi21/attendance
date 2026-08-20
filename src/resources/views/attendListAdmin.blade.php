@extends('layouts/appAdmin')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendList.css') }}">
@endsection

@section('content')

<div class="attend-list__content">
    <div class="attend-list__header">
        <h2>{{ $currentDay->format('Y年m月j日') }}の勤怠</h2>
    </div>
    <div class="attend-list__month">
        <a href="{{ route('attendListAdmin', ['day' => $currentDay->copy()->subDay()->format('Y-m-d')]) }}" class="attend-list__month-btn">
            <i class="fa-solid fa-chevron-left"></i>
            前日
        </a>
        <div class="current-month">
            <i class="fa-solid fa-calendar-days calendar-icon" id="calendar-icon"></i>
            <span>{{ $currentDay->format('Y/m/d') }}</span>
            <input
                type="text"
                id="date-picker"
                value="{{ $currentDay->format('Y-m-d') }}"
                style="display: none;"
            >
        </div>
        <a href="{{ route('attendListAdmin', ['day' => $currentDay->copy()->addDay()->format('Y-m-d')]) }}" class="attend-list__month-btn">
            翌日
            <i class="fa-solid fa-chevron-right"></i>
        </a>
    </div>
    <div class="attend-list__table">
        <table>
            <thead>
                <tr>
                    <th>名前</th>
                    <th>出勤</th>
                    <th>退勤</th>
                    <th>休憩</th>
                    <th>合計</th>
                    <th>詳細</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attendances as $attendance)
                <tr>
                    <td>{{ $attendance->user->name }}</td>
                    <td>{{ $attendance->clock_in->format('H:i') }}</td>
                    <td>{{ $attendance->clock_out->format('H:i') }}</td>
                    <td>{{ $attendance->break_time }}</td>
                    <td>{{ $attendance->total_work_time }}</td>
                    <td>
                        <a href="{{ route('detailAdmin', ['attendance_id' => $attendance->id]) }}">詳細</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    const datePicker = flatpickr("#date-picker", {
        locale: "ja",
        dateFormat: "Y-m-d",
        defaultDate: "{{ $currentDay->format('Y-m-d') }}",

        onChange: function(selectedDates, dateStr) {
            if (dateStr) {
                window.location.href =
                    "{{ route('attendListAdmin') }}?day=" + dateStr;
            }
        }
    });

    document.getElementById('calendar-icon').addEventListener('click', function () {
        datePicker.open();
    });
</script>

@endsection