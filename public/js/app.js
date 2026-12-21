document.documentElement.classList.add('js');

(function () {
    const root = document.documentElement;
    const kunciTema = 'tema';
    const tombolTemaList = Array.from(document.querySelectorAll('[data-toggle-tema]'));
    const ikonTemaList = Array.from(document.querySelectorAll('[data-ikon-tema]'));
    const kurangGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function bacaTema() {
        try {
            return localStorage.getItem(kunciTema);
        } catch (error) {
            return null;
        }
    }

    function simpanTema(tema) {
        try {
            localStorage.setItem(kunciTema, tema);
        } catch (error) {
            return;
        }
    }

    function pilihTemaAwal() {
        const tersimpan = bacaTema();

        if (tersimpan === 'dark' || tersimpan === 'light') {
            return tersimpan;
        }

        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function perbaruiIkon(tema) {
        ikonTemaList.forEach(function (ikonTema) {
            ikonTema.classList.toggle('bi-moon-stars', tema !== 'dark');
            ikonTema.classList.toggle('bi-sun', tema === 'dark');
        });

        tombolTemaList.forEach(function (tombolTema) {
            tombolTema.setAttribute('aria-label', tema === 'dark' ? 'Ganti ke mode terang' : 'Ganti ke mode gelap');
            tombolTema.setAttribute('aria-pressed', tema === 'dark' ? 'true' : 'false');
        });
    }

    const temaAwal = pilihTemaAwal();
    root.setAttribute('data-bs-theme', temaAwal);
    perbaruiIkon(temaAwal);

    tombolTemaList.forEach(function (tombolTema) {
        tombolTema.addEventListener('click', function () {
            const temaBerikut = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-bs-theme', temaBerikut);
            simpanTema(temaBerikut);
            perbaruiIkon(temaBerikut);
        });
    });

    const navbar = document.querySelector('.nav-kos');

    function perbaruiNavbar() {
        if (navbar) {
            navbar.classList.toggle('navbar-kecil', window.scrollY > 24);
        }
    }

    window.addEventListener('scroll', perbaruiNavbar, { passive: true });
    perbaruiNavbar();

    const rentangHarga = document.getElementById('cariRentangHarga');
    const hargaMin = document.getElementById('cariHargaMin');
    const hargaMaks = document.getElementById('cariHargaMaks');
    const petaRentangHarga = {
        '': ['', ''],
        '0-999999': ['0', '999999'],
        '1000000-1500000': ['1000000', '1500000'],
        '1500001-2000000': ['1500001', '2000000'],
        '2000001-': ['2000001', '']
    };

    function perbaruiRentangHarga() {
        if (!rentangHarga || !hargaMin || !hargaMaks) {
            return;
        }

        const nilai = rentangHarga.value;
        let batas = petaRentangHarga[nilai];

        if (!batas && nilai.startsWith('legacy:')) {
            batas = ['', nilai.slice(7)];
        }

        if (!batas) {
            return;
        }

        hargaMin.value = batas[0];
        hargaMaks.value = batas[1];
    }

    if (rentangHarga) {
        rentangHarga.addEventListener('change', perbaruiRentangHarga);
        perbaruiRentangHarga();
    }

    const formatAngka = new Intl.NumberFormat('id-ID');
    const elemen = Array.from(document.querySelectorAll('.reveal, [data-count]'));

    elemen.forEach(function (el) {
        const delay = Number(el.dataset.delay || 0);

        if (delay > 0) {
            el.style.transitionDelay = delay + 'ms';
        }
    });

    function munculkan(el) {
        if (el.dataset.selesai === '1') {
            return;
        }

        el.dataset.selesai = '1';
        el.classList.add('muncul');

        if (!el.hasAttribute('data-count')) {
            return;
        }

        const target = Number(el.dataset.count);

        if (!Number.isFinite(target)) {
            return;
        }

        if (kurangGerak) {
            el.textContent = formatAngka.format(target);
            return;
        }

        const durasi = 900;
        const waktuMulai = performance.now();

        function langkah(waktu) {
            const progres = Math.min((waktu - waktuMulai) / durasi, 1);
            const easing = 1 - Math.pow(1 - progres, 3);
            el.textContent = formatAngka.format(Math.round(target * easing));

            if (progres < 1) {
                requestAnimationFrame(langkah);
            } else {
                el.textContent = formatAngka.format(target);
            }
        }

        requestAnimationFrame(langkah);
    }

    if (kurangGerak || !('IntersectionObserver' in window)) {
        elemen.forEach(munculkan);
        return;
    }

    const pengamat = new IntersectionObserver(function (entri) {
        entri.forEach(function (item) {
            if (!item.isIntersecting) {
                return;
            }

            munculkan(item.target);
            pengamat.unobserve(item.target);
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    elemen.forEach(function (el) {
        pengamat.observe(el);
    });
})();

(function () {
    const modal = document.getElementById('modalFotoKamar');

    if (!modal) {
        return;
    }

    const gambar = document.getElementById('gambarModalFoto');
    const judul = document.getElementById('judulModalFoto');

    modal.addEventListener('shown.bs.modal', function (event) {
        const pemicu = event.relatedTarget;

        if (!pemicu || !gambar || !judul) {
            return;
        }

        const foto = pemicu.dataset.foto || '';
        const nomor = pemicu.dataset.nomor || '';

        gambar.src = foto;
        gambar.alt = 'Kamar ' + nomor + ' Arunika Kost';
        judul.textContent = 'Kamar ' + nomor;
    });

    modal.addEventListener('hidden.bs.modal', function () {
        if (!gambar) {
            return;
        }

        gambar.removeAttribute('src');
        gambar.alt = '';
    });
})();
