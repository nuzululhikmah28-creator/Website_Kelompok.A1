// =============================================
// SIDEBAR / BURGER MENU
// =============================================
document.addEventListener('DOMContentLoaded', function () {
    const sidebar   = document.getElementById("sidebar");
    const burgerBtn = document.getElementById("burger-btn");
    const closeBtn  = document.getElementById("close-btn");
    const menuLinks = document.querySelectorAll(".sidebar-menu a");

    if (burgerBtn) {
        burgerBtn.addEventListener('click', () => {
            if (sidebar) sidebar.style.width = "260px";
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            if (sidebar) sidebar.style.width = "0";
        });
    }

    menuLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (sidebar) sidebar.style.width = "0";
        });
    });
});

// =============================================
// DATA SOAL KUIS
// =============================================
const daftarSoal = [
    {
        pertanyaan: "Apa manfaat utama olahraga teratur?",
        opsi: ["Membuat malas bergerak", "Menurunkan kemampuan jantung", "Meningkatkan kekuatan tubuh", "Membuat tubuh lemah"],
        jawabanBenar: 2
    },
    {
        pertanyaan: "Nyeri sendi bisa menandakan…",
        opsi: ["Masalah sendi", "Flu biasa", "Gangguan mata", "Keracunan makanan"],
        jawabanBenar: 0
    },
    {
        pertanyaan: "Cedera otot biasanya terjadi karena…",
        opsi: ["Tidur terlalu lama", "Aktivitas berlebihan", "Minum air", "Makan buah"],
        jawabanBenar: 1
    },
    {
        pertanyaan: "Pemanasan sebelum olahraga berfungsi untuk…",
        opsi: ["Meningkatkan risiko cedera", "Mempersiapkan otot", "Membuat lelah", "Mengurangi energi"],
        jawabanBenar: 1
    },
    {
        pertanyaan: "Kurang gerak dapat menyebabkan…",
        opsi: ["Otot makin kuat", "Kesehatan menurun", "Tulang lebih lentur", "Energi bertambah"],
        jawabanBenar: 1
    },
    {
        pertanyaan: "Tulang berfungsi utama sebagai…",
        opsi: ["Penghasil energi", "Penopang tubuh", "Pengatur suhu", "Penghasil darah saja"],
        jawabanBenar: 1
    },
    {
        pertanyaan: "Cedera akut biasanya terjadi secara…",
        opsi: ["Pelan", "Tiba-tiba", "Tidak terasa", "Setiap pagi"],
        jawabanBenar: 1
    }
];

let soalAcak = [];
let skor     = 0;
let soalKe   = 0;

function acakSoal() {
    let shuffled = [...daftarSoal].sort(() => Math.random() - 0.5);
    soalAcak = shuffled.slice(0, 5);
}

function mulaiKuis() {
    acakSoal();
    soalKe = 0;
    skor   = 0;
    tampilkanSoal();
}

function tampilkanSoal() {
    if (soalKe >= soalAcak.length) {
        selesaiKuis();
        return;
    }

    const container = document.getElementById('kuis-container');
    const soal      = soalAcak[soalKe];

    container.innerHTML = `
        <p style="font-weight:bold; margin-bottom:20px;">
            Soal ${soalKe + 1} dari ${soalAcak.length}: ${soal.pertanyaan}
        </p>
        <div id="pilihanContainer" style="display:flex; flex-wrap:wrap; justify-content:center; gap:10px;">
            ${soal.opsi.map((teks, index) => `
                <button class="main-btn" onclick="cekJawaban(${index})" style="width:auto; min-width:200px;">
                    ${teks}
                </button>
            `).join('')}
        </div>
    `;
}

function cekJawaban(index) {
    if (index === soalAcak[soalKe].jawabanBenar) {
        skor++;
    }
    soalKe++;
    tampilkanSoal();
}

function selesaiKuis() {
    // Tampilkan confetti jika skor bagus
    if (skor >= 3) {
        // Load confetti secara dinamis untuk menghindari tracking prevention
        const script = document.createElement('script');
        script.src = 'https://unpkg.com/canvas-confetti@1.6.0/dist/confetti.browser.min.js';
        script.onload = () => {
            confetti({ particleCount: 120, spread: 70, origin: { y: 0.6 } });
        };
        document.head.appendChild(script);
    }

    const container = document.getElementById('kuis-container');
    container.innerHTML = `
        <p style="font-size:1.2rem; font-weight:bold; margin-bottom:15px;">
            🎉 Kuis Selesai! Skor Anda: <span style="color:var(--blue);">${skor}</span> dari ${soalAcak.length}
        </p>
        <form method="POST" action="update_kuis.php">
            <input type="hidden" name="skor" value="${skor}">
            <button type="submit" class="main-btn">Simpan Hasil</button>
        </form>
    `;
}

// =============================================
// MODAL KALKULATOR / SKRINING
// =============================================
function bukaKalkulator(url) {
    document.getElementById("iframe-kalkulator").src = url;
    document.getElementById("modal-skrining").showModal();
}