<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('user_id')->after('id'); // 사용자 아이디 (고유값)
            $table->string('email')->nullable()->change(); // 이메일 필드 변경
            $table->string('name')->nullable()->change(); // 이름 필드 변경
            $table->date('birthdate')->nullable()->after('password'); // 생년월일
            $table->boolean('agreement_marketing')->default(false); // 마케팅 활용 동의 (기본값 false)
            $table->string('status')->default('active'); // 가입 상태 (기본값 active)
            $table->softDeletes(); // 탈퇴 여부 체크를 위한 deleted_at 컬럼 추가
            $table->timestamp('join_date')->nullable(); // 가입일시
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('user_id');
            $table->dropColumn('birthdate');
            $table->dropColumn('agreement_marketing');
            $table->dropColumn('status');
            $table->dropSoftDeletes();
            $table->dropColumn('join_date');
        });
    }
};