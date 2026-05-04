


<form method="GET">
    <select name="course_id">
        <option value="">All</option>
        @foreach($courses as $course)
            <option value="{{ $course->id }}">{{ $course->name }}</option>
        @endforeach
    </select>
    <button type="submit">Filter</button>
</form>

<table border="1">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Duration</th>
</tr>

@foreach($students as $student)
<tr>
    <td>{{ $student->name }}</td>
    <td>{{ $student->email }}</td>
    <td>{{ $student->course->name }}</td>
    <td>{{ $student->course->duration }}</td>
</tr>
@endforeach
</table>