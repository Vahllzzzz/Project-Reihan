<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <center>
        <h2>Data Post</h2>
        <table border="1">
            <tr>
                <th>Id</th>
                <th>namal engkap</th>
                <th>jenis kelamin</th>
                <th>tanggal lahir</th>
                <th>tempat lahir</th>
                <th>agama</th>
                <th>alamat</th>
                <th>telepon</th>
                <th>email</th>
            </tr>
            @foreach ($biodata as $data)
            <tr>
                <td>{{ $data->id }}</td>
                <td>{{ $data->nama_lengkap }}</td>
                <td>{{ $data->jenis_kelamin }}</td>
                <td>{{ $data->tanggal_lahir }}</td>
                <td>{{ $data->tempat_lahir }}</td>
                <td>{{ $data->agama }}</td>
                <td>{{ $data->alamat }}</td>
                <td>{{ $data->telepon }}</td>
                <td>{{ $data->email }}</td>
            </tr>
            @endforeach
        </table>
    </center>
</body>
</html>