<h1>Add Tourist Spot</h1>

<form action="{{ route('tourist_spots.store') }}" method="POST">
    @csrf

    <label>Name:</label>
    <input type="text" name="name" required><br><br>

    <label>Description:</label><br>
    <textarea name="description"></textarea><br><br>

    <button type="submit">Save</button>
</form>