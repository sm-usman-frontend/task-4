<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Support\Facades\DB;

class NPlusOneDemoController extends Controller
{
    public function index()
    {
        $courses = Course::all();

        DB::enableQueryLog();
        $studentsWithNPlusOne = Student::all();
        $courseNames = [];
        foreach ($studentsWithNPlusOne as $student) {
            $courseNames[$student->id] = $student->course->name ?? 'No Course';
        }
        $queriesWithoutEager = count(DB::getQueryLog());
        DB::disableQueryLog();
        DB::flushQueryLog();
        
        DB::enableQueryLog();
        $studentsWithEagerLoading = Student::with('course')->get();
        $courseNamesOptimized = [];
        foreach ($studentsWithEagerLoading as $student) {
            $courseNamesOptimized[$student->id] = $student->course->name ?? 'No Course';
        }
        $queriesWithEager = count(DB::getQueryLog());
        DB::disableQueryLog();
        
        return view('demo.nplusone', compact(
            'courses', 
            'studentsWithNPlusOne', 
            'studentsWithEagerLoading',
            'queriesWithoutEager',
            'queriesWithEager'
        ));
    }
}