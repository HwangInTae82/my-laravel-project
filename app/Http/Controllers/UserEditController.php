<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserEditController extends Controller
{
    /**
     * 회원정보 수정 폼을 보여줍니다.
     */
    public function edit(User $user)
    {
        return view('user_edit', ['user' => $user]);
    }

    /**
     * 회원정보를 업데이트합니다.
     */
    public function update(Request $request, User $user)
    {
        // 유효성 검사 규칙
        $rules = [
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'birthdate' => ['required', 'date'],
        ];

        // 비밀번호가 있을 경우에만 비밀번호 검증 규칙을 적용
        if ($request->filled('password')) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // 회원정보 업데이트
        $user->email = $request->input('email');
        $user->birthdate = $request->input('birthdate');

        // 비밀번호가 입력되었을 경우에만 업데이트
        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        $user->save();

        return redirect()->route('users.index')->with('success', '회원정보가 성공적으로 변경되었습니다!');
    }
}