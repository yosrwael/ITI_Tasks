<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
        crossorigin="anonymous">
    <title>Course Details</title>
</head>

<body>
    <div class="container mt-5">
        <h2 class=" text-center mb-4">Course Details</h2>

        <table class="table w-75 mx-auto text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Grade</th>
                    <th>Image</th>
                    <th>TrackName</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->description }}</td>
                    <td>{{ $course->grade }}</td>
                    <td>
                        <img src="{{ $course->getFirstMediaUrl('courses') }}" width="70" class="rounded">
                    </td>
                    <td>
                        @foreach($course->tracks as $track)
                        <a class="text-decoration-none" href="{{ route('tracks.show', $track->id) }}">
                            {{ $track->name }}
                        </a>
                        <br>
                        @endforeach
                    </td>
                    <td >
                        <a href="{{ route('courses.index') }}" class="btn btn-info">Back</a>
                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>

</html>