<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>회원가입</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #f4f4f4; }
        .register-container { background: #fff; padding: 20px 40px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); width: 400px; }
        .register-container h2 { text-align: center; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #555; }
        .form-group input, .form-group select { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .form-group button { width: 100%; padding: 10px; background-color: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .form-group button:hover { background-color: #0056b3; }
        .error-message { color: red; font-size: 0.8em; }
        .checkbox-group { display: flex; align-items: center; margin-bottom: 10px; }
        .checkbox-group input { width: auto; margin-right: 10px; }
        .email-input { display: flex; align-items: center; }
        .email-input input { flex: 1; }
        .email-input span { margin: 0 5px; }
        #email_domain{
            width: 150px;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>회원가입</h2>

        @if ($errors->any())
            <div style="color: red; margin-bottom: 10px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            
            {{-- 1. 아이디 --}}
            <div class="form-group">
                <label for="user_id">아이디 (영문, 숫자, 하이픈, 언더스코어)</label>
                <input type="text" id="user_id" name="user_id" value="{{ old('user_id') }}" required>
            </div>
            
            {{-- 2. 패스워드, 패스워드 확인 --}}
            <div class="form-group">
                <label for="password">비밀번호 (영문, 숫자, 특수문자 조합 8~15자리)</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <div class="form-group">
                <label for="password_confirmation">비밀번호 확인</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            {{-- 3. 이름 --}}
            <div class="form-group">
                <label for="name">이름</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            </div>

            {{-- 4. 생년월일 --}}
            <div class="form-group">
                <label for="birthdate">생년월일</label>
                <input type="date" id="birthdate" name="birthdate" value="{{ old('birthdate') }}" required>
            </div>

            {{-- 5. 이메일 --}}
            <div class="form-group">
                <label for="email_id">이메일</label>
                <div class="email-input">
                    <input type="text" id="email_id" name="email_id" value="{{ old('email_id') }}" required>
                    <span>@</span>
                    <select id="email_domain" name="email_domain">
                        <option value="naver.com" @if(old('email_domain') == 'naver.com') selected @endif>naver.com</option>
                        <option value="gmail.com" @if(old('email_domain') == 'gmail.com') selected @endif>gmail.com</option>
                        <option value="daum.net" @if(old('email_domain') == 'daum.net') selected @endif>daum.net</option>
                        <option value="hanmail.net" @if(old('email_domain') == 'hanmail.net') selected @endif>hanmail.net</option>
                        <option value="yahoo.com" @if(old('email_domain') == 'yahoo.com') selected @endif>yahoo.com</option>
                    </select>
                </div>
            </div>
            
            {{-- 6. 약관동의 --}}
            <div class="form-group">
                <p><b>약관 동의</b></p>
                <div class="checkbox-group">
                    <input type="checkbox" id="agreement_privacy" name="agreement_privacy" value="1" required>
                    <label for="agreement_privacy">개인(신용)정보의 수집, 이용에 관한 사항 (필수)</label>
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" id="agreement_service" name="agreement_service" value="1" required>
                    <label for="agreement_service">서비스 이용에 관한 사항 (필수)</label>
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" id="agreement_marketing" name="agreement_marketing" value="1">
                    <label for="agreement_marketing">마케팅 활용 동의 (선택)</label>
                </div>
            </div>

            <div class="form-group">
                <button type="submit">가입하기</button>
            </div>
        </form>
    </div>
</body>
</html>