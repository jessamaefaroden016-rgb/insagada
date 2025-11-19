<h1>Edit Tourist Spot</h1>

<form action="{{ route('tourist_spots.update', $tourist_spot->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Name:</label>
    <input type="text" name="name" value="{{ $tourist_spot->name }}" required><br><br>

    <label>Description:</label><br>
    <textarea name="description">{{ $tourist_spot->description }}</textarea><br><br>

    <button type="submit">Update</button>
</form>