// Form Validation & Interactivity
document.addEventListener('DOMContentLoaded', function() {
    // Form Pengaduan Validation
    const pengaduanForm = document.getElementById('pengaduanForm');
    if (pengaduanForm) {
        pengaduanForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const deskripsi = document.getElementById('deskripsi');
            if (deskripsi.value.length < 50) {
                alert('Deskripsi pengaduan minimal 50 karakter');
                deskripsi.focus();
                return;
            }
            
            // Simulate form submission
            alert('Pengaduan berhasil dikirim! Anda akan menerima kode tracking via email.');
            this.reset();
        });
    }

    // Cek Status Form
    const statusForm = document.getElementById('statusForm');
    if (statusForm) {
        statusForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const kodeTracking = document.getElementById('kode_tracking').value;
            
            // Simulate API call
            const mockData = {
                'TRK001': {
                    kode: 'TRK001',
                    tanggal: '15 Jan 2024',
                    judul: 'Jalan Rusak di JL Merdeka',
                    status: 'dalam_proses',
                    tindakan: 'Tim sudah dikirim ke lokasi untuk verifikasi dan perbaikan'
                },
                'TRK002': {
                    kode: 'TRK002',
                    tanggal: '10 Jan 2024',
                    judul: 'Lampu Jalan Mati',
                    status: 'selesai',
                    tindakan: 'Lampu jalan sudah diperbaiki dan berfungsi normal'
                }
            };
            
            const data = mockData[kodeTracking];
            if (data) {
                displayStatus(data);
            } else {
                alert('Kode tracking tidak ditemukan. Silakan cek kembali.');
            }
        });
    }

    function displayStatus(data) {
        document.getElementById('trackingCode').textContent = data.kode;
        document.getElementById('tanggalPengaduan').textContent = data.tanggal;
        document.getElementById('judulPengaduan').textContent = data.judul;
        
        const statusBadge = document.getElementById('statusBadge');
        const tindakanSection = document.getElementById('tindakanSection');
        const tindakanPengaduan = document.getElementById('tindakanPengaduan');
        
        // Set status badge
        statusBadge.className = 'badge ';
        switch(data.status) {
            case 'belum_ditangani':
                statusBadge.classList.add('bg-secondary');
                statusBadge.textContent = 'Belum Ditangani';
                tindakanSection.style.display = 'none';
                break;
            case 'dalam_proses':
                statusBadge.classList.add('bg-warning');
                statusBadge.textContent = 'Dalam Proses';
                tindakanSection.style.display = 'block';
                tindakanPengaduan.textContent = data.tindakan;
                break;
            case 'selesai':
                statusBadge.classList.add('bg-success');
                statusBadge.textContent = 'Selesai Ditangani';
                tindakanSection.style.display = 'block';
                tindakanPengaduan.textContent = data.tindakan;
                break;
        }
        
        document.getElementById('hasilStatus').style.display = 'block';
    }

    // Character counter for description
    const deskripsi = document.getElementById('deskripsi');
    if (deskripsi) {
        deskripsi.addEventListener('input', function() {
            const count = this.value.length;
            const minLength = 50;
            
            if (count < minLength) {
                this.style.borderColor = '#dc3545';
            } else {
                this.style.borderColor = '#28a745';
            }
        });
    }
});