<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class WithdrawalController extends Controller
{
    /**
     * 회원 탈퇴 확인 페이지를 보여줍니다.
     */
    public function create()
    {
        // 로그인 상태가 아니면 홈으로 리다이렉트
        if (!session()->has('user_id')) {
            return redirect()->route('users.index');
        }
        return view('withdrawal');
    }

    /**
     * 회원 탈퇴를 처리하고 사용자 정보를 업데이트합니다.
     */
    public function destroy(Request $request)
    {
        // '회원 탈퇴에 동의합니다' 체크박스 유효성 검사
        $request->validate([
            'confirm_withdrawal' => ['required'],
        ], [
            'confirm_withdrawal.required' => '회원 탈퇴에 동의해야 합니다.',
        ]);

        // 세션에서 사용자 아이디를 가져와 사용자 정보 업데이트
        $userId = session('user_id');
        $user = User::where('user_id', $userId)->first();

        if ($user) {
            $user->status = '탈퇴';
            $user->deleted_at = Carbon::now();
            $user->save();
        }

        // 세션 데이터 전체 삭제 (로그아웃)
        $request->session()->flush();
        $request->session()->regenerate();

        return redirect('/')->with('success', '회원 탈퇴가 완료되었습니다.');
    }
}