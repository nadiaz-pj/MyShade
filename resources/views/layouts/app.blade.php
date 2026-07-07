<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShade</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css"
          rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>
        /* ===== GLOBAL ===== */
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #FFFFFF;
            color: #333333;
        }

        /* ===== WARNA TEMA ===== */
        :root {
            --pink-primary  : #E91E8C;
            --pink-secondary: #F8BBD9;
            --pink-light    : #FCE4EC;
            --pink-dark     : #C2185B;
        }

        /* ===== NAVBAR ===== */
        .navbar-myshade {
            background-color: #FFFFFF;
            border-bottom: 1px solid #F8BBD9;
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--pink-primary) !important;
        }

        .nav-link {
            color: #333333 !important;
            font-weight: 500;
            margin: 0 5px;
            transition: color 0.3s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--pink-primary) !important;
        }

        .nav-link.active {
            border-bottom: 2px solid var(--pink-primary);
        }

        /* ===== BUTTON ===== */
        .btn-pink {
            background-color: var(--pink-primary);
            color: #FFFFFF;
            border: none;
            border-radius: 25px;
            padding: 10px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-pink:hover {
            background-color: var(--pink-dark);
            color: #FFFFFF;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(233, 30, 140, 0.3);
        }

        .btn-outline-pink {
            background-color: transparent;
            color: var(--pink-primary);
            border: 2px solid var(--pink-primary);
            border-radius: 25px;
            padding: 10px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-outline-pink:hover {
            background-color: var(--pink-primary);
            color: #FFFFFF;
            transform: translateY(-2px);
        }

        /* ===== CARD ===== */
        .card-myshade {
            border: 1px solid #F8BBD9;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(233, 30, 140, 0.08);
            transition: transform 0.3s;
        }

        .card-myshade:hover {
            transform: translateY(-3px);
        }

        /* ===== BADGE ===== */
        .badge-skintone {
            background-color: var(--pink-light);
            color: var(--pink-primary);
            border-radius: 20px;
            padding: 5px 15px;
            font-weight: 600;
        }

        .badge-undertone {
            background-color: #FFF9C4;
            color: #F57F17;
            border-radius: 20px;
            padding: 5px 15px;
            font-weight: 600;
        }

        /* ===== FOOTER ===== */
        .footer-myshade {
            background-color: var(--pink-light);
            border-top: 1px solid var(--pink-secondary);
            padding: 20px 0;
            text-align: center;
            color: #666666;
            font-size: 0.9rem;
        }

        /* ===== UPLOAD AREA ===== */
        .upload-area {
            border: 2px dashed var(--pink-secondary);
            border-radius: 15px;
            padding: 50px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background-color: var(--pink-light);
        }

        .upload-area:hover {
            border-color: var(--pink-primary);
            background-color: #FFF0F7;
        }

        .upload-area.dragover {
            border-color: var(--pink-primary);
            background-color: #FFF0F7;
        }

        /* ===== SECTION ===== */
        .section-title {
            font-weight: 700;
            color: #333333;
            margin-bottom: 5px;
        }

        .section-subtitle {
            color: #888888;
            font-size: 0.95rem;
        }
    </style>

    @stack('styles')
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-myshade sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('beranda') }}">
                <i class="Logo"></i> MyShade
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}"
                           href="{{ route('beranda') }}">
                            Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('analisis*') ? 'active' : '' }}"
                           href="{{ route('analisis') }}">
                            Analisis
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('perbandingan') ? 'active' : '' }}"
                           href="{{ route('perbandingan') }}">
                            Perbandingan
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- KONTEN -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer-myshade mt-6">
        <div class="container">
            <p class="mb-0">
                &copy; 2026 <strong>MyShade</strong> —
                Nadia
                <i class="bi bi-heart-fill text-danger"></i>
            </p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
    </script>

    @stack('scripts')
</body>
</html>
