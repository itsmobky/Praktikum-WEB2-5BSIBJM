<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - Akhmad Rizky Susanto - 2310020078</title>

    <!-- Google Fonts - Inter for Bloomberg-like clean look -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS for layout -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: var(--text-dark);
        }

        .bloomberg-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: var(--shadow-light);
            border: 1px solid var(--border-subtle);
            width: 100%;
            max-width: 500px;
            overflow: hidden;
        }

        .header {
            background: var(--bloomberg-navy);
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
            letter-spacing: 0.025em;
        }

        .header small {
            font-size: 0.875rem;
            opacity: 0.8;
            display: block;
            margin-top: 4px;
        }

        .form-container {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            font-size: 0.875rem;
            color: var(--text-dark);
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border-subtle);
            border-radius: 6px;
            padding: 10px 12px;
            font-size: 1rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--bloomberg-blue);
            box-shadow: 0 0 0 3px rgba(26, 54, 93, 0.1);
            outline: none;
        }

        .btn-primary {
            background: var(--bloomberg-blue);
            border-color: var(--bloomberg-blue);
            border-radius: 6px;
            padding: 12px 24px;
            font-weight: 500;
            font-size: 1rem;
            transition: background 0.2s ease;
        }

        .btn-primary:hover {
            background: #2c5282;
            border-color: #2c5282;
        }

        .btn-secondary {
            background: #e2e8f0;
            border-color: #e2e8f0;
            color: var(--text-dark);
            border-radius: 6px;
            padding: 12px 24px;
            font-weight: 500;
            font-size: 1rem;
            transition: background 0.2s ease;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
            border-color: #cbd5e1;
        }

        .footer {
            background: #f8f9fa;
            color: var(--text-light);
            text-align: center;
            padding: 15px;
            font-size: 0.875rem;
            border-top: 1px solid var(--border-subtle);
        }

        @media (max-width: 768px) {
            .form-container {
                padding: 20px;
            }

            .header h1 {
                font-size: 1.25rem;
            }
        }
    </style>
</head>

<body>
    <div class="bloomberg-card">
        <div class="header">
            <h1>Edit Data Mahasiswa</h1>
            <small>Oleh Akhmad Rizky Susanto - 2310020078</small>
        </div>

        <div class="form-container">
            <?php echo form_open('mahasiswa/update/' . $mahasiswa->id_mahasiswa); ?>
            <div class="form-group">
                <label for="nim">NIM</label>
                <input type="text" class="form-control" id="nim" name="nim" value="<?php echo htmlspecialchars($mahasiswa->nim ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="nama_mhs">Nama Mahasiswa</label>
                <input type="text" class="form-control" id="nama_mhs" name="nama_mhs" value="<?php echo htmlspecialchars($mahasiswa->nama_mhs ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="id_prodi">Program Studi</label>
                <select class="form-select" id="id_prodi" name="id_prodi" required>
                    <option value="">Pilih Program Studi</option>
                    <?php if (!empty($prodi)): ?>
                        <?php foreach ($prodi as $p): ?>
                            <option value="<?php echo $p->id_prodi; ?>" <?php echo ($mahasiswa->id_prodi == $p->id_prodi) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($p->nama_prodi); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="<?php echo site_url('mahasiswa'); ?>" class="btn btn-secondary">Batal</a>
            </div>
            <?php echo form_close(); ?>
        </div>

        <div class="footer">
            &copy; 2025 Data Mahasiswa - Akhmad Rizky Susanto
        </div>
    </div>
</body>

</html>