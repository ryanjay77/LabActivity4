<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg p-5">

        <h1 class="text-center text-success mb-4">✔ Registration Successful!</h1>

        <h4 class="mb-3">Submitted Information:</h4>

        <ul class="list-group mb-4">
            <li class="list-group-item"><strong>Name:</strong> {{ $data['name'] }}</li>
            <li class="list-group-item"><strong>Email:</strong> {{ $data['email'] }}</li>
            <li class="list-group-item"><strong>Age:</strong> {{ $data['age'] }}</li>
        </ul>

        <div class="text-center">
            <a href="{{ route('home') }}" class="btn btn-secondary">Back to Home</a>
        </div>

    </div>
</div>

</body>
</html>
