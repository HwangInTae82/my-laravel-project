<!DOCTYPE html>
<html lang="ko">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>회원 탈퇴</title>
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
        }

        .withdrawal-container {
            background: #fff;
            padding: 30px 50px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .withdrawal-container h2 {
            color: #dc3545;
        }

        .withdrawal-container p {
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group input {
            margin-right: 5px;
        }

        .form-group label {
            font-weight: bold;
        }

        .button-group {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .button-group button,
        .button-group a {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: #fff;
            margin: 0 5px;
            text-decoration: none;
            /* 추가: a태그 밑줄 제거 */
            box-sizing: border-box;
            /* 추가: padding이 너비에 포함 */
            line-height: normal;
            /* 추가: 버튼과 동일한 라인 높이 */
            display: inline-block;
            /* 추가: padding 적용 가능하도록 변경 */
            font-family: inherit;
            /* 추가: 폰트 상속 */
        }

        .button-group .confirm-button {
            background-color: #dc3545;
        }

        .button-group .cancel-button {
            background-color: #6c757d;
        }

        .error-message {
            color: red;
            font-size: 0.8em;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="withdrawal-container">
        <h2>회원 탈퇴</h2>
        <p>정말로 회원 탈퇴를 하시겠습니까? 탈퇴 후에는 계정을 복구할 수 없습니다.</p>

        @if ($errors->any())
        <div class="error-message">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('withdrawal.destroy') }}">
            @csrf
            <div class="form-group">
                <input type="checkbox" name="confirm_withdrawal" id="confirm_withdrawal" value="1" required>
                <label for="confirm_withdrawal">회원 탈퇴에 동의합니다.</label>
            </div>
            <div class="button-group">
                <button type="submit" class="confirm-button">탈퇴하기</button>
                <a href="{{ route('users.index') }}" class="cancel-button">취소</a>
            </div>
        </form>
    </div>
</body>

</html>