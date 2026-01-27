<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('attendance_correct_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('attendance_id')
                ->constrained('attendances')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            /*
            ------------------------------------------------
            | 変更前（スナップショット）
            ------------------------------------------------
            */
            $table->timestamp('before_work_start_at')->nullable();
            $table->timestamp('before_work_end_at')->nullable();

            /*
            ------------------------------------------------
            | 変更後（申請内容）
            ------------------------------------------------
            */
            $table->timestamp('after_work_start_at')->nullable();
            $table->timestamp('after_work_end_at')->nullable();

            /*
            ------------------------------------------------
            | 申請情報
            ------------------------------------------------
            */
            $table->text('reason');
            $table->string('status')->default('pending');
            $table->timestamp('applied_at');

            /*
            ------------------------------------------------
            | 承認情報（管理者）
            ------------------------------------------------
            */
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('admins')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->unique('attendance_id');
        });
    }

    public function down(): void{
        Schema::dropIfExists('attendance_correct_requests');
    }
};
