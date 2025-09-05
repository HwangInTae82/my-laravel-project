<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>메인 페이지</title>
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f8ff;
            color: #333;
        }

        .container {
            text-align: center;
            background: #fff;
            padding: 30px 50px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #007bff;
            margin-bottom: 20px;
        }

        p {
            font-size: 1.1em;
            line-height: 1.6;
        }

        .flex-center{
            display: flex;
            justify-content: center;

        }

        .navigation {
            margin-top: 30px;
        }

        .navigation a {
            text-decoration: none;
            color: #007bff;
            border: 1px solid #007bff;
            padding: 10px 20px;
            border-radius: 5px;
            margin: 0 10px;
            transition: all 0.3s ease;
        }

        .navigation a:hover {
            background-color: #007bff;
            color: #fff;
        }

        .flash-message {
            margin-top: 20px;
            padding: 10px;
            border-radius: 5px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>환영합니다!</h1>
        <p>이곳은 여러분의 Laravel 애플리케이션 메인 페이지입니다.</p>
        <p>기능 개발을 시작해 보세요.</p>

        @if (session('success'))
        <div class="flash-message">
            {{ session('success') }}
        </div>
        @endif

       <div class="navigation">
            @guest
                {{-- 로그인하지 않았을 때 --}}
                <a href="{{ route('login.create') }}">로그인</a>
                <a href="{{ route('register.create') }}">회원가입</a>
            @else
                {{-- 로그인했을 때 --}}
                <p><b>{{ Auth::user()->name }}</b>님 환영합니다!</p>
                <a href="{{ route('users.index') }}">회원 리스트</a> <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                   <button type="submit" style="background: #e3f1ffff; border-radius: 5px; border:none; padding: 8px 6px; color: #007bff; font:inherit; cursor: pointer;">로그아웃</button>
                </form>
            @endguest
        </div>
    </div>
</body>

</html>