import './bootstrap';

const menuToggle = document.querySelector('[data-menu-toggle]');
const menuClose = document.querySelector('[data-menu-close]');

// Buka menu
menuToggle?.addEventListener('click', () => {
    document.body.classList.toggle('menu-open');
});

// Tutup menu
menuClose?.addEventListener('click', () => {
    document.body.classList.remove('menu-open');
});

// Siapkan filter
document.querySelectorAll('[data-course-filter]').forEach((button) => {
    // Filter kursus
    button.addEventListener('click', () => {
        const filter = button.dataset.courseFilter;

        // Tandai filter
        document.querySelectorAll('[data-course-filter]').forEach((item) => {
            item.classList.toggle('is-selected', item === button);
        });

        // Saring kursus
        document.querySelectorAll('[data-course-card]').forEach((card) => {
            const matches = filter === 'all'
                || card.dataset.level === filter
                || card.dataset.format === filter;

            card.hidden = !matches;
        });
    });

    // Atur tab kursus
    document.querySelectorAll('[data-course-tab]').forEach((tab) => {
        // Ganti tab aktif
        tab.addEventListener('click', () => {
            // Sinkronkan tab
            document.querySelectorAll('[data-course-tab]').forEach((item) => {
                const active = item === tab;

                item.setAttribute('aria-selected', String(active));
                item.classList.toggle('!bg-[#E9EDFF]', active);
                item.classList.toggle('!text-[#365EF4]', active);
                item.classList.toggle('!font-semibold', active);
                item.classList.toggle('!bg-[#F0F0EE]', !active);
                item.classList.toggle('!text-slate-500', !active);
                item.classList.toggle('!font-medium', !active);
            });

            // Tampilkan panel
            document.querySelectorAll('[data-course-panel]').forEach((panel) => {
                panel.classList.toggle('hidden', panel.dataset.coursePanel !== tab.dataset.courseTab);
            });
        });
    });
});

// Form kursus admin
const courseForm = document.querySelector('[data-course-form]');
if (courseForm) {
    const methodInput = courseForm.querySelector('[data-course-form-method]');
    const idInput = courseForm.querySelector('[data-course-form-id]');
    const statusInput = courseForm.querySelector('[data-course-status-input]');
    const modeBanner = document.querySelector('[data-course-form-mode]');
    const namaInput = courseForm.querySelector('#course-nama');
    const kategoriInput = courseForm.querySelector('#course-kategori');
    const levelInput = courseForm.querySelector('#course-level');
    const formatInput = courseForm.querySelector('#course-format');
    const hargaInput = courseForm.querySelector('#course-harga');
    const durasiInput = courseForm.querySelector('#course-durasi');
    const deskripsiInput = courseForm.querySelector('#course-deskripsi');
    const statusButtons = courseForm.querySelectorAll('[data-course-status-btn]');

    // Atur status kursus
    const setStatus = (value) => {
        const normalized = value === 'nonaktif' ? 'nonaktif' : 'aktif';
        statusInput.value = normalized;

        // Perbarui tombol status
        statusButtons.forEach((btn) => {
            const isAktifBtn = btn.dataset.courseStatusBtn === 'aktif';
            const active = btn.dataset.courseStatusBtn === normalized;

            btn.classList.toggle('bg-[#E7F6EC]', isAktifBtn && active);
            btn.classList.toggle('text-[#1D7A46]', isAktifBtn && active);
            btn.classList.toggle('ring-1', active);
            btn.classList.toggle('ring-[#1D7A46]/30', isAktifBtn && active);

            btn.classList.toggle('bg-[#FDECEC]', !isAktifBtn && active);
            btn.classList.toggle('text-[#B44141]', !isAktifBtn && active);
            btn.classList.toggle('ring-[#B44141]/30', !isAktifBtn && active);

            btn.classList.toggle('bg-[#F3F4F6]', !active);
            btn.classList.toggle('text-[#6B7280]', !active);
        });
    };

    // Reset mode tambah
    const resetToCreate = () => {
        courseForm.action = courseForm.dataset.storeAction;
        methodInput.value = 'POST';
        idInput.value = '';
        namaInput.value = '';
        kategoriInput.value = '';
        levelInput.value = 'Dasar';
        formatInput.value = 'Online';
        hargaInput.value = '';
        durasiInput.value = '';
        deskripsiInput.value = '';
        setStatus('aktif');

        if (modeBanner) {
            modeBanner.textContent = '';
            modeBanner.classList.add('hidden');
        }
    };

    // Klik pilih status
    statusButtons.forEach((btn) => {
        // Ganti status aktif
        btn.addEventListener('click', () => setStatus(btn.dataset.courseStatusBtn));
    });

    // Klik tambah kursus
    document.querySelector('[data-course-add-trigger]')?.addEventListener('click', () => {
        resetToCreate();
        courseForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
        namaInput.focus();
    });

    // Klik reset form
    courseForm.querySelector('[data-course-reset]')?.addEventListener('click', () => {
        resetToCreate();
    });

    // Siapkan tombol edit
    document.querySelectorAll('[data-course-edit]').forEach((link) => {
        // Isi form edit
        link.addEventListener('click', (event) => {
            event.preventDefault();
            courseForm.action = link.dataset.action;
            methodInput.value = 'PUT';
            idInput.value = link.dataset.id || '';
            namaInput.value = link.dataset.nama || '';
            kategoriInput.value = link.dataset.kategori || '';
            levelInput.value = link.dataset.level || 'Dasar';
            formatInput.value = link.dataset.format || 'Online';
            hargaInput.value = link.dataset.harga || '';
            durasiInput.value = link.dataset.durasi || '';
            deskripsiInput.value = link.dataset.deskripsi || '';
            setStatus(link.dataset.status || 'aktif');

            if (modeBanner) {
                modeBanner.textContent = `Mode Edit: ${link.dataset.nama || ''}`;
                modeBanner.classList.remove('hidden');
            }

            courseForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
            namaInput.focus();
        });
    });
}

// Form jadwal batch
const batchForm = document.querySelector('[data-batch-form]');
if (batchForm) {
    const methodInput = batchForm.querySelector('[data-batch-form-method]');
    const idInput = batchForm.querySelector('[data-batch-form-id]');
    const statusInput = batchForm.querySelector('[data-batch-status-input]');
    const modeBanner = document.querySelector('[data-batch-form-mode]');
    const produkInput = batchForm.querySelector('#batch-produk');
    const instrukturInput = batchForm.querySelector('#batch-instruktur');
    const namaInput = batchForm.querySelector('#batch-nama');
    const tglMulaiInput = batchForm.querySelector('#batch-tgl-mulai');
    const tglSelesaiInput = batchForm.querySelector('#batch-tgl-selesai');
    const hariInput = batchForm.querySelector('#batch-hari');
    const jamMulaiInput = batchForm.querySelector('#batch-jam-mulai');
    const jamSelesaiInput = batchForm.querySelector('#batch-jam-selesai');
    const lokasiInput = batchForm.querySelector('#batch-lokasi');
    const kuotaMaxInput = batchForm.querySelector('#batch-kuota-max');
    const kuotaTerisiInput = batchForm.querySelector('#batch-kuota-terisi');
    const statusButtons = batchForm.querySelectorAll('[data-batch-status-btn]');

    // Atur status batch
    const setBatchStatus = (value) => {
        const normalized = ['BUKA', 'PENUH', 'TUTUP'].includes(value) ? value : 'BUKA';
        statusInput.value = normalized;

        // Perbarui tombol status
        statusButtons.forEach((btn) => {
            const code = btn.dataset.batchStatusBtn;
            const active = code === normalized;

            btn.classList.toggle('bg-[#E7F6EC]', code === 'BUKA' && active);
            btn.classList.toggle('text-[#1D7A46]', code === 'BUKA' && active);
            btn.classList.toggle('ring-[#1D7A46]/30', code === 'BUKA' && active);

            btn.classList.toggle('bg-[#FFF3DC]', code === 'PENUH' && active);
            btn.classList.toggle('text-[#A76B07]', code === 'PENUH' && active);
            btn.classList.toggle('ring-[#A76B07]/30', code === 'PENUH' && active);

            btn.classList.toggle('bg-[#FDECEC]', code === 'TUTUP' && active);
            btn.classList.toggle('text-[#B44141]', code === 'TUTUP' && active);
            btn.classList.toggle('ring-[#B44141]/30', code === 'TUTUP' && active);

            btn.classList.toggle('ring-1', active);
            btn.classList.toggle('bg-[#F3F4F6]', !active);
            btn.classList.toggle('text-[#6B7280]', !active);
        });
    };

    // Reset form batch
    const resetBatchForm = () => {
        batchForm.action = batchForm.dataset.storeAction;
        methodInput.value = 'POST';
        idInput.value = '';
        produkInput.value = '';
        instrukturInput.value = '';
        namaInput.value = '';
        tglMulaiInput.value = '';
        tglSelesaiInput.value = '';
        hariInput.value = '';
        jamMulaiInput.value = '';
        jamSelesaiInput.value = '';
        lokasiInput.value = '';
        kuotaMaxInput.value = '20';
        kuotaTerisiInput.value = '0';
        setBatchStatus('BUKA');

        if (modeBanner) {
            modeBanner.textContent = '';
            modeBanner.classList.add('hidden');
        }
    };

    // Klik status batch
    statusButtons.forEach((btn) => {
        // Ganti status aktif
        btn.addEventListener('click', () => setBatchStatus(btn.dataset.batchStatusBtn));
    });

    // Klik tambah batch
    document.querySelector('[data-batch-add-trigger]')?.addEventListener('click', () => {
        resetBatchForm();
        batchForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
        namaInput.focus();
    });

    // Klik reset batch
    batchForm.querySelector('[data-batch-reset]')?.addEventListener('click', () => {
        resetBatchForm();
    });

    // Siapkan tombol edit
    document.querySelectorAll('[data-batch-edit]').forEach((link) => {
        // Isi form batch
        link.addEventListener('click', (event) => {
            event.preventDefault();
            batchForm.action = link.dataset.action;
            methodInput.value = 'PUT';
            idInput.value = link.dataset.id || '';
            produkInput.value = link.dataset.produk || '';
            instrukturInput.value = link.dataset.instruktur || '';
            namaInput.value = link.dataset.namaBatch || '';
            tglMulaiInput.value = link.dataset.tanggalMulai || '';
            tglSelesaiInput.value = link.dataset.tanggalSelesai || '';
            hariInput.value = link.dataset.hari || '';
            jamMulaiInput.value = link.dataset.jamMulai || '';
            jamSelesaiInput.value = link.dataset.jamSelesai || '';
            lokasiInput.value = link.dataset.lokasi || '';
            kuotaMaxInput.value = link.dataset.kuotaMax || '20';
            kuotaTerisiInput.value = link.dataset.kuotaTerisi || '0';
            setBatchStatus(link.dataset.status || 'BUKA');

            if (modeBanner) {
                modeBanner.textContent = `Mode Edit: ${link.dataset.namaBatch || ''}`;
                modeBanner.classList.remove('hidden');
            }

            batchForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
            namaInput.focus();
        });
    });
}
