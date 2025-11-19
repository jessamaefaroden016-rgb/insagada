<h1>Tourist Spots</h1>

<a href="{{ route('tourist_spots.create') }}">Add New Spot</a>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10">
    <tr>
        <th>Name</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>

    @foreach($spots as $spot)
    <tr>
        <td>{{ $spot->name }}</td>
        <td>{{ $spot->description }}</td>
        <td>
            <a href="{{ route('tourist_spots.edit', $spot->id) }}">Edit</a>

            <form action="{{ route('tourist_spots.destroy', $spot->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>