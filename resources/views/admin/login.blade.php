<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - MyShade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css"
          rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body {
            background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card-login {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(233, 30, 140, 0.15);
        }
        .btn-pink {
            background-color: #E91E8C;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-pink:hover {
            background-color: #C2185B;
            color: white;
            transform: translateY(-2px);
        }
        .form-control:focus {
            border-color: #E91E8C;
            box-shadow: 0 0 0 0.2rem rgba(233, 30, 140, 0.15);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card card-login p-4">

                    <!-- Logo -->
                    <div class="text-center mb-4">
                        <h4 class="fw-bold mt-2" style="color: #333333;">
                            MyShade
                        </h4>
                        <p class="text-muted small">Admin</p>
                    </div>

                    <!-- Alert Error -->
                    @if(session('error'))
                    <div class="alert alert-danger rounded-3 small">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        {{ session('error') }}
                    </div>
                    @endif

                    <!-- Form Login -->
                    <form method="POST"
                          action="{{ route('admin.login.proses') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold small">
                                Username
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-person"
                                       style="color: #E91E8C;"></i>
                                </span>
                                <input type="text"
                                       name="username"
                                       class="form-control"
                                       placeholder="Masukkan username"
                                       required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small">
                                Password
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock"
                                       style="color: #E91E8C;"></i>
                                </span>
                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       placeholder="Masukkan password"
                                       required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-pink">
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                Masuk
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</body>
</html>
