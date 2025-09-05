<?php

use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WithdrawalController;
use App\Http\Controllers\UserEditController;

// 메인 페이지를 회원 리스트 페이지로 변경
Route::get('/', [UserController::class, 'index'])->name('users.index');

// 회원가입 페이지를 보여주는 라우트
Route::get('/register', [RegisterController::class, 'create'])->name('register.create');

// 회원가입 폼 데이터를 처리하는 라우트
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');


// 로그인 페이지를 보여주는 라우트
Route::get('/login', [LoginController::class, 'create'])->name('login.create');

// 로그인 폼 데이터를 처리하는 라우트
Route::post('/login', [LoginController::class, 'store'])->name('login.store');

// 로그아웃을 처리하는 라우트
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// 회원 리스트 페이지 라우트
Route::get('/users', [UserController::class, 'index'])->name('users.index');

// 비동기 검색을 위한 API 라우트
Route::get('/api/users', [UserController::class, 'search'])->name('users.search');

// 회원 탈퇴 관련 라우트
Route::get('/withdrawal', [WithdrawalController::class, 'create'])->name('withdrawal.create');
Route::post('/withdrawal', [WithdrawalController::class, 'destroy'])->name('withdrawal.destroy');

// 회원정보 수정 관련 라우트
Route::get('/users/{user:user_id}/edit', [UserEditController::class, 'edit'])->name('users.edit');
Route::post('/users/{user:user_id}', [UserEditController::class, 'update'])->name('users.update');
