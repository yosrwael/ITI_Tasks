<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>students Data</title>
</head>

<body>
    <h2 class="text-center m-5  "> Student Data</h2>
    {{-- @dump($student) --}}
    <table class="table w-75 m-auto p-1 text-center ">
        <thead>

            <th>id</th>
            <th>Name</th>
            <th>email</th>
            <th>gender</th>
            <th>Track</th>
            <th>Actions</th>

        </thead>

        </tr>
        </thead>
        <tbody>

            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email}}</td>
                <td>{{ $student->gender }}</td>
                <td class="text-center">
                    <a class="text-decoration-none" href="{{ route('tracks.show',$student->track_id) }}"> {{ $student->track->name}}</a>
                </td>
                <td class="p-2">
                    <a class="text-decoration-none" href="{{ route('students.index') }}">
                        <button class="btn btn-info">Back</button>

                    </a>
                    <button class="btn btn-danger">Delete</button>
                </td>
            </tr>


        </tbody>


    </table>

    <h2 class="text-center m-5  "> Courses </h2>

    <table class="table w-50 m-auto  text-center ">
        <thead>
            <th>ID</th>
            <th>Name</th>
            <th>Grade</th>
        </thead>
        <tbody>
            @foreach ($student->courses as $course )
            <tr>
                <td>{{$course->id}}</td>
                <td>{{$course->name}}</td>
                <td>{{$course->grade}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

</body>

</html>