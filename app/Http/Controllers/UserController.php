<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UserController extends Controller
{
    public function index()
    {
        return view('user_list');
    }

    public function search(Request $request)
    {
        // 전역 스코프를 무시하여 모든 사용자를 쿼리합니다.
        $query = User::withoutGlobalScopes();

        $search = $request->get('search');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        // 검색어가 있을 경우 괄호로 조건을 그룹화하여 다른 조건과 겹치지 않게 합니다.
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('user_id', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // 날짜 필터링
        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }
        
        // 검색 및 필터링된 결과를 10개씩 페이지네이션하여 반환
        return response()->json($query->paginate(10));
    }
}