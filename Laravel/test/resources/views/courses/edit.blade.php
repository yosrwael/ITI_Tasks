<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
          crossorigin="anonymous">
    <title>Edit Course</title>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">
        Update Course
    </h2>


    <form method="POST" action="{{ route('courses.update', $course->id) }}" enctype="multipart/form-data"
          class="rounded w-75 mx-auto my-5 border p-5">
        @csrf
        @method('PUT')

        {{-- Name --}}
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input value="{{ old('name', $course->name) }}" name="name" type="text" class="form-control" id="name" required>
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control" id="description" rows="3" required>{{ old('description', $course->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="grade" class="form-label">Grade</label>
            <textarea name="grade" class="form-control" id="grade" rows="3" required>{{ old('grade', $course->grade) }}</textarea>
        </div>

        {{-- Image --}}
        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <input name="image" type="file" class="form-control" id="image">

            @if($course->getFirstMediaUrl('courses'))
                <div class="mt-3">
                    <img src="{{ $course->getFirstMediaUrl('courses') }}" alt="course Image" width="150" class="img-thumbnail">
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>
</html>
