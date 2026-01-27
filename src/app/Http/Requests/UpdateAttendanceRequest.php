<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin') !== null;
    }

    public function rules(): array
    {
        return [
            'work_start_at' => ['required', 'date'],
            'work_end_at'   => ['required', 'date', 'after:work_start_at'],
            
            'break_start_at' => ['nullable', 'date', 'before:work_end_at'],
            'break_end_at'   => ['nullable', 'date', 'after:break_start_at', 'before:work_end_at'],

            'status' => ['required', 'in:working,finished'],

            'note'   => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'work_start_at.required' => '出勤時間を入力してください',
            'work_start_at.date'     => '出勤時間の形式が不正です',
            'work_end_at.required'   => '退勤時間を入力してください',
            'work_end_at.date'       => '退勤時間の形式が不正です',
            'work_end_at.after'      => '出勤時間より後の時間を入力してください',

            'break_start_at.date'    => '休憩開始時間の形式が不正です',
            'break_start_at.before'  => '休憩開始時間は退勤時間より前にしてください',

            'break_end_at.date'      => '休憩終了時間の形式が不正です',
            'break_end_at.after'     => '休憩終了時間は休憩開始時間より後にしてください',
            'break_end_at.before'    => '休憩終了時間は退勤時間より前にしてください',

            'status.required'        => 'ステータスを選択してください',
            'status.in'              => 'ステータスが不正です',

            'note.required'          => '備考を入力してください',
            'note.string'            => '備考は文字列で入力してください',
        ];
    }
}
