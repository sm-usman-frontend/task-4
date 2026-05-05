<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::withCount('students')->get();
        $totalCourses = Course::count();
        $courseWithMostStudents = Course::withCount('students')->orderByDesc('students_count')->first();

        return view('courses.index', compact('courses', 'totalCourses', 'courseWithMostStudents'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'duration' => 'required'
        ]);

        Course::create($request->all());

        return redirect('/courses')->with('success', 'Course created successfully.');
    }

    public function show($id)
    {
        $course = Course::with('students')->findOrFail($id);
        $totalStudents = $course->students->count();

        return view('courses.show', compact('course', 'totalStudents'));
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'duration' => 'required'
        ]);

        $course = Course::findOrFail($id);
        $course->update($request->all());

        return redirect('/courses')->with('success', 'Course updated successfully.');
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);

        if ($course->students()->count() > 0) {
            return redirect('/courses')->with('error', 'Cannot delete course. Students are enrolled in this course.');
        }

        $course->delete();

        return redirect('/courses')->with('success', 'Course deleted successfully.');
    }
}
