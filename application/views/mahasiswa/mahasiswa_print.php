<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DATA MAHASISWA - BLOOMBERG STYLE</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --main-bg: #111;
            --panel-bg: #1c1c1c;
            --accent: #ff6f00;
            --text-main: #f1f1f1;
            --text-sub: #999;
            --border: #333;
        }

        body {
            background-color: var(--main-bg);
            color: var(--text-main);
            font-family: 'Roboto', sans-serif;
            padding: 30px;
        }

        .print-container {
            max-width: 1000px;
            margin: 0 auto;
            background: var(--panel-bg);
            border-radius: 5px;
            padding: 30px;
            border: 1px solid var(--border);
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.4);
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid var(--accent);
            padding-bottom: 15px;
        }

        h1 {
            font-size: 26px;
            font-weight: 700;
            color: var(--accent);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .subtitle {
            color: var(--text-sub);
            font-size: 14px;
            letter-spacing: 1px;
            margin-top: 5px;
        }

        .print-info {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            font-size: 13px;
            color: var(--text-sub);
            margin-bottom: 25px;
            background: #161616;
            padding: 10px 15px;
            border-radius: 4px;
            border: 1px solid var(--border);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 14px;
        }

        th {
            background-color: #222;
            color: var(--accent);
            text-align: left;
            padding: 12px;
            border-bottom: 2px solid var(--accent);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 10px 12px;
            border-bottom: 1px solid var(--border);
        }

        tr:nth-child(even) td {
            background-color: #181818;
        }

        tr:hover td {
            background-color: #222;
        }

        .status-active {
            color: var(--accent);
            font-weight: 600;
        }

        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: 12px;
            color: var(--text-sub);
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 25px 0;
        }

        .btn {
            padding: 10px 25px;
            border: none;
            border-radius: 3px;
            font-weight: 600;
            cursor: pointer;
            background-color: var(--accent);
            color: #fff;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background-color: #e65c00;
        }

        .btn-back {
            background-color: #333;
            color: var(--text-main);
        }

        .btn-back:hover {
            background-color: #444;
        }

        @media print {
            body {
                background: #fff;
                color: #000;
            }

            .print-container {
                background: white;
                border: 1px solid #000;
                box-shadow: none;
            }

            th,
            td {
                border: 1px solid #000;
                color: #000;
            }

            .action-buttons {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="print-container">
        <div class="header">
            <h1>Data Mahasiswa</h1>
            <div class="subtitle">Bloomberg Edition Report</div>
        </div>

        <div class="print-info">
            <div><strong>Total Records:</strong> <?php echo count($mahasiswa); ?> Students</div>
            <div><strong>Generated:</strong> <?php echo date('Y-m-d H:i:s'); ?></div>
            <div><strong>Operator:</strong> Siti Fitri Maghfiroh (2310020076)</div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Program Studi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mahasiswa as $mhs): ?>
                    <tr>
                        <td><?= $mhs->NIM ?></td>
                        <td><?= $mhs->nama_mhs ?></td>
                        <td><?= $mhs->nama_prodi ?></td>
                        <td class="status-active">Active</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="footer">
            <p>Bloomberg System Report © <?= date('Y') ?> | Universitas Islam Muhammad Arsyad Al Banjari</p>
        </div>

        <div class="action-buttons no-print">
            <button class="btn" onclick="window.print()">Print</button>
            <a href="<?= site_url('mahasiswa') ?>" class="btn btn-back">Kembali</a>
        </div>
    </div>
</body>

</html>