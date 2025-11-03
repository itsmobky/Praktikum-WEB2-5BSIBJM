<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Program Studi - Akhmad Rizky Susanto</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts - Inter for Bloomberg-like clean look -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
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
            color: var(--text-dark);
            line-height: 1.5;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        h1 {
            color: var(--bloomberg-blue);
            font-size: 2rem;
            font-weight: 600;
            text-align: center;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: var(--text-light);
            margin-bottom: 30px;
            font-size: 1rem;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .btn-primary {
            background: var(--bloomberg-blue);
            border-color: var(--bloomberg-blue);
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background: var(--bloomberg-light-blue);
            border-color: var(--bloomberg-light-blue);
        }

        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: var(--shadow-light);
            border: 1px solid var(--border-subtle);
        }

        .card-header {
            background: var(--bloomberg-navy);
            color: #fff;
            padding: 15px;
            border-radius: 8px 8px 0 0;
        }

        .table {
            margin: 0;
        }

        th {
            background: #f8f9fa;
            color: var(--text-dark);
            font-weight: 500;
            border: none;
        }

        td {
            border: none;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .footer {
            text-align: center;
            color: var(--text-light);
            font-size: 0.875rem;
            margin-top: 30px;
        }

        @media (max-width: 768px) {
            .header-section {
                flex-direction: column;
                text-align: center;
            }

            .btn-primary {
                width: 100%;
                max-width: 250px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header-section">
            <div>
                <h1>Data Program Studi</h1>
                <p class="subtitle">Oleh Akhmad Rizky Susanto - 2310020078</p>
            </div>
            <div>
                <a href="<?php echo site_url('prodi/tambah'); ?>" class="btn btn-primary">Tambah Data</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Daftar Program Studi (<?php echo count($prodi); ?> records)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Prodi</th>
                                <th>Nama Program Studi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            if (!empty($prodi)): foreach ($prodi as $row): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo htmlspecialchars($row->kode_prodi ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($row->nama_prodi ?? '-'); ?></td>
                                        <td>
                                            <a href="<?php echo site_url('prodi/edit/' . $row->id_prodi); ?>" class="btn btn-sm btn-primary">Edit</a>
                                        </td>
                                    </tr>
                                <?php endforeach;
                            else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada data.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="footer">
            &copy; 2025 Akhmad Rizky Susanto - Data Program Studi System
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>