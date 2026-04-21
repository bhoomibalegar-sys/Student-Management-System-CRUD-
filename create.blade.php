<h2>Add Student</h2>
<form method="POST" action="/store">
    @csrf
    Name: <input type="text" name="name"><br>
    Email: <input type="text" name="email"><br>
    <button type="submit">Save</button>
</form>