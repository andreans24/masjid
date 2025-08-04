document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll('.slider-item');
    let currentIndex = 0;

    function showNextSlide() {
        // Menghapus class 'active' dari gambar sebelumnya
        slides[currentIndex].classList.remove('active');
        
        // Menentukan index gambar berikutnya
        currentIndex = (currentIndex + 1) % slides.length;
        
        // Menambahkan class 'active' pada gambar berikutnya
        slides[currentIndex].classList.add('active');
    }

    // Menampilkan gambar pertama
    slides[currentIndex].classList.add('active');

    // Mengganti gambar setiap 3 detik
    setInterval(showNextSlide, 9000);
});



// Clock
function updateClock() {
    const jamElement = document.querySelector('.jam'); // Menangkap elemen dengan class 'jam'
    
    // Membuat objek Date untuk mendapatkan waktu saat ini
    const now = new Date();
    
    // Mendapatkan jam, menit, dan detik
    let hours = now.getHours();
    let minutes = now.getMinutes();
    let seconds = now.getSeconds();
    
    // Menambahkan angka nol di depan jika jam, menit, atau detik kurang dari 10
    hours = hours < 10 ? '0' + hours : hours;
    minutes = minutes < 10 ? '0' + minutes : minutes;
    seconds = seconds < 10 ? '0' + seconds : seconds;
    
    // Menampilkan jam dalam format HH:MM:SS
    const timeString = `${hours}:${minutes}:${seconds}`;
    
    // Mengupdate konten elemen 'jam' dengan waktu yang baru
    jamElement.textContent = timeString;
}

// Memperbarui jam setiap detik
setInterval(updateClock, 1000);

// Panggil fungsi untuk langsung menampilkan jam saat ini
updateClock();


// Tanggal
function updateTanggal() {
    const tanggalElement = document.getElementById('tanggal-text'); // Mengakses elemen dengan ID 'tanggal'

    // Membuat objek Date untuk mendapatkan tanggal saat ini
    const now = new Date();

    // Array nama bulan
    const bulanArray = [
        "Januari", "Februari", "Maret", "April", "Mei", "Juni",
        "Juli", "Agustus", "September", "Oktober", "November", "Desember"
    ];

    // Mendapatkan hari, bulan, dan tahun
    const hari = now.getDate();
    const bulan = bulanArray[now.getMonth()]; // Mengambil nama bulan dari array
    const tahun = now.getFullYear();
    
    // Mendapatkan nama hari
    const hariArray = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
    const namaHari = hariArray[now.getDay()];

    // Membentuk tanggal dengan format "Hari, Tanggal Bulan Tahun"
    const tanggalString = `${namaHari}, ${hari} ${bulan} ${tahun}`;
    
    // Mengupdate elemen tanggal dengan tanggal yang baru
    tanggalElement.textContent = tanggalString;
}

// Panggil fungsi untuk langsung menampilkan tanggal saat ini
updateTanggal();

function goToSettings() {
    window.location.href = 'halaman_pengaturan.html'; // Ganti dengan URL yang sesuai
}