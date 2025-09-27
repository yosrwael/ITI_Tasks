<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Cousrses Data</title>
</head>

<body>
    <div class="d-flex justify-content-around">
        <div class="m-5">
            <a class="text-decoration-none" href="{{ route('courses.create') }}">
                <button class="btn btn-primary">Add course</button>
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
                <th scope="col">Grade</th>
                <th scope="col">Image</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($courses as $course)
            <tr>
                <td scope="row">{{ $course->id }}</td>
                <td scope="row">{{ $course->name }}</td>
                <td scope="row">{{ $course->description }}</td>
                <td scope="row">{{ $course->grade }}</td>
                <td scope="row">
                        <img src="{{ $course->getFirstMediaUrl('courses') }}" width="70" name ='image'>
                    
                </td>
                <td class="p-2 d-flex justify-content-around gap-2">
                    <a href="{{ route('courses.show',$course->id) }}" class="btn btn-secondary">View</a>

                    <a href="{{ route('courses.edit',$course->id) }}" class="btn btn-info">Update</a>

                    <form action="{{ route('courses.destroy',$course->id) }}" method="POST">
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
        {{ $courses->links() }}
    </div>
</body>


</html>
