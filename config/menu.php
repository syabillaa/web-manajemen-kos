<?php

return [
    'menu' => [
        'admin' => [
            ['label' => 'Beranda', 'route' => 'dashboard', 'ikon' => 'bi-house-door', 'deskripsi' => 'Ringkasan aktivitas kos.', 'aktif' => 'dashboard'],
            [
                'label' => 'Properti',
                'ikon' => 'bi-building',
                'grup' => [
                    ['label' => 'Kelola Kamar', 'route' => 'admin.kamar.index', 'ikon' => 'bi-door-open', 'deskripsi' => 'Daftar kamar, harga, fasilitas, dan status.', 'aktif' => 'admin.kamar.*'],
                    ['label' => 'Info Kos', 'route' => 'admin.info-kos.edit', 'ikon' => 'bi-house-gear', 'deskripsi' => 'Kelola profil, foto, dan fasilitas kos.', 'aktif' => 'admin.info-kos.*'],
                    ['label' => 'Pengajuan Sewa', 'route' => 'admin.pengajuan.index', 'ikon' => 'bi-file-earmark-check', 'deskripsi' => 'Pantau pengajuan sewa dari calon penyewa.', 'aktif' => 'admin.pengajuan.*'],
                ],
            ],
            ['label' => 'Penghuni', 'route' => 'admin.penghuni.index', 'ikon' => 'bi-people', 'deskripsi' => 'Daftar penghuni, kamar, dan status sewa.', 'aktif' => 'admin.penghuni.*'],
            ['label' => 'Tagihan', 'route' => 'admin.tagihan.index', 'ikon' => 'bi-receipt', 'deskripsi' => 'Kelola tagihan, verifikasi bukti, dan riwayat pembayaran.', 'aktif' => 'admin.tagihan.*'],
            [
                'label' => 'Layanan',
                'ikon' => 'bi-chat-square-heart',
                'grup' => [
                    ['label' => 'Pengaduan', 'route' => 'admin.pengaduan.index', 'ikon' => 'bi-chat-left-text', 'deskripsi' => 'Tanggapi pengaduan dan laporan kerusakan.', 'aktif' => 'admin.pengaduan.*'],
                    ['label' => 'Pengumuman', 'route' => 'admin.pengumuman.index', 'ikon' => 'bi-megaphone', 'deskripsi' => 'Buat, ubah, dan arsipkan pengumuman.', 'aktif' => 'admin.pengumuman.*'],
                ],
            ],
        ],
        'pemilik' => [
            ['label' => 'Beranda', 'route' => 'dashboard', 'ikon' => 'bi-house-door', 'deskripsi' => 'Ringkasan aktivitas kos.', 'aktif' => 'dashboard'],
            ['label' => 'Persetujuan Sewa', 'route' => 'pemilik.pengajuan.index', 'ikon' => 'bi-file-earmark-check', 'deskripsi' => 'Setujui atau tolak pengajuan sewa.', 'aktif' => 'pemilik.pengajuan.*'],
            [
                'label' => 'Properti',
                'ikon' => 'bi-building',
                'grup' => [
                    ['label' => 'Kamar', 'route' => 'admin.kamar.index', 'ikon' => 'bi-door-open', 'deskripsi' => 'Lihat data kamar dan statusnya.', 'aktif' => 'admin.kamar.*'],
                    ['label' => 'Info Kos', 'route' => 'admin.info-kos.edit', 'ikon' => 'bi-house-gear', 'deskripsi' => 'Lihat profil dan fasilitas kos.', 'aktif' => 'admin.info-kos.*'],
                ],
            ],
            [
                'label' => 'Pantau',
                'ikon' => 'bi-eye',
                'grup' => [
                    ['label' => 'Penghuni', 'route' => 'admin.penghuni.index', 'ikon' => 'bi-people', 'deskripsi' => 'Pantau data penghuni aktif.', 'aktif' => 'admin.penghuni.*'],
                    ['label' => 'Tagihan', 'route' => 'admin.tagihan.index', 'ikon' => 'bi-receipt', 'deskripsi' => 'Pantau status tagihan dan pembayaran.', 'aktif' => 'admin.tagihan.*'],
                    ['label' => 'Pengaduan', 'route' => 'admin.pengaduan.index', 'ikon' => 'bi-chat-left-text', 'deskripsi' => 'Ikuti perkembangan pengaduan.', 'aktif' => 'admin.pengaduan.*'],
                ],
            ],
            ['label' => 'Pengumuman', 'route' => 'admin.pengumuman.index', 'ikon' => 'bi-megaphone', 'deskripsi' => 'Lihat informasi untuk penghuni.', 'aktif' => 'admin.pengumuman.*'],
        ],
        'penyewa' => [
            ['label' => 'Beranda', 'route' => 'dashboard', 'ikon' => 'bi-house-door', 'deskripsi' => 'Ringkasan akun dan hunian Anda.', 'aktif' => 'dashboard'],
            ['label' => 'Tagihan Saya', 'route' => 'penyewa.tagihan.index', 'ikon' => 'bi-receipt', 'deskripsi' => 'Lihat tagihan, unggah bukti, dan riwayat pembayaran.', 'aktif' => 'penyewa.tagihan.*'],
            ['label' => 'Pengaduan Saya', 'route' => 'penyewa.pengaduan.index', 'ikon' => 'bi-chat-left-text', 'deskripsi' => 'Pantau pengaduan yang Anda kirim.', 'aktif' => 'penyewa.pengaduan.*'],
            ['label' => 'Pengumuman', 'route' => 'pengumuman.index', 'ikon' => 'bi-megaphone', 'deskripsi' => 'Baca pengumuman terbaru dari pengelola.', 'aktif' => 'pengumuman.*'],
        ],
        'calon_penyewa' => [
            ['label' => 'Beranda', 'route' => 'dashboard', 'ikon' => 'bi-house-door', 'deskripsi' => 'Ringkasan akun Anda.', 'aktif' => 'dashboard'],
            ['label' => 'Lihat Kamar', 'route' => 'home', 'hash' => 'kamar', 'ikon' => 'bi-door-open', 'deskripsi' => 'Cari kamar yang masih tersedia.', 'aktif' => 'home'],
            ['label' => 'Pengajuan Saya', 'route' => 'calon.pengajuan.index', 'ikon' => 'bi-file-earmark-check', 'deskripsi' => 'Pantau status pengajuan sewa Anda.', 'aktif' => 'calon.pengajuan.*'],
            ['label' => 'Pengumuman', 'route' => 'pengumuman.index', 'ikon' => 'bi-megaphone', 'deskripsi' => 'Baca pengumuman terbaru dari pengelola.', 'aktif' => 'pengumuman.*'],
        ],
    ],
    'pintasan' => [
        'admin' => [
            ['label' => 'Daftarkan Penyewa', 'route' => 'admin.penghuni.create', 'ikon' => 'bi-person-plus', 'deskripsi' => 'Daftarkan penyewa baru dan buat akunnya.'],
            ['label' => 'Tambah Kamar', 'route' => 'admin.kamar.create', 'ikon' => 'bi-plus-square', 'deskripsi' => 'Tambah kamar baru ke daftar kos.'],
            ['label' => 'Buat Tagihan', 'route' => 'admin.tagihan.create', 'ikon' => 'bi-receipt-cutoff', 'deskripsi' => 'Buat tagihan manual untuk penghuni.'],
            ['label' => 'Buat Pengumuman', 'route' => 'admin.pengumuman.create', 'ikon' => 'bi-megaphone', 'deskripsi' => 'Sampaikan informasi penting ke penghuni.'],
            ['label' => 'Lihat Pengaduan', 'route' => 'admin.pengaduan.index', 'ikon' => 'bi-chat-left-text', 'deskripsi' => 'Cek dan tanggapi pengaduan masuk.'],
        ],
        'pemilik' => [
            ['label' => 'Tinjau Pengajuan Sewa', 'route' => 'pemilik.pengajuan.index', 'ikon' => 'bi-file-earmark-check', 'deskripsi' => 'Periksa pengajuan sewa yang menunggu.'],
            ['label' => 'Buat Pengumuman', 'route' => 'admin.pengumuman.create', 'ikon' => 'bi-megaphone', 'deskripsi' => 'Sampaikan informasi penting ke penghuni.'],
            ['label' => 'Pantau Tagihan', 'route' => 'admin.tagihan.index', 'ikon' => 'bi-receipt', 'deskripsi' => 'Lihat status tagihan dan pembayaran.'],
            ['label' => 'Pantau Penghuni', 'route' => 'admin.penghuni.index', 'ikon' => 'bi-people', 'deskripsi' => 'Pantau data penghuni aktif.'],
        ],
        'penyewa' => [
            ['label' => 'Bayar Tagihan', 'route' => 'penyewa.tagihan.index', 'ikon' => 'bi-wallet2', 'deskripsi' => 'Lihat tagihan dan kirim bukti pembayaran.'],
            ['label' => 'Buat Pengaduan', 'route' => 'penyewa.pengaduan.create', 'ikon' => 'bi-chat-left-dots', 'deskripsi' => 'Laporkan keluhan atau kerusakan.'],
            ['label' => 'Lihat Pengumuman', 'route' => 'pengumuman.index', 'ikon' => 'bi-megaphone', 'deskripsi' => 'Baca informasi terbaru dari pengelola.'],
            ['label' => 'Ubah Profil', 'route' => 'profil.edit', 'ikon' => 'bi-person-gear', 'deskripsi' => 'Perbarui data diri dan password Anda.'],
        ],
        'calon_penyewa' => [
            ['label' => 'Lihat Kamar Tersedia', 'route' => 'home', 'hash' => 'kamar', 'ikon' => 'bi-door-open', 'deskripsi' => 'Jelajahi kamar yang bisa diajukan.'],
            ['label' => 'Ajukan Sewa', 'route' => 'calon.pengajuan.create', 'ikon' => 'bi-send', 'deskripsi' => 'Pilih kamar dan kirim pengajuan sewa.'],
            ['label' => 'Pengajuan Saya', 'route' => 'calon.pengajuan.index', 'ikon' => 'bi-file-earmark-check', 'deskripsi' => 'Pantau status pengajuan sewa Anda.'],
        ],
    ],
];
