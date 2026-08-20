@extends('layouts/appAdmin')

@section('css')
<link rel="stylesheet" href="{{ asset('css/applyList.css') }}">
@endsection

@section('content')

<div class="apply-list__content">
    <div class="apply-list__header">
        <h2>申請一覧</h2>
    </div>
    <?php $page = $_GET['page'] ?? 'unapproved'; ?>
    <div class="apply-list__tab">
        <a href="?page=unapproved" class="{{ $page === 'unapproved' ? 'active' : '' }}">
            承認待ち</a>
        <a href="?page=done" class="{{ $page === 'done' ? 'active' : '' }}">承認済み</a>
    </div>
    @if($page === 'unapproved')
    <div class="apply-unapproved__table">
        <table>
            <thead>
                <tr>
                    <th>状態</th>
                    <th>名前</th>
                    <th>対象日時</th>
                    <th>申請理由</th>
                    <th>申請日時</th>
                    <th>詳細</th>
                </tr>
            </thead>
            <tbody>
                @foreach($yetApplications as $apply)
                <tr>
                    <td>{{ $apply->status_label }}</td>
                    <td>{{ $apply->name }}</td>
                    <td>{{ $apply->work_date->format('Y年m月j日') }}</td>
                    <td>{{ $apply->reason }}</td>
                    <td>{{ $apply->created_at }}</td>
                    <td>
                        <a href="{{ route('approval', ['attendance_correct_request_id' => $apply->id]) }}">詳細</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @elseif($page === 'done')
    <div class="apply-unapproved__table">
        <table>
            <thead>
                <tr>
                    <th>状態</th>
                    <th>名前</th>
                    <th>対象日時</th>
                    <th>申請理由</th>
                    <th>申請日時</th>
                    <th>詳細</th>
                </tr>
            </thead>
            <tbody>
                @foreach($doneApplications as $apply)
                <tr>
                    <td>{{ $apply->status_label }}</td>
                    <td>{{ $apply->name }}</td>
                    <td>{{ $apply->work_date->format('Y年m月j日') }}</td>
                    <td>{{ $apply->reason }}</td>
                    <td>{{ $apply->created_at }}</td>
                    <td>
                        <a href="{{ route('approval', ['attendance_correct_request_id' => $apply->id]) }}">詳細</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

@endsection