<?php

namespace App\Http\Requests;

use App\Models\Content;
use App\Models\Language;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ContentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Determine if the selected language is Arabic.
     */
    public function isArabicLanguage(): bool
    {
        $languageName = Language::whereKey($this->input('language_id'))->value('name');

        return strtolower((string) $languageName) === 'arabic';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isArabic = $this->isArabicLanguage();
        $currentId = $this->route('id');

        return [
            'name' => ['required', 'string', 'max:255'],
            'name_ar' => [$isArabic ? 'nullable' : 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'description_ar' => ['nullable', 'string'],
            'language_id' => ['required', 'exists:languages,id'],
            'translated_id' => $isArabic
                ? ['nullable']
                : [
                    'required',
                    'integer',
                    function (string $attribute, mixed $value, Closure $fail) use ($currentId): void {
                        $exists = Content::query()
                            ->whereKey($value)
                            ->whereNull('translated_id')
                            ->whereHas('language', function ($query): void {
                                $query->whereRaw('LOWER(name) = ?', ['arabic']);
                            })
                            ->when($currentId !== null, function ($query) use ($currentId): void {
                                $query->where('id', '!=', $currentId);
                            })
                            ->exists();

                        if (! $exists) {
                            $fail('The selected Arabic book is invalid.');
                        }
                    },
                ],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'translated_id.required' => 'Please select an Arabic book to link this translation to.',
        ];
    }
}
