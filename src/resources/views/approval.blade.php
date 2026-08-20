@extends('layouts/appAdmin')

@section('css')
<link rel="stylesheet" href="{{ asset('css/detail.css') }}">
@endsection

@section('content')

<div class="detail__content">
    <div class="detail__header">
        <h2>勤怠詳細</h2>
    </div>
    <form action="{{ route('approveStamp', ['attendance_correct_request_id' => $attendance->id]) }}" method="post">
        @csrf
        <div class="form__group">
            <fieldset>
                <div class="form__group-cohesion">
                    <div class="form__group-title">
                        <span class="form__label-item">名前</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input-text">
                            <span>{{ $attendance->user->name }}</span>
                            <input type="hidden" name="name" value="{{ $attendance->user->name }}">
                        </div>
                    </div>
                </div>
                <div class="form__group-cohesion">
                    <div class="form__group-title">
                        <span class="form__label-item">日付</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input-text">
                            <span>{{ $attendance->work_date->format('Y年m月j日') }}</span>
                            <input type="hidden" name="work_date"
                                value="{{ $attendance->work_date }}">
                        </div>
                    </div>
                </div>
                <div class="form__group-cohesion">
                    <div class="form__group-title">
                        <span class="form__label-item">出勤・退勤</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input-time">
                            <span class="form__input-display">{{ $attendance->clock_in->format('H:i') }}</span>
                            <input type="hidden" name="clock_in"
                                value="{{ $attendance->clock_in->format('H:i') }}">
                        </div>
                        <div class="form__input-joint">
                            <span>〜</span>
                        </div>
                        <div class="form__input-time">
                            <span class="form__input-display">{{ $attendance->clock_out->format('H:i') }}</span>
                            <input type="hidden" name="clock_out"
                                value="{{ $attendance->clock_out->format('H:i') }}">
                        </div>
                    </div>
                </div>
                @foreach($attendance->breaks as $break)
                <div class="form__group-cohesion">
                    <div class="form__group-title">
                        <span class="form__label-item">休憩{{ $loop->iteration }}</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input-time">
                            <span class="form__input-display">{{ $break->break_in->format('H:i') }}</span>
                            <input type="hidden" name="break_in[]"
                                value="{{ $break->break_in->format('H:i') }}">
                        </div>
                        <div class="form__input-joint">
                            <span>〜</span>
                        </div>
                        <div class="form__input-time">
                            <span class="form__input-display">{{ $break->break_out->format('H:i') }}</span>
                            <input type="hidden" name="break_out[]"
                                value="{{ $break->break_out->format('H:i') }}">
                        </div>
                    </div>
                </div>
                @endforeach
                <div class="form__group-cohesion">
                    <div class="form__group-title">
                        <span class="form__label-item">備考</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input-textarea">
                            <span class="form__textarea-display">{{ $attendance->reason ?? '' }}</span>
                            <textarea name="reason" hidden>{{ $attendance->reason ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
            </fieldset>
            <div class="form__button">
                @if($attendance->status === null)
                <button class="form__button-submit" type="submit">承認</button>
                @else
                <button class="form__button-done" type="button" disable>承認済み</button>
                @endif
            </div>
        </div>
    </form>
</div>

@endsection