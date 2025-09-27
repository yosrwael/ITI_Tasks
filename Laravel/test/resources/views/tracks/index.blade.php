<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Tracks Data</title>
</head>

<body>
    <div class="d-flex justify-content-around">
        <div class="m-5">
            <a class="text-decoration-none" href="{{ route('tracks.create') }}">
                <button class="btn btn-primary">Add Track</button>
            </a>
            <a class="text-decoration-none" href="{{ route('students.index') }}">
                <button class="btn btn-secondary">Cancel</button>
            </a>
        </div>
    </div>

    <table class="table w-75 m-auto p-1 text-center">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Description</th>
                <th scope="col">Image</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($tracks as $track)
            <tr>
                <td scope="row">{{ $track->id }}</td>
                <td scope="row">{{ $track->name }}</td>
                <td scope="row">{{ $track->description }}</td>
                <td scope="row">
                        <img src="{{ $track->getFirstMediaUrl('images') }}" width="70" name ='image'>
                    
                </td>
                <td class="p-2 d-flex justify-content-around gap-2">
                    <a href="{{ route('tracks.show',$track->id) }}" class="btn btn-secondary">View</a>

                    <a href="{{ route('tracks.edit',$track->id) }}" class="btn btn-info">Update</a>

                    <form action="{{ route('tracks.destroy',$track->id) }}" method="POST">
                        @method('DELETE')
                        @csrf
                        <button class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4 d-flex justify-content-center">
        {{ $tracks->links() }}
    </div>
</body>

</html>
