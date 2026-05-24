<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Production Management System</title>
    <link rel="stylesheet" href="{{ asset('css/reset.css') }}">
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    @yield('css')
</head>

<body>

<header class="header">
    <div class="breadcrumb">
        <a href="/">メニュー</a>

        @if(!empty($breadcrumbs))
            ＞
        @endif

        @foreach ($breadcrumbs ?? [] as $breadcrumb)

            @if(isset($breadcrumb['route']))
                <a href="{{ route($breadcrumb['route']) }}">
                    {{ $breadcrumb['name'] }}
                </a>
            @else
                {{ $breadcrumb['name'] }}
            @endif

            @if (!$loop->last)
                ＞
            @endif

        @endforeach
    </div>

    <div class="user-info">
        <div>{{ now()->format('Y/m/d H:i') }}</div>
        <div>{{ auth()->user()->name ?? 'ゲスト' }}</div>
    </div>
</header>

<main class="main">
    @yield('content')
</main>

</body>
</html>