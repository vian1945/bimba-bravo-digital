<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak | BIMBA BRAVO Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body>
    <div class="container text-center py-5">
        <div class="mx-auto" style="max-width: 500px;">
            <div class="display-1 fw-extrabold text-danger mb-3">403</div>
            <h3 class="fw-bold text-dark mb-2">Akses Ditolak</h3>
            <p class="text-muted mb-4">Maaf, akun Anda tidak memiliki izin atau wewenang untuk membuka halaman ini. Pastikan Anda masuk dengan peran akun yang sesuai.</p>
            <div class="d-flex justify-content-center gap-2">
                <a href="{{ url('/') }}" class="btn btn-outline-primary rounded-pill px-4">
                    <i class="bi bi-house me-1"></i> Beranda
                </a>
                <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Ulang
                </a>
            </div>
        </div>
    </div>
</body>
</html>
