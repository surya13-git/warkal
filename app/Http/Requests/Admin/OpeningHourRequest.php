<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class OpeningHourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'days' => ['required', 'array', 'size:7'],
            'days.*.open_time' => ['nullable', 'date_format:H:i'],
            'days.*.close_time' => ['nullable', 'date_format:H:i'],
            'days.*.is_closed' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'days.required' => 'Data jam buka tidak lengkap.',
            'days.*.open_time.date_format' => 'Format jam buka harus HH:MM.',
            'days.*.close_time.date_format' => 'Format jam tutup harus HH:MM.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $days = $this->input('days');

            if (! is_array($days)) {
                return;
            }

            foreach ($days as $index => $day) {
                $isClosed = filter_var($day['is_closed'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $open = $day['open_time'] ?? null;
                $close = $day['close_time'] ?? null;

                if ($isClosed) {
                    continue;
                }

                if (blank($open) || blank($close)) {
                    $validator->errors()->add(
                        "days.{$index}.open_time",
                        'Jam buka dan jam tutup wajib diisi untuk hari yang tidak libur.',
                    );

                    continue;
                }

                if ($open === $close) {
                    $validator->errors()->add(
                        "days.{$index}.close_time",
                        'Jam tutup tidak boleh sama dengan jam buka. Gunakan 00:00 untuk tutup tengah malam.',
                    );
                }
            }
        });
    }
}
