@props(['status' => null, 'size' => 'normal'])
@php
    $label = trim((string) ($status ?? 'Belum ditentukan'));
    $normalized = mb_strtolower($label);
    $tone = 'neutral';

    if (str_contains($normalized, 'ditolak') || str_contains($normalized, 'dibatalkan') || str_contains($normalized, 'nonaktif') || str_contains($normalized, 'terlambat') || str_contains($normalized, 'gagal') || str_contains($normalized, 'rejected') || str_contains($normalized, 'cancelled')) {
        $tone = 'danger';
    } elseif (str_contains($normalized, 'menunggu') || str_contains($normalized, 'ditugaskan') || str_contains($normalized, 'diterima') || str_contains($normalized, 'proses') || str_contains($normalized, 'penanganan') || str_contains($normalized, 'pending') || str_contains($normalized, 'review') || str_contains($normalized, 'diajukan') || (str_contains($normalized, 'verifikasi') && !str_contains($normalized, 'terverifikasi'))) {
        $tone = 'warning';
    } elseif (str_contains($normalized, 'selesai') || str_contains($normalized, 'ditutup') || str_contains($normalized, 'terverifikasi') || str_contains($normalized, 'aktif') || str_contains($normalized, 'approved') || str_contains($normalized, 'completed') || str_contains($normalized, 'resolved') || str_contains($normalized, 'closed')) {
        $tone = 'success';
    }
@endphp
<span {{ $attributes->merge(['class' => 'status-badge status-' . $tone . ($size === 'large' ? ' status-badge-lg' : '')]) }}>
    <span class="status-indicator" aria-hidden="true"></span>
    <span>{{ $label }}</span>
</span>
