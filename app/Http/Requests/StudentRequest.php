<?php

namespace App\Http\Requests;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {

        // Get the ID from the hidden input for updates
        $studentId = $this->input('id');

        return [
            'roll_no' => [
                'required',
                'numeric',
                Rule::unique('students', 'roll_no')->ignore($studentId),
            ],
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'middle_name' => 'required|string',
            'gender' => 'required|string',
            'date_of_birth' => 'required|date',
            'contact' => 'required|string',
            'permanent_address' => 'required|string',
            'present_address' => 'required|string',
        ];
    }

    public function save()
    {
        return DB::transaction(function () {
            return Student::updateOrCreate(
                ['id' => $this->input('id')],
                $this->validated()
            );
        });
    }

    public function messages()
    {
        return [
            'roll_no.unique' => 'This roll number is already assigned to another student.',
            'roll_no.numeric' => 'Roll number must be numeric.',
            'roll_no.required' => 'Roll number is required.',
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'middle_name.required' => 'Middle name is required.',
            'gender.required' => 'Gender is required.',
            'date_of_birth.required' => 'Date of birth is required.',
            'contact.required' => 'Contact is required.',
            'permanent_address.required' => 'Permanent address is required.',
            'present_address.required' => 'Present address is required.',
        ];
    }
}
