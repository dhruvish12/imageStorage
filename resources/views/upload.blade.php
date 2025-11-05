<!DOCTYPE html>
<html>
<head>
    <title>Upload Image to GitHub</title>
</head>
<body>
    <h2>Upload Image to GitHub Cloud</h2>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
        <p>
            View on GitHub: 
            <a href="{{ session('githubUrl') }}" target="_blank">{{ session('githubUrl') }}</a>
        </p>
    @endif

    @if($errors->any())
        <p style="color:red">{{ implode(', ', $errors->all()) }}</p>
    @endif

    <form action="{{ route('image.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="image" required>
        <button type="submit">Upload</button>
    </form>
</body>
</html>
