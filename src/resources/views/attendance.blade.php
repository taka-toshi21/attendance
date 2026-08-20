@extends('layouts/app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendance.css') }}">
@endsection

@section('content')

<div class="attendance__content">
    <div class="attendance__tug">
    {{ $status }}
    </div>
    <div class="attendance__date" id="current-date">
        {{ now()->format('Y年n月j日') }}
        ({{ ['日','月','火','水','木','金','土'][now()->dayOfWeek] }})
    </div>
    <div class="attendance__time" id="current-time">
        {{ now()->format('H:i') }}
    </div>
    <div class="attendance__button">
        @if($status === '勤務外')
        <form action="{{ route('attendance.clockIn') }}" method="post">
            @csrf
            <button class="attendance__button-submit blackButton" type="submit">出勤</button>
        </form>
        @elseif($status === '出勤中')
        <form action="{{ route('attendance.clockOut') }}" method="post">
            @csrf
            <button class="attendance__button-submit blackButton" type="submit">退勤</button>
        </form>
        <form action="{{ route('attendance.breakIn') }}" method="post">
            @csrf
            <button class="attendance__button-submit whiteButton" type="submit">休憩入</button>
        </form>
        @elseif($status === '休憩中')
        <form action="{{ route('attendance.breakOut') }}" method="post">
            @csrf
            <button class="attendance__button-submit whiteButton" type="submit">休憩戻</button>
        </form>
        @endif
    </div>
    @if($status === '退勤済')
    <div class="after-work__text">
        <span>お疲れ様でした</span>
    </div>
    @endif
</div>
<script>
function updateTime(){
    const now = new Date();
    const week = ['日','月','火','水','木','金','土'];

    document.getElementById('current-date').textContent =
        `${now.getFullYear()}年${now.getMonth() + 1}月${now.getDate()}日(${week[now.getDay()]})`;
    document.getElementById('current-time').textContent =
        `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`
}
updateTime();
setInterval(updateTime, 1000);
</script>

@endsection