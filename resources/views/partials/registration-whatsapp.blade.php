<div class="p-3 border rounded-4 mb-4 bg-white">
    <h6 class="fw-bold">Pendaftaran {{ $student->full_name }}</h6>
    <p class="mb-1">Kode pendaftaran: <strong class="font-monospace">{{ $student->registration_number }}</strong></p>
    <p class="mb-2">Status: {!! $student->status_badge !!}</p>
    @if($student->registration_whatsapp_url)
        <a href="{{ $student->registration_whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-success">
            <i class="bi bi-whatsapp me-1"></i> Konfirmasi via WhatsApp
        </a>
        <p class="small text-muted mt-2 mb-0">WhatsApp akan membuka pesan berisi kode pendaftaran. Tekan Kirim untuk menghubungi admin. Status diperbarui setelah verifikasi admin.</p>
    @else
        <p class="small text-muted mb-0">Nomor WhatsApp admin belum tersedia. Hubungi lembaga untuk konfirmasi.</p>
    @endif
</div>
