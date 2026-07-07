<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin MyShade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css"
          rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }

        body { background-color: #F9F9F9; }

        /* Sidebar */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #ec54a8 0%, #C2185B 100%);
            position: fixed;
            left: 0; top: 0;
            padding: 20px 0;
            z-index: 100;
        }

        .sidebar-brand {
            color: white;
            font-weight: 700;
            font-size: 1.3rem;
            padding: 10px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            display: block;
            text-decoration: none;
        }

        .sidebar-menu {
            padding: 15px 0;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            color: white;
            background-color: rgba(255,255,255,0.15);
            border-left: 3px solid white;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }

        /* Topbar */
        .topbar {
            background: white;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-pink {
            background-color: #e91e8ecd;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-pink:hover {
            background-color: #C2185B;
            color: white;
        }

        .card-admin {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <i class="logo"></i>MyShade
        </a>
        <div class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('admin.cushion.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.cushion*') ? 'active' : '' }}">
                <i class="bi bi-palette"></i> Data Cushion
            </a>
        </div>

        <!-- Logout -->
        <div style="position: absolute; bottom: 20px; width: 100%;">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="sidebar-link w-100 border-0 bg-transparent">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- Topbar -->
        <div class="topbar">
            <h6 class="fw-bold mb-0">@yield('page-title', 'Dashboard')</h6>
            <span class="text-muted small">
                <i class="bi bi-person-circle me-1"></i>
                Admin MyShade
            </span>
        </div>

       {{-- SweetAlert2 CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // ── Konfirmasi Hapus dengan SweetAlert ──
    function konfirmasiHapus(id, namaShade) {
        Swal.fire({
            title           : 'Hapus Data?',
            text            : `Data shade "${namaShade}" akan dihapus secara permanen.`,
            icon            : 'warning',
            showCancelButton: true,
            confirmButtonColor: '#E91E8C',
            cancelButtonColor : '#6c757d',
            confirmButtonText : '<i class="bi bi-trash me-1"></i> Ya, Hapus!',
            cancelButtonText  : 'Batal',
            borderRadius      : '15px',
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit form hapus
                document.getElementById('formHapus-' + id).submit();
            }
        });
    }

    // ── SweetAlert untuk pesan sukses session ──
    @if(session('success'))
    Swal.fire({
        icon             : 'success',
        title            : 'Berhasil!',
        text             : '{{ session('success') }}',
        confirmButtonColor: '#E91E8C',
        timer            : 2500,
        timerProgressBar : true,
        showConfirmButton: false,
    });
    @endif

    // ── SweetAlert untuk pesan error session ──
    @if(session('error'))
    Swal.fire({
        icon             : 'error',
        title            : 'Gagal!',
        text             : '{{ session('error') }}',
        confirmButtonColor: '#E91E8C',
    });
    @endif
</script>

        <!-- Content -->
        @yield('content')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
    </script>
    @stack('scripts')
</body>
</html>
