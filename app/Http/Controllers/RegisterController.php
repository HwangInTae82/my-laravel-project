<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class RegisterController extends Controller
{
    /**
     * 회원가입 폼을 보여줍니다.
     */
    public function create()
    {
        return view('register');
    }

    /**
     * 새로운 사용자를 등록합니다.
     */
    public function store(Request $request)
    {
        // 폼 데이터 유효성 검사
        $request->validate([
            'user_id' => [
                'required',
                'string',
                'alpha_dash',
                'min:5',
                'max:20',
                // 커스텀 유효성 검사 클로저를 사용하여 탈퇴 후 1개월 재가입 제한 로직 구현
                function ($attribute, $value, $fail) {
                    $user = User::withTrashed()->where('user_id', $value)->first();

                    if ($user) {
                        if ($user->deleted_at && $user->deleted_at->diffInDays(Carbon::now()) < 30) {
                            $fail('탈퇴 후 1개월이 지나지 않아 재가입할 수 없습니다.');
                        } elseif ($user->deleted_at === null) {
                            $fail('이미 사용 중인 아이디입니다.');
                        }
                    }
                },
            ],
            'password' => 'required|string|min:8|max:15|regex:/^(?=.*[A-Za-z])(?=.*\d)(?=.*[!@#$%^&*+=_-]).{8,15}$/|confirmed',
            'name' => 'required|string|max:255',
            'birthdate' => 'required|date|before:today',
            'email_id' => 'required|string|max:100',
            'email_domain' => 'required|string|max:100',
            'agreement_privacy' => 'accepted',
            'agreement_service' => 'accepted',
        ], [
            // 커스텀 메시지
            'user_id.required' => '아이디를 입력해주세요.',
            'user_id.string' => '아이디는 문자열이어야 합니다.',
            'user_id.alpha_dash' => '아이디는 영문, 숫자, 하이픈, 언더스코어만 가능합니다.',
            'user_id.min' => '아이디는 최소 5자 이상이어야 합니다.',
            'user_id.max' => '아이디는 최대 20자까지 가능합니다.',
            'password.required' => '비밀번호를 입력해주세요.',
            'password.min' => '비밀번호는 최소 8자 이상이어야 합니다.',
            'password.max' => '비밀번호는 최대 15자까지 가능합니다.',
            'password.regex' => '비밀번호는 영문, 숫자, 특수문자를 포함해야 합니다.',
            'password.confirmed' => '비밀번호 확인이 일치하지 않습니다.',
            'name.required' => '이름을 입력해주세요.',
            'name.max' => '이름은 최대 255자까지 가능합니다.',
            'birthdate.required' => '생년월일을 입력해주세요.',
            'birthdate.date' => '생년월일이 유효한 날짜 형식이 아닙니다.',
            'birthdate.before' => '생년월일은 오늘 이전 날짜여야 합니다.',
            'email_id.required' => '이메일 아이디를 입력해주세요.',
            'email_domain.required' => '이메일 도메인을 입력해주세요.',
            'agreement_privacy.accepted' => '개인정보 수집 및 이용 약관에 동의해야 합니다.',
            'agreement_service.accepted' => '서비스 이용 약관에 동의해야 합니다.',
        ]);

        // 새로운 사용자 생성 및 데이터베이스에 저장
        $user = User::create([
            'user_id' => $request->user_id,
            'name' => $request->name,
            'email' => $request->email_id . '@' . $request->email_domain,
            'birthdate' => $request->birthdate,
            'password' => Hash::make($request->password),
            'agreement_marketing' => $request->has('agreement_marketing'), // 체크박스 동의 여부
            'status' => 'active',
            'join_date' => Carbon::now(),
        ]);

        // 회원가입 완료 후 메인 페이지로 리다이렉트
        return redirect('/')->with('success', '회원가입이 완료되었습니다!');
    }
}