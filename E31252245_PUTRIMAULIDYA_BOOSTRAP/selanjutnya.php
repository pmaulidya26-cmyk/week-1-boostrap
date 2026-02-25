<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isi Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function simpanData() {
            const nama = document.getElementById('nama').value;
            const email = document.getElementById('email').value;
            const tabel = document.getElementById('tabelData');
            const baris = tabel.insertRow();
            baris.innerHTML = `<td>${tabel.rows.length}</td><td>${nama}</td><td>${email}</td>`;
            document.getElementById('nama').value = '';
            document.getElementById('email').value = '';
        }
    </script>
</head>
<body>
    <div class="container mt-5">
        <h2>Formulir Pengisian Data</h2>
        <form onsubmit="event.preventDefault(); simpanData();">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Data</button>
        </form>

        <h2 class="mt-5">Data Tersimpan</h2>
        <table id="tabelData" class="table table-secondary">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data yang diinput akan muncul di sini -->
            </tbody>
        </table>
    </div>
</body>
</html>