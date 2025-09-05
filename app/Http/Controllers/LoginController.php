<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * 로그인 폼 페이지를 보여줍니다.
     * 세션에 로그인 정보가 있으면 회원 리스트 페이지로 리다이렉트합니다.
     */
    public function create()
    {
        // 세션에 'user_id' 키가 존재하면 (로그인 상태)
        if (session()->has('user_id')) {
            return redirect()->route('users.index');
        }

        return view('login');
    }

    /**
     * 로그인 폼의 데이터를 처리합니다.
     */
    public function store(Request $request)
    {
        // 폼 데이터 유효성 검사
        $credentials = $request->validate([
            'user_id' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // 데이터베이스에서 사용자 찾기
        $user = User::where('user_id', $credentials['user_id'])->first();

        // 사용자가 존재하고, 비밀번호가 일치하는지 확인
        if ($user && Hash::check($credentials['password'], $user->password)) {
            // 로그인 성공: 세션에 사용자 정보 저장
            $request->session()->put('user_id', $user->user_id);
            $request->session()->put('birthdate', $user->birthdate);
            $request->session()->put('join_date', $user->join_date);

            return redirect()->route('users.index')->with('success', '로그인이 완료되었습니다!');
        }

        // 인증 실패 시 오류 메시지 반환
        return back()->withErrors([
            'user_id' => '입력하신 아이디 또는 비밀번호가 올바르지 않습니다.',
        ])->onlyInput('user_id');
    }

    /**
     * 사용자를 로그아웃시킵니다.
     */
    public function destroy(Request $request)
    {
        // 세션 데이터 전체 삭제
        $request->session()->flush();
        $request->session()->regenerate();

        return redirect('/')->with('success', '로그아웃이 완료되었습니다.');
    }
}