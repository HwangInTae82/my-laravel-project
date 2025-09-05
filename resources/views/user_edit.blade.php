<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>회원정보 변경</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f4f4f4; }
        .form-container { background: #fff; padding: 30px 40px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); width: 400px; }
        h2 { text-align: center; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #555; }
        .form-group input { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .button-group { display: flex; justify-content: space-between; margin-top: 20px; }
        .button-group button, .button-group a {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: #fff;
            text-decoration: none;
            text-align: center;
            flex-grow: 1;
            margin: 0 5px;
        }
        .button-group .save-button { background-color: #007bff; }
        .button-group .cancel-button { background-color: #6c757d; }
        .error-message { color: red; font-size: 0.8em; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>회원정보 변경</h2>

        @if ($errors->any())
            <div>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf

            <div class="form-group">
                <label for="user_id">아이디</label>
                <input type="text" id="user_id" name="user_id" value="{{ $user->user_id }}" disabled>
                <small>아이디는 변경할 수 없습니다.</small>
            </div>

            <div class="form-group">
                <label for="password">변경 비밀번호</label>
                <input type="password" id="password" name="password">
            </div>

            <div class="form-group">
                <label for="password_confirmation">변경 비밀번호 확인</label>
                <input type="password" id="password_confirmation" name="password_confirmation">
            </div>

            <div class="form-group">
                <label for="email">이메일</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="form-group">
                <label for="birthdate">생년월일</label>
                <input type="date" id="birthdate" name="birthdate" value="{{ old('birthdate', $user->birthdate) }}" required>
            </div>

            <div class="button-group">
                <button type="submit" class="save-button">저장</button>
                <a href="{{ route('users.index') }}" class="cancel-button">취소</a>
            </div>
        </form>
    </div>
</body>
</html>