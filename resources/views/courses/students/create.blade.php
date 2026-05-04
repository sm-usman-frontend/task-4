

<form method="POST" action="/students/store">
    @csrf

    <input type="text" name="name" placeholder="Name">
    <input type="email" name="email" placeholder="Email">

    <select name="course_id">
        @foreach($courses as $course)
            <option value="{{ $course->id }}">{{ $course->name }}</option>
        @endforeach
    </select>

    <button type="submit">Add Student</button>
</form>