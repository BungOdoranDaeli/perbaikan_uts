<!DOCTYPE html>
<html>
<head>
    <title>Laporan Tugas</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            margin:40px;
            background:#f5f5f5;
        }

        .container{
            background:white;
            padding:20px;
            border-radius:10px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table, th, td{
            border:1px solid #ddd;
        }

        th{
            background:#3498db;
            color:white;
        }

        th, td{
            padding:10px;
            text-align:center;
        }

        .btn{
            background:#3498db;
            color:white;
            padding:10px 15px;
            text-decoration:none;
            border-radius:5px;
        }

        .done{
            color:green;
            font-weight:bold;
        }

        .pending{
            color:red;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Laporan Tugas</h1>

    <table>
        <tr>
            <th>Tanggal</th>
            <th>Total Tugas</th>
            <th>Selesai</th>
            <th>Belum Selesai</th>
        </tr>

        @foreach($report as $item)
        <tr>
            <td>{{ $item->due_date }}</td>
            <td>{{ $item->total }}</td>
            <td class="done">{{ $item->selesai }}</td>
            <td class="pending">{{ $item->belum_selesai }}</td>
        </tr>
        @endforeach

    </table>

    <br>

    <a href="/tasks" class="btn">
        Kembali ke Daftar Tugas
    </a>

</div>

</body>
</html>