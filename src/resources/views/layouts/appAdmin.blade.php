<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>coachtechフリマ</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/common.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ja.js"></script>
    @yield('css')
</head>
<body>
    <header class="header">
        <div class="header__inner">
            <a class="header__logo" href="/">
                <img src="{{ asset('img/COACHTECHヘッダーロゴ.png') }}" alt="coachtech" width="65%" height="70%" class="header__logo-item">
            </a>
            @yield('guest')
            @auth
            <nav>
                <ul class="header-nav">
                    <li class="header-nav__item">
                        <a class="header-nav__item-link" href="{{ route('attendListAdmin') }}">勤怠一覧</a>
                    </li>
                    <li class="header-nav__item">
                        <a class="header-nav__item-link" href="{{ route('staff') }}">スタッフ一覧</a>
                    </li>
                    <li class="header-nav__item">
                        <a class="header-nav__item-link" href="{{ route('applyListAdmin') }}">申請一覧</a>
                    </li>
                    <li class="header-nav__item">
                        <form action="/logout" method="post">
                            @csrf
                            <button class="header-nav__item-link">ログアウト</button>
                        </form>
                    </li>
                </ul>
            </nav>
            @endauth
        </div>
    </header>
    <main>
        @yield('content')
    </main>
</body>
</html>