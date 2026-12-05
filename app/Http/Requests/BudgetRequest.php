<?php

namespace App\Http\Requests;

use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BudgetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $month = $this->input('budget_month');

        if (is_string($month) && preg_match('/^\d{4}-\d{2}$/', $month)) {
            $this->merge([
                'budget_month' => Carbon::createFromFormat('Y-m-d', $month . '-01')->toDateString(),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $budget = $this->route('budget');

        return [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where(function ($query) {
                    $query->where('user_id', $this->user()->id)
                        ->where('type', Category::TYPE_EXPENSE);
                }),
                function (string $attribute, mixed $value, \Closure $fail) use ($budget) {
                    $month = $this->input('budget_month');

                    if (! is_string($month) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $month)) {
                        return;
                    }

                    $exists = $this->user()->budgets()
                        ->where('category_id', $value)
                        ->whereDate('budget_month', $month)
                        ->when($budget, fn ($q) => $q->where('id', '!=', $budget->id))
                        ->exists();

                    if ($exists) {
                        $fail('You already have a budget for this category in that month.');
                    }
                },
            ],
            'budget_month' => ['required', 'date_format:Y-m-d'],
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2', 'max:9999999999.99'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.exists' => 'Please choose one of your expense categories.',
            'budget_month.required' => 'Please choose a month.',
            'budget_month.date_format' => 'Please choose a valid month.',
            'amount.gt' => 'The budget must be greater than zero.',
        ];
    }
}