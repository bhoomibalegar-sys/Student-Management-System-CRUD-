<h2>Students</h2>
<a href="/create">Add Student</a>

@foreach($students as $s)
    <p>{{ $s->name }} - {{ $s->email }}
    <a href="/edit/{{ $s->id }}">Edit</a>
    <a href="/delete/{{ $s->id }}">Delete</a></p>
@endforeach