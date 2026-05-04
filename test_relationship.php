<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Course;
use App\Models\Student;

// Clear existing data
Course::truncate();
Student::truncate();

// Create course
$course = Course::create([
    'name' => 'Computer Science',
    'duration' => '4 Years'
]);
echo "Created Course: {$course->name} (ID: {$course->id})\n";

// Create student
$student = Student::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'course_id' => $course->id
]);
echo "Created Student: {$student->name} (ID: {$student->id}) in Course ID: {$student->course_id}\n";

// Test relationship
$studentWithCourse = Student::with('course')->find($student->id);
echo "Student: {$studentWithCourse->name}\n";
echo "Course: {$studentWithCourse->course->name}\n";
echo "Duration: {$studentWithCourse->course->duration}\n";

// Get all students with courses
$allStudents = Student::with('course')->get();
echo "\nAll Students:\n";
foreach ($allStudents as $s) {
    echo "- {$s->name} ({$s->email}) -> {$s->course->name} ({$s->course->duration})\n";
}

// Test course with students
$courseWithStudents = Course::with('students')->find($course->id);
echo "\nCourse '{$courseWithStudents->name}' has {$courseWithStudents->students->count()} students:\n";
foreach ($courseWithStudents->students as $s) {
    echo "- {$s->name} ({$s->email})\n";
}

// Test withCount
$coursesWithCount = Course::withCount('students')->get();
echo "\nCourses with student count:\n";
foreach ($coursesWithCount as $c) {
    echo "- {$c->name}: {$c->students_count} students\n";
}