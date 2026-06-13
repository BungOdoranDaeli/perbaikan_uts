<!DOCTYPE html>
<html>
<head>
    <title>Tugasku - UTS Laravel</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            margin:40px;
            background:#f4f6f9;
        }

        .container{
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        h1{
            color:#2c3e50;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table,th,td{
            border:1px solid #ddd;
        }

        th{
            background:#3498db;
            color:white;
        }

        th,td{
            padding:10px;
            text-align:left;
        }

        input,textarea{
            width:100%;
            padding:8px;
            margin-bottom:10px;
            box-sizing:border-box;
        }

        button{
            padding:8px 12px;
            border:none;
            cursor:pointer;
            color:white;
        }

        .btn-primary{
            background:#3498db;
        }

        .btn-success{
            background:green;
        }

        .btn-warning{
            background:orange;
        }

        .btn-danger{
            background:red;
        }

        .done{
            color:green;
            font-weight:bold;
        }

        .pending{
            color:red;
            font-weight:bold;
        }

        .menu{
            margin-bottom:20px;
        }

        .menu a{
            text-decoration:none;
            padding:10px 15px;
            background:#2c3e50;
            color:white;
            border-radius:5px;
            margin-right:10px;
        }

        .card{
            background:#ecf0f1;
            padding:15px;
            margin-bottom:20px;
            border-radius:8px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Aplikasi Tugasku</h1>

    <div class="menu">
        <a href="/tasks">Semua Tugas</a>
        <a href="/tasks/completed">Tugas Selesai</a>
        <a href="/tasks/report">Laporan</a>
    </div>

    <div class="card">
        <strong>Total Tugas:</strong>
        {{ count($tasks) }}
    </div>

    <h3>Tambah Tugas</h3>

    <form action="/tasks" method="POST">
        @csrf

        <input type="text"
               name="title"
               placeholder="Judul Tugas"
               required>

        <textarea name="description"
                  placeholder="Deskripsi"></textarea>

        <input type="date"
               name="due_date"
               required>

        <button type="submit" class="btn-primary">
            Simpan Tugas
        </button>
    </form>

    <hr>

    <h3>Daftar Tugas</h3>

    <table>
        <tr>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Deadline</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @foreach($tasks as $task)
        <tr>

            <td>{{ $task->title }}</td>

            <td>{{ $task->description }}</td>

            <td>{{ $task->due_date }}</td>

            <td>
                @if($task->completed)
                    <span class="done">Selesai</span>
                @else
                    <span class="pending">Belum Selesai</span>
                @endif
            </td>

            <td>

                @if(!$task->completed)

                <form style="display:inline"
                      method="POST"
                      action="/tasks/{{ $task->id }}/complete">
                    @csrf
                    @method('PATCH')

                    <button class="btn-success">
                        Selesai
                    </button>
                </form>

                <a href="/tasks/{{ $task->id }}/edit">
                    <button class="btn-warning">
                        Edit
                    </button>
                </a>

                <form style="display:inline"
                      method="POST"
                      action="/tasks/{{ $task->id }}">
                    @csrf
                    @method('DELETE')

                    <button class="btn-danger">
                        Hapus
                    </button>
                </form>

                @endif

            </td>

        </tr>
        @endforeach

    </table>

</div>

</body>
</html>
```
