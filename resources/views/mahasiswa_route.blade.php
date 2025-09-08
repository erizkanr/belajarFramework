<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa (Route)</title>
</head>
<body>
    <h1>Data Mahasiswa dari Route</h1>
    <ul>
        @foreach($mahasiswa as $mhs)
            <li>{{ $mhs['nim'] }} - {{ $mhs['nama'] }}</li>
        @endforeach
    </ul>
</body>
</html>
