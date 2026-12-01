
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - SIAKAD-KITA</title>
</head>
<body>

<h1>Dashboard Mahasiswa SIAKAD-KITA</h1>

<p>Selamat datang, {{ auth()->user()->name }}!</p>
<p>Role: {{ auth()->user()->role }}</p>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>

</body>
</html>
