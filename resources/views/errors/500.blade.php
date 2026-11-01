<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Terjadi Gangguan Server | BIMBA BRAVO Digital</title>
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
            <div class="display-1 fw-extrabold text-danger mb-3">500</div>
            <h3 class="fw-bold text-dark mb-2">Terjadi Gangguan Sistem</h3>
            <p class="text-muted mb-4">Mohon maaf, sistem mengalami kendala sesaat saat memproses permintaan Anda. Tim teknis kami sedang menanganinya.</p>
            <div class="d-flex justify-content-center gap-2">
                <a href="{{ url('/') }}" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-arrow-clockwise me-1"></i> Muat Ulang Halaman
                </a>
            </div>
        </div>
    </div>
</body>
</html>
