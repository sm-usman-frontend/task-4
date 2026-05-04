<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::all();

        $students = Student::with('course')
            ->when($request->course_id, function ($query) use ($request) {
                $query->where('course_id', $request->course_id);
            })
            ->get();

        return view('students.index', compact('students', 'courses'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('students.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email',
            'course_id' => 'required'
        ]);

        Student::create($request->all());

        return redirect('/students');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $courses = Course::all();
        return view('students.edit', compact('student', 'courses'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email,'.$id,
            'course_id' => 'required'
        ]);

        $student = Student::findOrFail($id);
        $student->update($request->all());

        return redirect('/students');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect('/students');
    }

    public function enroll(Request $request, $id)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id'
        ]);

        $student = Student::findOrFail($id);
        $student->course_id = $request->course_id;
        $student->save();

        return redirect('/students');
    }
}
