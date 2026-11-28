/**
 * BahariGIS — Admin Script (CRUD Wisata, Kategori, Fasilitas, Leaflet Coordinate Picker)
 * Menangani kebutuhan KF-07, KF-08, KF-09, KF-10, BR-01 s/d BR-15
 */

document.addEventListener('DOMContentLoaded', function () {
    let pickerMap = null;
    let pickerMarker = null;

    // 1. Inisialisasi Peta Picker Koordinat untuk Tambah/Edit Wisata (KF-08)
    function initPickerMap() {
        const pickerContainer = document.getElementById('mapPicker');
        if (!pickerContainer || pickerMap) return;

        // Default center Kabupaten Pamekasan Madura Jawa Timur
        pickerMap = L.map('mapPicker').setView([-7.1550, 113.5200], 11);

        const satPicker = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; Citra Satelit Google'
        }).addTo(pickerMap);

        const osmPicker = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        });

        L.control.layers({
            "Satelit": satPicker,
            "Peta Jalan": osmPicker
        }, null, { position: 'topright' }).addTo(pickerMap);

        // Marker draggable untuk memilih koordinat
        pickerMarker = L.marker([-7.2335, 113.5492], {
            draggable: true
        }).addTo(pickerMap);

        // Event saat marker digeser
        pickerMarker.on('dragend', function (e) {
            const pos = e.target.getLatLng();
            updateCoordinateInputs(pos.lat, pos.lng);
        });

        // Event saat peta diklik
        pickerMap.on('click', function (e) {
            pickerMarker.setLatLng(e.latlng);
            updateCoordinateInputs(e.latlng.lat, e.latlng.lng);
        });
    }

    function updateCoordinateInputs(lat, lng) {
        const latInput = document.getElementById('inputLatitude');
        const lngInput = document.getElementById('inputLongitude');
        if (latInput) latInput.value = lat.toFixed(7);
        if (lngInput) lngInput.value = lng.toFixed(7);
    }

    // Refresh ukuran peta saat modal dibuka
    const modalWisata = document.getElementById('modalFormWisata');
    if (modalWisata) {
        modalWisata.addEventListener('shown.bs.modal', function () {
            if (!pickerMap) {
                initPickerMap();
            } else {
                pickerMap.invalidateSize();
            }

            // Jika koordinat sudah terisi, posisikan marker ke koordinat tersebut
            const latVal = parseFloat(document.getElementById('inputLatitude').value);
            const lngVal = parseFloat(document.getElementById('inputLongitude').value);
            if (!isNaN(latVal) && !isNaN(lngVal)) {
                pickerMarker.setLatLng([latVal, lngVal]);
                pickerMap.setView([latVal, lngVal], 11);
            }
        });
    }

    // Sinkronisasi manual saat user ketik lat/lng
    const latIn = document.getElementById('inputLatitude');
    const lngIn = document.getElementById('inputLongitude');
    function syncInputsToMap() {
        if (!pickerMap || !pickerMarker) return;
        const latVal = parseFloat(latIn.value);
        const lngVal = parseFloat(lngIn.value);
        if (!isNaN(latVal) && !isNaN(lngVal) && latVal >= -90 && latVal <= 90 && lngVal >= -180 && lngVal <= 180) {
            pickerMarker.setLatLng([latVal, lngVal]);
            pickerMap.setView([latVal, lngVal], 12);
        }
    }
    if (latIn) latIn.addEventListener('change', syncInputsToMap);
    if (lngIn) lngIn.addEventListener('change', syncInputsToMap);

    // Auto-center peta picker saat wilayah dipilih di form
    const selWilayahEl = document.getElementById('selectWilayah');
    if (selWilayahEl) {
        selWilayahEl.addEventListener('change', function () {
            if (!pickerMap || !pickerMarker) return;
            const val = this.value;
            let targetLat = -7.2335, targetLng = 113.5492, zoomLevel = 13;
            if (val === 'Pantura') {
                targetLat = -6.90057; targetLng = 113.59951; zoomLevel = 14;
            } else if (val === 'Pesisir Timur') {
                targetLat = -7.13841; targetLng = 113.58941; zoomLevel = 13;
            } else {
                targetLat = -7.23352; targetLng = 113.54927; zoomLevel = 13;
            }
            pickerMarker.setLatLng([targetLat, targetLng]);
            pickerMap.setView([targetLat, targetLng], zoomLevel);
            updateCoordinateInputs(targetLat, targetLng);
        });
    }

    // 2. FORM TAMBAH / EDIT WISATA (KF-08)
    const formWisata = document.getElementById('formWisata');
    if (formWisata) {
        formWisata.addEventListener('submit', function (e) {
            e.preventDefault();

            const submitBtn = formWisata.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';

            const formData = new FormData(formWisata);

            fetch('../api/wisata.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;

                if (res.status) {
                    alert('Sukses: ' + res.message);
                    location.reload();
                } else {
                    alert('Validasi Gagal: ' + res.message);
                }
            })
            .catch(err => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                alert('Terjadi kesalahan jaringan: ' + err.message);
            });
        });
    }

    // 3. EDIT WISATA (Populate Form Modal)
    window.editWisata = function (id) {
        fetch('../api/wisata.php?id=' + id)
            .then(res => res.json())
            .then(res => {
                if (!res.status) {
                    alert('Gagal mengambil data wisata: ' + res.message);
                    return;
                }

                const w = res.data;
                document.getElementById('modalWisataTitle').textContent = 'Edit Data Wisata Bahari';
                document.getElementById('inputWisataAction').value = 'update';
                document.getElementById('inputIdWisata').value = w.id_wisata;
                document.getElementById('inputNamaWisata').value = w.nama_wisata;
                const selWil = document.getElementById('selectWilayah');
                if (selWil) selWil.value = w.wilayah || 'Pesisir Selatan';
                document.getElementById('selectKategori').value = w.id_kategori;
                document.getElementById('inputAlamat').value = w.alamat;
                document.getElementById('inputDeskripsi').value = w.deskripsi;
                document.getElementById('inputLatitude').value = w.latitude;
                document.getElementById('inputLongitude').value = w.longitude;
                document.getElementById('inputHargaTiket').value = w.harga_tiket;
                document.getElementById('inputJamOperasional').value = w.jam_operasional;
                document.getElementById('selectStatus').value = w.status;

                // Centang fasilitas terkait
                document.querySelectorAll('.check-fasilitas').forEach(cb => {
                    cb.checked = false;
                });
                if (w.fasilitas && w.fasilitas.length > 0) {
                    w.fasilitas.forEach(f => {
                        const cb = document.querySelector(`.check-fasilitas[value="${f.id_fasilitas}"]`);
                        if (cb) cb.checked = true;
                    });
                }

                // Tampilkan Galeri Foto yang ada
                const photoContainer = document.getElementById('existingPhotosContainer');
                if (photoContainer) {
                    if (w.foto && w.foto.length > 0) {
                        let photoHtml = '<div class="row g-2">';
                        w.foto.forEach(photo => {
                            photoHtml += `
                                <div class="col-4 col-md-3 position-relative">
                                    <div class="card p-1 border">
                                        <img src="${photo.nama_file}" class="card-img-top rounded" style="height: 70px; object-fit: cover;" alt="Foto">
                                        <button type="button" onclick="window.deletePhoto(${photo.id_foto})" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 py-0 px-1" title="Hapus foto ini">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    </div>
                                </div>
                            `;
                        });
                        photoHtml += '</div>';
                        photoContainer.innerHTML = photoHtml;
                    } else {
                        photoContainer.innerHTML = '<small class="text-muted">Belum ada foto tambahan.</small>';
                    }
                }

                const modal = new bootstrap.Modal(document.getElementById('modalFormWisata'));
                modal.show();
            })
            .catch(err => {
                alert('Kesalahan saat memuat data: ' + err.message);
            });
    };

    // 4. RESET FORM TAMBAH WISATA
    window.openAddWisataModal = function () {
        document.getElementById('modalWisataTitle').textContent = 'Tambah Wisata Bahari Baru';
        document.getElementById('inputWisataAction').value = 'create';
        document.getElementById('inputIdWisata').value = '';
        const selWil = document.getElementById('selectWilayah');
        if (selWil) selWil.value = 'Pesisir Selatan';
        formWisata.reset();

        document.querySelectorAll('.check-fasilitas').forEach(cb => cb.checked = false);
        const photoContainer = document.getElementById('existingPhotosContainer');
        if (photoContainer) photoContainer.innerHTML = '<small class="text-muted">Foto baru akan disimpan saat submit.</small>';

        const modal = new bootstrap.Modal(document.getElementById('modalFormWisata'));
        modal.show();
    };

    // 5. HAPUS WISATA (KF-08, BR-12)
    window.deleteWisata = function (id, nama) {
        if (!confirm(`Apakah Anda yakin ingin menghapus data wisata "${nama}"?\n\nSemua relasi fasilitas dan foto terkait akan dihapus secara otomatis (BR-12).`)) {
            return;
        }

        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('id_wisata', id);

        fetch('../api/wisata.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(res => {
            if (res.status) {
                alert('Sukses: ' + res.message);
                location.reload();
            } else {
                alert('Gagal: ' + res.message);
            }
        })
        .catch(err => {
            alert('Kesalahan jaringan: ' + err.message);
        });
    };

    // 6. HAPUS FOTO TUNGGAL (KF-10)
    window.deletePhoto = function (id_foto) {
        if (!confirm('Hapus foto ini dari destinasi?')) return;

        const formData = new FormData();
        formData.append('action', 'delete_photo');
        formData.append('id_foto', id_foto);

        fetch('../api/wisata.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(res => {
            if (res.status) {
                alert(res.message);
                // Refresh modal data
                const currentId = document.getElementById('inputIdWisata').value;
                if (currentId) window.editWisata(currentId);
            } else {
                alert(res.message);
            }
        });
    };

    // 7. CRUD KATEGORI WISATA
    const formKategori = document.getElementById('formKategori');
    if (formKategori) {
        formKategori.addEventListener('submit', function (e) {
            e.preventDefault();
            const btnSubmit = document.getElementById('btnSubmitKategori');
            const btnText = document.getElementById('btnSubmitKategoriText');
            const btnSpinner = document.getElementById('btnSubmitKategoriSpinner');

            if (btnSubmit) btnSubmit.disabled = true;
            if (btnSpinner) btnSpinner.classList.remove('d-none');

            const formData = new FormData(formKategori);

            fetch('../api/kategori.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                if (btnSubmit) btnSubmit.disabled = false;
                if (btnSpinner) btnSpinner.classList.add('d-none');

                if (res.status) {
                    alert('Sukses: ' + res.message);
                    location.reload();
                } else {
                    alert('Gagal: ' + res.message);
                }
            })
            .catch(err => {
                if (btnSubmit) btnSubmit.disabled = false;
                if (btnSpinner) btnSpinner.classList.add('d-none');
                alert('Terjadi kesalahan jaringan: ' + err.message);
            });
        });
    }

    // Modal Form Kategori (Tambah & Edit)
    window.openAddKategoriModal = function () {
        const modalEl = document.getElementById('modalFormKategori');
        if (!modalEl) return;

        const actionInput = document.getElementById('inputKategoriAction');
        const idInput = document.getElementById('inputIdKategori');
        const namaInput = document.getElementById('inputNamaKategori');
        const deskripsiInput = document.getElementById('inputDeskripsiKategori');
        const titleEl = document.getElementById('modalKategoriTitle');

        if (actionInput) actionInput.value = 'create';
        if (idInput) idInput.value = '';
        if (namaInput) namaInput.value = '';
        if (deskripsiInput) deskripsiInput.value = '';
        if (titleEl) titleEl.innerHTML = '<i class="bi bi-tags-fill text-warning me-1"></i> Tambah Kategori Baru';

        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show();
        setTimeout(() => { if (namaInput) namaInput.focus(); }, 350);
    };

    window.editKategori = function (id, nama, deskripsi) {
        const modalEl = document.getElementById('modalFormKategori');
        if (!modalEl) return;

        const actionInput = document.getElementById('inputKategoriAction');
        const idInput = document.getElementById('inputIdKategori');
        const namaInput = document.getElementById('inputNamaKategori');
        const deskripsiInput = document.getElementById('inputDeskripsiKategori');
        const titleEl = document.getElementById('modalKategoriTitle');

        if (actionInput) actionInput.value = 'update';
        if (idInput) idInput.value = id;
        if (namaInput) namaInput.value = nama;
        if (deskripsiInput) deskripsiInput.value = deskripsi;
        if (titleEl) titleEl.innerHTML = '<i class="bi bi-pencil-square text-warning me-1"></i> Edit Kategori Wisata';

        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show();
        setTimeout(() => { if (namaInput) namaInput.focus(); }, 350);
    };

    // Modal Konfirmasi Hapus Kategori (Mendukung Pengalihan Wisata Berelasi)
    window.openDeleteKategoriModal = function (id, nama, totalWisata = 0) {
        const modalEl = document.getElementById('modalDeleteKategori');
        if (!modalEl) {
            // Fallback konfirmasi standar
            window.deleteKategori(id, nama);
            return;
        }

        const idInput = document.getElementById('deleteKategoriId');
        const simpleMsg = document.getElementById('deleteSimpleMessage');
        const reassignMsg = document.getElementById('deleteReassignMessage');
        const namaSimple = document.getElementById('deleteKategoriNama');
        const namaUsed = document.getElementById('deleteKategoriNamaUsed');
        const countUsed = document.getElementById('deleteKategoriUsedCount');
        const selectReassign = document.getElementById('deleteSelectReassign');

        if (idInput) idInput.value = id;

        if (totalWisata > 0) {
            if (simpleMsg) simpleMsg.classList.add('d-none');
            if (reassignMsg) reassignMsg.classList.remove('d-none');
            if (namaUsed) namaUsed.textContent = nama;
            if (countUsed) countUsed.textContent = totalWisata;
            if (selectReassign) {
                selectReassign.required = true;
                selectReassign.value = '';
                // Sembunyikan kategori yang sedang dihapus dari pilihan target
                document.querySelectorAll('.reassign-opt').forEach(opt => {
                    const optId = parseInt(opt.getAttribute('data-kat-id'));
                    if (optId === id) {
                        opt.style.display = 'none';
                        opt.disabled = true;
                    } else {
                        opt.style.display = '';
                        opt.disabled = false;
                    }
                });
            }
        } else {
            if (simpleMsg) simpleMsg.classList.remove('d-none');
            if (reassignMsg) reassignMsg.classList.add('d-none');
            if (namaSimple) namaSimple.textContent = nama;
            if (selectReassign) {
                selectReassign.required = false;
                selectReassign.value = '';
            }
        }

        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show();
    };

    // Handler Form Hapus Kategori
    const formDeleteKategori = document.getElementById('formDeleteKategori');
    if (formDeleteKategori) {
        formDeleteKategori.addEventListener('submit', function (e) {
            e.preventDefault();
            const btnSubmit = document.getElementById('btnConfirmDeleteKategori');
            const btnSpinner = document.getElementById('btnDeleteKategoriSpinner');

            if (btnSubmit) btnSubmit.disabled = true;
            if (btnSpinner) btnSpinner.classList.remove('d-none');

            const formData = new FormData(formDeleteKategori);

            fetch('../api/kategori.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                if (btnSubmit) btnSubmit.disabled = false;
                if (btnSpinner) btnSpinner.classList.add('d-none');

                if (res.status) {
                    alert('Sukses: ' + res.message);
                    location.reload();
                } else {
                    alert('Gagal: ' + res.message);
                }
            })
            .catch(err => {
                if (btnSubmit) btnSubmit.disabled = false;
                if (btnSpinner) btnSpinner.classList.add('d-none');
                alert('Terjadi kesalahan jaringan: ' + err.message);
            });
        });
    }

    // Fungsi Hapus Standar (Backward-Compatible)
    window.deleteKategori = function (id, nama) {
        if (!confirm(`Hapus kategori "${nama}"?`)) return;

        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('id_kategori', id);

        fetch('../api/kategori.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(res => {
            if (res.status) {
                alert('Sukses: ' + res.message);
                location.reload();
            } else {
                alert('Gagal: ' + res.message);
            }
        })
        .catch(err => {
            alert('Terjadi kesalahan jaringan: ' + err.message);
        });
    };

    // 7.1 Quick Tambah Kategori dari Halaman Kelola Wisata
    let targetSelectKategoriId = 'selectKategori';
    window.openQuickAddKategoriModal = function (targetSelectId = 'selectKategori') {
        targetSelectKategoriId = targetSelectId;
        const modalEl = document.getElementById('modalQuickAddKategori');
        if (!modalEl) return;

        const form = document.getElementById('formQuickAddKategori');
        if (form) form.reset();

        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show();
        setTimeout(() => {
            const input = document.getElementById('quickNamaKategori');
            if (input) input.focus();
        }, 350);
    };

    const formQuickAddKategori = document.getElementById('formQuickAddKategori');
    if (formQuickAddKategori) {
        formQuickAddKategori.addEventListener('submit', function (e) {
            e.preventDefault();
            const btnSubmit = document.getElementById('btnQuickSubmitKategori');
            const btnSpinner = document.getElementById('btnQuickSubmitKategoriSpinner');

            if (btnSubmit) btnSubmit.disabled = true;
            if (btnSpinner) btnSpinner.classList.remove('d-none');

            const formData = new FormData(formQuickAddKategori);

            fetch('../api/kategori.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                if (btnSubmit) btnSubmit.disabled = false;
                if (btnSpinner) btnSpinner.classList.add('d-none');

                if (res.status && res.data) {
                    const newKat = res.data;
                    const selectEl = document.getElementById(targetSelectKategoriId);
                    if (selectEl) {
                        const newOption = new Option(newKat.nama_kategori, newKat.id_kategori, true, true);
                        selectEl.add(newOption);
                    }

                    // Tutup modal quick add
                    const modalEl = document.getElementById('modalQuickAddKategori');
                    if (modalEl) {
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
                    }

                    alert(`Sukses: Kategori "${newKat.nama_kategori}" berhasil ditambahkan dan langsung dipilih!`);
                } else {
                    alert('Gagal: ' + res.message);
                }
            })
            .catch(err => {
                if (btnSubmit) btnSubmit.disabled = false;
                if (btnSpinner) btnSpinner.classList.add('d-none');
                alert('Terjadi kesalahan jaringan: ' + err.message);
            });
        });
    }

    // 8. CRUD FASILITAS WISATA
    const formFasilitas = document.getElementById('formFasilitas');
    if (formFasilitas) {
        formFasilitas.addEventListener('submit', function (e) {
            e.preventDefault();
            const btnSubmit = document.getElementById('btnSubmitFasilitas');
            const btnSpinner = document.getElementById('btnSubmitFasilitasSpinner');

            if (btnSubmit) btnSubmit.disabled = true;
            if (btnSpinner) btnSpinner.classList.remove('d-none');

            const formData = new FormData(formFasilitas);

            fetch('../api/fasilitas.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                if (btnSubmit) btnSubmit.disabled = false;
                if (btnSpinner) btnSpinner.classList.add('d-none');

                if (res.status) {
                    alert('Sukses: ' + res.message);
                    location.reload();
                } else {
                    alert('Gagal: ' + res.message);
                }
            })
            .catch(err => {
                if (btnSubmit) btnSubmit.disabled = false;
                if (btnSpinner) btnSpinner.classList.add('d-none');
                alert('Terjadi kesalahan jaringan: ' + err.message);
            });
        });
    }

    window.editFasilitas = function (id, nama, deskripsi) {
        const modalEl = document.getElementById('modalFormFasilitas');
        if (!modalEl) return;

        const actionInput = document.getElementById('inputFasilitasAction');
        const idInput = document.getElementById('inputIdFasilitas');
        const namaInput = document.getElementById('inputNamaFasilitas');
        const deskripsiInput = document.getElementById('inputDeskripsiFasilitas');
        const titleEl = document.getElementById('modalFasilitasTitle');

        if (actionInput) actionInput.value = 'update';
        if (idInput) idInput.value = id;
        if (namaInput) namaInput.value = nama;
        if (deskripsiInput) deskripsiInput.value = deskripsi;
        if (titleEl) titleEl.innerHTML = '<i class="bi bi-pencil-square text-warning me-1"></i> Edit Fasilitas';

        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show();
        setTimeout(() => { if (namaInput) namaInput.focus(); }, 350);
    };

    window.openAddFasilitasModal = function () {
        const modalEl = document.getElementById('modalFormFasilitas');
        if (!modalEl) return;

        const actionInput = document.getElementById('inputFasilitasAction');
        const idInput = document.getElementById('inputIdFasilitas');
        const namaInput = document.getElementById('inputNamaFasilitas');
        const deskripsiInput = document.getElementById('inputDeskripsiFasilitas');
        const titleEl = document.getElementById('modalFasilitasTitle');

        if (actionInput) actionInput.value = 'create';
        if (idInput) idInput.value = '';
        if (namaInput) namaInput.value = '';
        if (deskripsiInput) deskripsiInput.value = '';
        if (titleEl) titleEl.innerHTML = '<i class="bi bi-box-seam text-warning me-1"></i> Tambah Fasilitas Baru';

        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show();
        setTimeout(() => { if (namaInput) namaInput.focus(); }, 350);
    };

    window.openDeleteFasilitasModal = function (id, nama, totalWisata = 0) {
        const modalEl = document.getElementById('modalDeleteFasilitas');
        if (!modalEl) {
            window.deleteFasilitas(id, nama);
            return;
        }

        const idInput = document.getElementById('deleteFasilitasId');
        const namaEl = document.getElementById('deleteFasilitasNama');
        const alertRel = document.getElementById('deleteFasilitasRelasiAlert');

        if (idInput) idInput.value = id;
        if (namaEl) namaEl.textContent = nama;
        if (alertRel) {
            if (totalWisata > 0) {
                alertRel.innerHTML = `<i class="bi bi-exclamation-circle me-1"></i> Fasilitas ini tertaut pada <strong>${totalWisata} objek wisata</strong>. Menghapusnya akan otomatis melepaskan tautan relasi tersebut.`;
            } else {
                alertRel.innerHTML = `<i class="bi bi-info-circle me-1"></i> Fasilitas ini belum ditautkan ke objek wisata manapun dan aman dihapus.`;
            }
        }

        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show();
    };

    const formDeleteFasilitas = document.getElementById('formDeleteFasilitas');
    if (formDeleteFasilitas) {
        formDeleteFasilitas.addEventListener('submit', function (e) {
            e.preventDefault();
            const btnSubmit = document.getElementById('btnConfirmDeleteFasilitas');
            const btnSpinner = document.getElementById('btnDeleteFasilitasSpinner');

            if (btnSubmit) btnSubmit.disabled = true;
            if (btnSpinner) btnSpinner.classList.remove('d-none');

            const formData = new FormData(formDeleteFasilitas);

            fetch('../api/fasilitas.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                if (btnSubmit) btnSubmit.disabled = false;
                if (btnSpinner) btnSpinner.classList.add('d-none');

                if (res.status) {
                    alert('Sukses: ' + res.message);
                    location.reload();
                } else {
                    alert('Gagal: ' + res.message);
                }
            })
            .catch(err => {
                if (btnSubmit) btnSubmit.disabled = false;
                if (btnSpinner) btnSpinner.classList.add('d-none');
                alert('Terjadi kesalahan jaringan: ' + err.message);
            });
        });
    }

    window.deleteFasilitas = function (id, nama) {
        if (!confirm(`Hapus fasilitas "${nama}"?`)) return;

        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('id_fasilitas', id);

        fetch('../api/fasilitas.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(res => {
            if (res.status) {
                alert('Sukses: ' + res.message);
                location.reload();
            } else {
                alert('Gagal: ' + res.message);
            }
        })
        .catch(err => {
            alert('Terjadi kesalahan jaringan: ' + err.message);
        });
    };

    // 9. LOGOUT HANDLER
    const btnLogout = document.getElementById('btnLogout');
    if (btnLogout) {
        btnLogout.addEventListener('click', function (e) {
            e.preventDefault();
            if (!confirm('Apakah Anda ingin keluar dari akun admin?')) return;

            fetch('../api/auth.php?action=logout', { method: 'POST' })
                .then(res => res.json())
                .then(res => {
                    alert(res.message);
                    window.location.href = '../index.php';
                });
        });
    }
});
