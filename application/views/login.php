<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPPIK-AG | <?= isset($title) ? $title : 'Login' ?></title>
    <meta name="description" content="Halaman masuk ke Sistem Penjadwalan Prodi Ilmu Komputer – Algoritma Genetika">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --bg-color: #f8fafc;
            --surface-color: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --wireframe-gray: #e2e8f0;
            --wireframe-dark-gray: #94a3b8;
            --radius-input: 12px;
            --radius-card: 20px;
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }


        .login-topbar {
            background-color: #ffffff;
            padding: 0.6rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
            width: 100%;
            display: flex;
            align-items: center;
            height: 50px;
        }

        .login-brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.025em;
        }

        /* Main Container */
        .login-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
        }

        /* Ambient background glow */
        .login-main::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.05) 0%, transparent 70%);
            top: 15%;
            left: 20%;
            z-index: 0;
            pointer-events: none;
        }

        .login-main::after {
            content: '';
            position: absolute;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(148, 163, 184, 0.08) 0%, transparent 70%);
            bottom: 15%;
            right: 20%;
            z-index: 0;
            pointer-events: none;
        }

        /* H1 Title (Sesuai Wireframe) */
        .login-header-text {
            font-size: 2.75rem;
            font-weight: 400;
            color: var(--text-main);
            margin-bottom: 2rem;
            text-align: center;
            letter-spacing: -0.02em;
            z-index: 1;
        }

        /* Login Card Container (Sesuai Wireframe Layout) */
        .login-card {
            background-color: var(--wireframe-gray);
            width: 100%;
            max-width: 440px;
            border-radius: var(--radius-card);
            padding: 2.5rem;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.02),
                        0 8px 10px -6px rgba(0, 0, 0, 0.02);
            z-index: 1;
            transition: var(--transition);
        }

        .login-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05),
                        0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Alert / Notifikasi Error */
        .alert-error {
            background-color: #fee2e2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 0.85rem 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            animation: shake 0.4s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-4px); }
            75% { transform: translateX(4px); }
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 1.5rem;
            display: flex;
            flex-direction: column;
        }

        .form-label {
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-main);
            margin-bottom: 0.6rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label i {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i {
            position: absolute;
            left: 1.1rem;
            color: var(--text-muted);
            transition: var(--transition);
        }

        .form-input {
            width: 100%;
            padding: 0.9rem 1.1rem;
            padding-left: 1rem; 
            border: 1px solid transparent;
            border-radius: var(--radius-input);
            background-color: var(--surface-color);
            color: var(--text-main);
            font-size: 1rem;
            font-family: inherit;
            transition: var(--transition);
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15),
                        inset 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .form-input::placeholder {
            color: #94a3b8;
            opacity: 0.7;
        }


        .btn-submit-container {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }

        .btn-submit {
            background-color: var(--wireframe-dark-gray);
            color: var(--text-main);
            font-size: 1rem;
            font-weight: 600;
            padding: 0.6rem 2.5rem;
            border: 2px solid var(--text-main);
            border-radius: var(--radius-input);
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-width: 150px;
        }

        .btn-submit:hover {
            background-color: var(--text-main);
            color: var(--surface-color);
            border-color: var(--text-main);
            transform: scale(1.02);
        }

        .btn-submit:active {
            transform: scale(0.98);
        }

        /* Footer Copyright */
        .login-footer {
            padding: 1.5rem;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.85rem;
            border-top: 1px solid rgba(0, 0, 0, 0.03);
        }
    </style>
</head>
<body>

    <!-- Header Topbar -->
    <header class="login-topbar">
        <div class="login-brand" id="brand-title">SPPIK-AG</div>
    </header>
    <?php
// echo password_hash('test123', PASSWORD_DEFAULT);?>

    <!-- Main Content -->
    <main class="login-main">
        <h1 class="login-header-text">Login</h1>

        <div class="login-card">
            <!-- Flash Notifikasi Error -->
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert-error" role="alert" id="login-error-msg">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?= $this->session->flashdata('error') ?></span>
                </div>
            <?php endif; ?>

            <!-- Form login -->
            <form action="<?= base_url('auth/proses_login') ?>" method="POST" id="login-form">
                
                <!-- Username Field -->
                <div class="form-group">
                    <label for="username" class="form-label">
                        Username
                    </label>
                    <div class="input-wrapper">
                        <input 
                            type="text" 
                            name="username" 
                            id="username" 
                            class="form-input" 
                            placeholder="Masukkan username" 
                            required 
                            autocomplete="username"
                        >
                    </div>
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <label for="password" class="form-label">
                        Password
                    </label>
                    <div class="input-wrapper">
                        <input 
                            type="password" 
                            name="password" 
                            id="password" 
                            class="form-input" 
                            placeholder="Masukkan password" 
                            required
                        >
                    </div>
                </div>

                <!-- Action Button -->
                <div class="btn-submit-container">
                    <button type="submit" id="submit-btn" class="btn-submit">
                        Masuk
                    </button>
                </div>

            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="login-footer">
        &copy; <?= date('Y') ?> SPPIK-AG. Hak Cipta Dilindungi.
    </footer>

</body>
</html>
