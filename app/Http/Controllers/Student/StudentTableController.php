<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentRequest;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentTableController extends Controller
{
    public function index(): View
    {
        $students = Student::all();
        return view('student.student-table-page', compact('students'));
    }


    public function createIndex(): View
    {
        return view('student.create-student-page');
    }

    public function updateIndex($id): View
    {
        $student = Student::find($id);
        return view('student.edit-student-page', compact('student'));
    }


    public function store(StudentRequest $request)
    {
        $request->save();
        return back()->with('success', 'Student record created successfully!');
    }

    public function update(StudentRequest $request)
    {
        $request->save();
        return back()->with('success', 'Student record updated successfully!');
    }

    public function delete($id)
    {
        $student = Student::find($id);
        $student->delete();
        return back()->with('success', 'Student record deleted successfully!');
    }
}
