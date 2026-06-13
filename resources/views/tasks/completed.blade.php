<!DOCTYPE html>
<html>
<head>
    <title>Tugas Selesai</title>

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
            margin-top:20px;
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
            text-align:left;
        }

        input{
            padding:8px;
            margin-right:10px;
        }

        button{
            padding:8px 15px;
            background:#3498db;
            color:white;
            border:none;
            cursor:pointer;
        }

        .btn{
            display:inline-block;
            margin-top:15px;
            padding:10px 15px;
            background:#3498db;
            color:white;
            text-decoration:none;
            border-radius:5px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Daftar Tugas Selesai</h1>

    <form method="GET" action="/tasks/completed">
        <label>Tanggal Awal:</label>
        <input type="date" name="start">

        <label>Tanggal Akhir:</label>
        <input type="date" name="end">

        <button type="submit">
            Filter
        </button>
    </form>

    <table>
        <tr>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Selesai Pada</th>
        </tr>

        @foreach($tasks as $task)
        <tr>
            <td>{{ $task->title }}</td>
            <td>{{ $task->description }}</td>
            <td>{{ $task->completed_at }}</td>
        </tr>
        @endforeach

    </table>

    <a href="/tasks" class="btn">
        Kembali ke Daftar Tugas
    </a>

</div>

</body>
</html>