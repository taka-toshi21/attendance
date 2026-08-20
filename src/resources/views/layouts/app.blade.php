<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>coachtechフリマ</title>
    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/common.css') }}" />
    @yield('css')
</head>
<body>
    <header class="header">
        <div class="header__inner">
            <a class="header__logo" href="">
                <img src="{{ asset('img/COACHTECHヘッダーロゴ.png') }}" alt="coachtech" width="65%" height="70%" class="header__logo-item">
            </a>
            @yield('guest')
            @auth
            <nav>
                <ul class="header-nav">
                    <li class="header-nav__item">
                        <a class="header-nav__item-link" href="/attendance">勤怠</a>
                    </li>
                    <li class="header-nav__item">
                        <a class="header-nav__item-link" href="{{ route('attendList') }}">勤怠一覧</a>
                    </li>
                    <li class="header-nav__item">
                        <a class="header-nav__item-link" href="{{ route('applyList') }}">申請</a>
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