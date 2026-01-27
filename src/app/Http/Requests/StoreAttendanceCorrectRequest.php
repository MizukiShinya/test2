<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttendanceCorrectRequest extends FormRequest
{
    public function authorize(): bool{
        return true;
    }

    public function rules(): array{
        return [
            'time_in'  => ['required', 'date'],
            'time_out' => ['required', 'date', 'after:time_in'],
            'breaks'   => ['nullable', 'array'],
            'breaks.*.start_time' => ['required_with:breaks.*.end_time', 'date'],
            'breaks.*.end_time'   => ['required_with:breaks.*.start_time', 'date', 'after:breaks.*.start_time'],
            'remark'   => ['required', 'string'],
        ];
    }

    public function messages(): array{
        return [
            'time_in.required'   => '出勤時間もしくは退勤時間が不適切な値です',
            'time_out.required'  => '出勤時間もしくは退勤時間が不適切な値です',
            'time_out.after'     => '出勤時間もしくは退勤時間が不適切な値です',
            'breaks.*.start_time.date' => '休憩時間が不適切な値です',
            'breaks.*.end_time.after' => '休憩時間もしくは退勤時間が不適切な値です',
            'remark.required' => '備考を記入してください',
        ];
    }
}
