<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Login</title>
</head>

<body>
    <main class="w-50 text-center mx-auto d-flex flex-column gap-2 justify-content-center align-items-center"
        style="height: 100vh">
        <h1 class="text-center">LOGIN</h1>
        <div class="card p-5 w-50 mx-auto">
            <form action="{{ route("register") }}" method="POST" class=" mx-auto d-flex flex-column gap-3">
                @csrf
                <div class="d-flex justify-content-center flex-column align-items-center mx-auto">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control px-3 py-2">
                </div>
                <div class="d-flex justify-content-center flex-column align-items-center mx-auto">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control px-3 py-2">
                </div>
                <div class="d-flex justify-content-center flex-column align-items-center mx-auto">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control">
                </div>
                <div class="d-flex justify-content-center flex-column align-items-center mx-auto">
                    <label for="password">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary mx-auto   ">Register</button>
                <a href="{{ route("login") }}">Already have an account? Login</a>
            </form>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>