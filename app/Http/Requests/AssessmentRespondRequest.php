<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssessmentRespondRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'attempt_id' => ['required', 'string', 'uuid'],
            'slide_id' => ['required', 'integer', 'exists:assessment_slides,id'],
            // Binary cards (me_not_me, like_dislike, yes_no, swipe) use answer_value
            // Choice cards (multiple_choice, image_pick, frequency, likert_5) use option_id
            'answer_value' => ['nullable', 'string'],
            'option_id' => ['nullable', 'integer', 'exists:assessment_slide_options,id'],
            'reaction_time_ms' => ['nullable', 'integer', 'min:0'],
            'slide_order_position' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
