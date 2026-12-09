<!DOCTYPE html>
<html>
<head>
    <title>Laporan Course</title>
    <style> table { width: 100%; border-collapse: collapse; } th, td { border: 1px solid #000; padding: 8px; } </style>
</head>
<body>
    <h2>Laporan Data Course KursusKu</h2>
    <table>
        <thead><tr><th>Kode</th><th>Nama</th><th>Biaya</th><th>Kuota</th><th>Status</th></tr></thead>
        <tbody>
            @foreach($courses as $c)
            <tr><td>{{ $c->code }}</td><td>{{ $c->name }}</td><td>Rp {{ number_format($c->fee) }}</td><td>{{ $c->quota }}</td><td>{{ $c->status }}</td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>