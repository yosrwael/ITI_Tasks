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
    <div class="d-flex justify-content-around">
        <div class="m-5">
            <a class="text-decoration-none" href="{{ route('students.create' ) }}">
                <button class="btn btn-primary">Add New Student</button>

            </a>
            <a class="text-decoration-none" href="{{ route('tracks.create') }}">
                <button class="btn btn-secondary">Add New Track</button>
            </a>
            <a class="text-decoration-none" href="{{ route('courses.create') }}">
                <button class="btn btn-success">Add New Course</button>
            </a>

        </div>
    </div>
    <table class="table w-75 m-auto p-1 text-center">
        <thead>

            <th>Id</th>
            <th>Name</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Actions</th>

        </thead>
        </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->gender }}</td>
                <td class="p-2 d-flex justify-content-around">
                    <a class="text-decoration-none" href="{{ route('students.show',$student->id ) }}">
                        <button class="btn btn-secondary">View</button>
                    </a>
                    <a class="text-decoration-none" href="{{ route('students.edit',$student->id ) }}">
                        <button class="btn btn-info">Update</button>
                    </a>
                    <form action="{{ route('students.destroy',$student->id ) }}" method="post">
                        @method('delete')
                        @csrf
                        <button class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>
    <div class="mt-4 d-flex justify-content-center">
        {{ $students->links() }}

    </div>
</body>

</html>