<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAKAD-KITA</title>
</head>
<body>
<h1>Login SIAKAD-KITA</h1>
<p>Silakan masuk menggunakan akun Anda.</p>

@if (session('success'))
    <div style="color: green;">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('login.process') }}">
    @csrf

    <div>
        <label for="email">Email</label><br>
        <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
            autofocus
        >
    </div>

    <br>

    <div>
        <label for="password">Password</label><br>
        <input
            id="password"
            type="password"
            name="password"
            required
        >
    </div>

    <br>

    <button type="submit">Login</button>
</form>
</body>
</html>
