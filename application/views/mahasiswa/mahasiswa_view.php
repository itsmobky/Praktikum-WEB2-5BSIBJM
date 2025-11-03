<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa oleh Akhmad Rizky Susanto - 2310020078</title>
    <style>
        /* Bloomberg-like clean and elegant theme */
        :root {
            --bloomberg-navy: #1a1a1a;
            --bloomberg-blue: #1a365d;
            --bloomberg-light-blue: #2c5282;
            --text-dark: #333;
            --text-light: #666;
            --border-subtle: #e2e8f0;
            --shadow-light: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
            color: var(--text-dark);
            line-height: 1.5;
        }

        h1 {
            text-align: center;
            color: var(--bloomberg-blue);
            font-size: 2.5em;
            margin-bottom: 30px;
            font-weight: 600;
            letter-spacing: 0.025em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 auto;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow-light);
            max-width: 900px;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-subtle);
        }

        th {
            background: var(--bloomberg-navy);
            color: #fff;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tr:hover {
            background-color: #e3f2fd;
            transition: background-color 0.2s ease;
        }

        /* Style untuk button Edit dan Simpan */
        .btn-edit {
            background-color: var(--bloomberg-blue);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 5px;
            font-size: 12px;
            font-weight: 500;
        }

        .btn-edit:hover {
            background-color: var(--bloomberg-light-blue);
        }

        .btn-simpan {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
        }

        .btn-simpan:hover:not(:disabled) {
            background-color: #20c997;
        }

        .btn-simpan:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
        }

        /* Mode edit: Ubah td jadi input */
        .edit-mode input,
        .edit-mode select {
            width: 100%;
            padding: 4px;
            border: 1px solid var(--border-subtle);
            border-radius: 4px;
            font-size: 0.875rem;
        }

        /* Responsif untuk mobile */
        @media (max-width: 768px) {
            table {
                font-size: 14px;
            }

            th,
            td {
                padding: 8px 10px;
            }

            h1 {
                font-size: 2em;
            }

            .btn-edit,
            .btn-simpan {
                padding: 4px 8px;
                font-size: 10px;
            }
        }
    </style>
</head>

<body>
    <h1>Data Mahasiswa</h1>
    <table>
        <thead>
            <tr>
                <th>NO</th>
                <th>NIM</th>
                <th>NAMA</th>
                <th>Program Studi</th>
                <th>Aksi</th> <!-- Kolom baru untuk button -->
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?>
                <tr data-id="<?php echo $row->NIM; ?>"> <!-- Tambah data-id untuk JS -->
                    <td><?php echo $no++; ?></td>
                    <td class="nim-cell"><?php echo $row->NIM; ?></td> <!-- Kelas untuk edit -->
                    <td class="nama-cell"><?php echo $row->nama_mhs; ?></td>
                    <td class="prodi-cell"><?php echo $row->id_prodi; ?></td>
                    <td>
                        <button class="btn-edit" onclick="editRow(this)">Edit</button>
                        <button class="btn-simpan" onclick="saveRow(this)" disabled>Simpan</button>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <script>
        // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
        function editRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell');
            const namaCell = row.querySelector('.nama-cell');
            const prodiCell = row.querySelector('.prodi-cell');
            const simpanBtn = row.querySelector('.btn-simpan');

            // Ubah td jadi input (mode edit)
            nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
            namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
            prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

            // Ganti button Edit jadi Batal, aktifkan Simpan
            button.textContent = 'Batal';
            button.classList.remove('btn-edit');
            button.classList.add('btn-simpan');
            button.onclick = function() {
                cancelEdit(row, button);
            }; // Fungsi batal
            simpanBtn.disabled = false;
            row.classList.add('edit-mode');
        }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value in data-attribute, or reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, or reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button) {
                const row = button.closest('tr');
                const nimCell = row.querySelector('.nim-cell');
                const namaCell = row.querySelector('.nama-cell');
                const prodiCell = row.querySelector('.prodi-cell');
                const simpanBtn = row.querySelector('.btn-simpan');

                // Ubah td jadi input (mode edit)
                nimCell.innerHTML = '<input type="text" value="' + nimCell.textContent + '" placeholder="NIM">';
                namaCell.innerHTML = '<input type="text" value="' + namaCell.textContent + '" placeholder="Nama">';
                prodiCell.innerHTML = '<input type="text" value="' + prodiCell.textContent + '" placeholder="Prodi">';

                // Ganti button Edit jadi Batal, aktifkan Simpan
                button.textContent = 'Batal';
                button.classList.remove('btn-edit');
                button.classList.add('btn-simpan');
                button.onclick = function() {
                    cancelEdit(row, button);
                }; // Fungsi batal
                simpanBtn.disabled = false;
                row.classList.add('edit-mode');
            }

        function saveRow(button) {
            const row = button.closest('tr');
            const nimCell = row.querySelector('.nim-cell input');
            const namaCell = row.querySelector('.nama-cell input');
            const prodiCell = row.querySelector('.prodi-cell input');
            const id = row.dataset.id;

            // Ambil nilai baru
            const newNim = nimCell.value;
            const newNama = namaCell.value;
            const newProdi = prodiCell.value;

            // Update tampilan (simpan lokal, bisa kirim ke server via AJAX)
            nimCell.parentElement.textContent = newNim;
            namaCell.parentElement.textContent = newNama;
            prodiCell.parentElement.textContent = newProdi;

            // Reset button dan mode
            const editBtn = row.querySelector('button:not(.btn-simpan)');
            editBtn.textContent = 'Edit';
            editBtn.classList.remove('btn-simpan');
            editBtn.classList.add('btn-edit');
            editBtn.onclick = function() {
                editRow(editBtn);
            };
            button.disabled = true;
            row.classList.remove('edit-mode');

            // Optional: Kirim ke server (contoh AJAX, sesuaikan dengan backend-mu)
            // fetch('update_mahasiswa.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ id: id, nim: newNim, nama: newNama, prodi: newProdi })
            // }).then(response => response.json()).then(data => alert('Data tersimpan!'));
            alert('Data mahasiswa berhasil disimpan!'); // Placeholder
        }

        function cancelEdit(row, button) {
            // Reset ke nilai asli (butuh simpan original value di data-attribute, atau reload)
            location.reload(); // Sederhana: Reload halaman untuk batal
        } <
        /style> <
        /head>

        <
        body >
            <
            h1 > Data Mahasiswa < /h1> <
            table >
            <
            thead >
            <
            tr >
            <
            th > NO < /th> <
            th > NIM < /th> <
            th > NAMA < /th> <
            th > Program Studi < /th> <
            th > Aksi < /th> <!-- Kolom baru untuk button --> <
            /tr> <
            /thead> <
            tbody >
            <?php
            $no = 1;
            foreach ($mahasiswa as $row) { ?> <
                tr data - id = "<?php echo $row->NIM; ?>" > < !--Tambah data - id untuk JS-- >
                <
                td > <?php echo $no++; ?> < /td> <
                td class = "nim-cell" > <?php echo $row->NIM; ?> < /td> <!-- Kelas untuk edit --> <
                td class = "nama-cell" > <?php echo $row->nama_mhs; ?> < /td> <
                td class = "prodi-cell" > <?php echo $row->id_prodi; ?> < /td> <
                td >
                <
                button class = "btn-edit"
        onclick = "editRow(this)" > Edit < /button> <
            button class = "btn-simpan"
        onclick = "saveRow(this)"
        disabled > Simpan < /button> <
            /td> <
            /tr>
        <?php } ?>
            <
            /tbody> <
            /table>

            <
            script >
            // JavaScript sederhana untuk handle Edit dan Simpan (inline editing)
            function editRow(button)