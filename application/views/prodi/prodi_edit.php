<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Program Studi - Akhmad Rizky Susanto</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --neon-pink: #ff00ff;
            --neon-blue: #00ffff;
            --neon-purple: #9d00ff;
            --neon-green: #00ff00;
            --dark-bg: #0a0a12;
            --darker-bg: #050508;
            --grid-color: rgba(0, 255, 255, 0.1);
        }

        body {
            background: #000000;
            color: #e0e0ff;
            font-family: 'Rajdhani', sans-serif;
            letter-spacing: 0.5px;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Background grid effect */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                linear-gradient(var(--grid-color) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid-color) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: -2;
        }

        /* Animated scanline effect */
        body::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(to bottom, transparent, var(--neon-blue), transparent);
            box-shadow: 0 0 15px var(--neon-blue);
            animation: scanline 3s linear infinite;
            z-index: -1;
        }

        @keyframes scanline {
            0% {
                top: 0;
            }

            100% {
                top: 100%;
            }
        }

        h1,
        h2,
        h5 {
            font-family: 'Orbitron', sans-serif;
            text-shadow: 0 0 10px var(--neon-pink), 0 0 20px var(--neon-blue);
        }

        .glitch {
            position: relative;
        }

        .glitch::before,
        .glitch::after {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .glitch::before {
            left: 2px;
            text-shadow: -2px 0 var(--neon-green);
            clip: rect(44px, 450px, 56px, 0);
            animation: glitch-anim 5s infinite linear alternate-reverse;
        }

        .glitch::after {
            left: -2px;
            text-shadow: -2px 0 var(--neon-pink);
            clip: rect(44px, 450px, 56px, 0);
            animation: glitch-anim2 5s infinite linear alternate-reverse;
        }

        @keyframes glitch-anim {
            0% {
                clip: rect(42px, 9999px, 44px, 0);
            }

            5% {
                clip: rect(12px, 9999px, 59px, 0);
            }

            10% {
                clip: rect(48px, 9999px, 29px, 0);
            }

            15% {
                clip: rect(42px, 9999px, 73px, 0);
            }

            20% {
                clip: rect(63px, 9999px, 27px, 0);
            }

            100% {
                clip: rect(4px, 9999px, 91px, 0);
            }
        }

        @keyframes glitch-anim2 {
            0% {
                clip: rect(65px, 9999px, 100px, 0);
            }

            5% {
                clip: rect(52px, 9999px, 74px, 0);
            }

            10% {
                clip: rect(79px, 9999px, 85px, 0);
            }

            15% {
                clip: rect(75px, 9999px, 5px, 0);
            }

            20% {
                clip: rect(67px, 9999px, 61px, 0);
            }

            100% {
                clip: rect(38px, 9999px, 49px, 0);
            }
        }

        .card {
            background: #000000;
            border: 1px solid var(--neon-pink);
            border-radius: 5px;
            box-shadow:
                0 0 20px var(--neon-pink),
                inset 0 0 20px rgba(255, 0, 255, 0.1);
            position: relative;
            overflow: hidden;
        }

        /* Corner accents */
        .card::before,
        .card::after {
            content: '';
            position: absolute;
            width: 15px;
            height: 15px;
            border: 2px solid var(--neon-blue);
            z-index: 1;
        }

        .card::before {
            top: 10px;
            left: 10px;
            border-right: none;
            border-bottom: none;
        }

        .card::after {
            bottom: 10px;
            right: 10px;
            border-left: none;
            border-top: none;
        }

        .card-header {
            background: linear-gradient(90deg, var(--neon-purple), var(--neon-pink));
            border-bottom: 1px solid var(--neon-blue);
            color: #000;
            font-weight: 700;
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
        }

        .card-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--neon-blue), transparent);
            box-shadow: 0 0 10px var(--neon-blue);
        }

        footer {
            margin-top: 40px;
            text-shadow: 0 0 10px var(--neon-blue);
            font-size: 14px;
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 1px;
        }

        .terminal-text {
            color: var(--neon-green);
            font-family: 'Courier New', monospace;
            font-size: 12px;
            text-align: center;
            margin-top: 10px;
            opacity: 0.7;
            text-shadow: 0 0 5px var(--neon-green);
            animation: blink 1s step-end infinite;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 0.7;
            }

            50% {
                opacity: 0.3;
            }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(0, 255, 255, 0.7);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(0, 255, 255, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(0, 255, 255, 0);
            }
        }

        /* Custom form styles */
        .form-label {
            color: var(--neon-blue);
            font-weight: 600;
            text-shadow: 0 0 5px var(--neon-blue);
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 1px;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .form-control {
            background: rgba(0, 0, 0, 0.8) !important;
            border: 1px solid var(--neon-blue) !important;
            color: #fff !important;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 500;
            padding: 12px 15px;
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(0, 0, 0, 0.9) !important;
            border-color: var(--neon-pink) !important;
            box-shadow: 0 0 15px var(--neon-pink) !important;
            color: #fff !important;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        /* Custom button styles */
        .btn-cyber {
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            border: none;
            border-radius: 3px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
            padding: 12px 25px;
        }

        .btn-cyber-update {
            background: linear-gradient(45deg, var(--neon-green), #00cc00);
            color: #000;
            box-shadow: 0 0 10px var(--neon-green);
        }

        .btn-cyber-update:hover {
            background: linear-gradient(45deg, #00ff00, var(--neon-green));
            box-shadow: 0 0 20px var(--neon-green);
            transform: translateY(-3px);
            color: #000;
        }

        .btn-cyber-back {
            background: linear-gradient(45deg, var(--neon-blue), #0080ff);
            color: #000;
            box-shadow: 0 0 10px var(--neon-blue);
        }

        .btn-cyber-back:hover {
            background: linear-gradient(45deg, #00ccff, var(--neon-blue));
            box-shadow: 0 0 20px var(--neon-blue);
            transform: translateY(-3px);
            color: #000;
        }

        /* Button shine effect */
        .btn-cyber::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn-cyber:hover::before {
            left: 100%;
        }

        /* Alert styles */
        .alert-danger {
            background: rgba(255, 0, 0, 0.1);
            border: 1px solid #ff0066;
            color: #ff99cc;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 500;
            border-radius: 3px;
            box-shadow: 0 0 10px rgba(255, 0, 102, 0.5);
        }

        /* Header section */
        .header-section {
            position: relative;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-text {
            flex: 1;
            min-width: 300px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            h1 {
                font-size: 24px;
            }

            .btn-cyber {
                font-size: 12px;
                padding: 10px 20px;
            }

            .header-section {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
        }

        @media (max-width: 576px) {
            .header-section {
                margin-bottom: 20px;
            }

            .btn-cyber {
                font-size: 13px;
                padding: 8px 16px;
            }
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="header-section">
            <div class="header-text text-center text-md-start">
                <h1 class="fw-bold glitch" data-text="EDIT PROGRAM STUDI">EDIT PROGRAM STUDI</h1>
                <h5 class="mt-3">Akhmad Rizky Susanto - 2310020078</h5>
                <div class="terminal-text mt-2">SYSTEM STATUS: ONLINE | UPDATE MODE ACTIVE</div>
            </div>
        </div>

        <div class="card pulse">
            <div class="card-header text-center">
                <h5 class="mb-0">⚙️ DATA UPDATE: PROGRAM STUDI</h5>
            </div>
            <div class="card-body">
                <?= validation_errors('<div class="alert alert-danger">', '</div>') ?>

                <form method="post" action="<?= site_url('prodi/perbaharui/' . $prodi->id_prodi) ?>">
                    <div class="mb-4">
                        <label class="form-label">IDENTIFICATION CODE</label>
                        <input type="text" class="form-control" name="kode_prodi" value="<?= $prodi->kode_prodi ?>" maxlength="10" required>
                        <div class="terminal-text mt-1">ENTER PROGRAM IDENTIFICATION CODE</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">PROGRAM DESIGNATION</label>
                        <input type="text" class="form-control" name="nama_prodi" value="<?= $prodi->nama_prodi ?>" maxlength="255" required>
                        <div class="terminal-text mt-1">ENTER PROGRAM DESIGNATION</div>
                    </div>
                    <div class="d-flex gap-3 flex-wrap">
                        <button type="submit" class="btn btn-cyber btn-cyber-update">UPDATE RECORD</button>
                        <a href="<?= site_url('prodi') ?>" class="btn btn-cyber btn-cyber-back">BACK TO DATABASE</a>
                    </div>
                </form>
            </div>
        </div>

        <footer class="text-center mt-5">
            <small>© 2025 Akhmad Rizky Susanto | DATA INTERFACE ⚙</small>
            <div class="terminal-text mt-2">CONNECTION SECURE | NO UPDATE AVALIBLE</div>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Add interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.form-control');

            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.querySelector('.terminal-text').style.color = 'var(--neon-pink)';
                    this.parentElement.querySelector('.terminal-text').style.textShadow = '0 0 10px var(--neon-pink)';
                });

                input.addEventListener('blur', function() {
                    this.parentElement.querySelector('.terminal-text').style.color = 'var(--neon-green)';
                    this.parentElement.querySelector('.terminal-text').style.textShadow = '0 0 5px var(--neon-green)';
                });
            });

            // Add form loading animation
            const form = document.querySelector('form');
            if (form) {
                form.style.opacity = '0';
                setTimeout(() => {
                    form.style.transition = 'opacity 1s ease';
                    form.style.opacity = '1';
                }, 300);
            }
        });
    </script>
</body>

</html>