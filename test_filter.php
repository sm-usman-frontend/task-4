<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Course;
use App\Models\Student;

// Clear existing data for clean test
Student::truncate();
Course::truncate();

// Create two courses
$course1 = Course::create(['name' => 'Computer Science', 'duration' => '4 Years']);
$course2 = Course::create(['name' => 'Mathematics', 'duration' => '3 Years']);

// Create students
$student1 = Student::create(['name' => 'Alice Smith', 'email' => 'alice@example.com', 'course_id' => $course1->id]);
$student2 = Student::create(['name' => 'Bob Johnson', 'email' => 'bob@example.com', 'course_id' => $course2->id]);
$student3 = Student::create(['name' => 'Carol Davis', 'email' => 'carol@example.com', 'course_id' => $course1->id]);

echo "Created:\n";
echo "  Course 1: {$course1->name} (ID: {$course1->id})\n";
echo "  Course 2: {$course2->name} (ID: {$course2->id})\n";
echo "  Student 1: {$student1->name} in Course 1\n";
echo "  Student 2: {$student2->name} in Course 2\n";
echo "  Student 3: {$student3->name} in Course 1\n\n";

// Test 1: Get all students (no filter)
$allStudents = Student::with('course')->get();
echo "All Students (no filter):\n";
foreach ($allStudents as $s) {
    echo "  - {$s->name} | {$s->email} | {$s->course->name} | {$s->course->duration}\n";
}
echo "\n";

// Test 2: Filter by course_id = 1 (Computer Science)
$filteredStudents = Student::with('course')
    ->where('course_id', $course1->id)
    ->get();
echo "Filtered by Course ID {$course1->id} ({$course1->name}):\n";
foreach ($filteredStudents as $s) {
    echo "  - {$s->name} | {$s->email} | {$s->course->name} | {$s->course->duration}\n";
}
echo "\n";

// Test 3: Filter by course_id = 2 (Mathematics)
$filteredStudents2 = Student::with('course')
    ->where('course_id', $course2->id)
    ->get();
echo "Filtered by Course ID {$course2->id} ({$course2->name}):\n";
foreach ($filteredStudents2 as $s) {
    echo "  - {$s->name} | {$s->email} | {$s->course->name} | {$s->course->duration}\n";
}
echo "\n";

// Test 4: Verify counts
echo "Counts:\n";
echo "  Total students: " . Student::count() . "\n";
echo "  Students in Course 1: " . Student::where('course_id', $course1->id)->count() . "\n";
echo "  Students in Course 2: " . Student::where('course_id', $course2->id)->count() . "\n";
?>