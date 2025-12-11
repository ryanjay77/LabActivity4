<!DOCTYPE html>
<html>
<head>
    <title>Homepage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg p-5">
        <h1 class="text-center mb-4">Welcome</h1>

        <div class="text-center">
            <a href="{{ route('register.form') }}" class="btn btn-primary btn-lg">
                Go to Registration Form
            </a>
        </div>
    </div>
</div>

</body>
</html>
