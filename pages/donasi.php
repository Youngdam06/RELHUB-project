<?php
session_start();
require '../koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: login-user.php");
    exit();
}

$id_bencana = isset($_GET['id_bencana']) ? intval($_GET['id_bencana']) : 0;
$method = isset($_GET['method']) ? htmlspecialchars($_GET['method']) : 'gopay';

// Ambil nama bencana dari database berdasarkan id_bencana
$nama_bencana = "Event Tidak Diketahui";
if ($id_bencana > 0) {
    try {
        $stmt = $pdo->prepare("SELECT nama_bencana FROM bencana WHERE id_bencana = :id");
        $stmt->execute(['id' => $id_bencana]);
        $bencana = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($bencana) {
            $nama_bencana = $bencana['nama_bencana'];
        }
    } catch (PDOException $e) {
        // Abaikan atau log error jika diperlukan
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donasi - RELHUB</title>
    <link rel="stylesheet" href="../css/donasi-style.css">
    <style>
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 1000; }
        .modal-content { background: white; padding: 30px; border-radius: 12px; text-align: center; max-width: 400px; }
    </style>
</head>
<body>

<div class="page">
    <div class="donation-card">

        <div class="donation-header">
            <img src="../assets/logo.png" alt="logo">
            <h2 id="paymentTitle">Donasi</h2>
            <p>Masukkan nominal donasi yang ingin Anda berikan.</p>
        </div>

        <div class="donation-info">
            <span>Event</span>
            <strong><?= htmlspecialchars($nama_bencana) ?></strong>
        </div>

        <div class="amount-box">
            <label for="amount">Nominal Donasi</label>
            <input type="text" id="amount" value="Rp 0" readonly>
        </div>

        <div class="quick-amount">
            <button type="button" onclick="addAmount(10000)">10K</button>
            <button type="button" onclick="addAmount(25000)">25K</button>
            <button type="button" onclick="addAmount(50000)">50K</button>
            <button type="button" onclick="addAmount(100000)">100K</button>
        </div>

        <div class="numpad">
            <button type="button" onclick="appendNumber('1')">1</button>
            <button type="button" onclick="appendNumber('2')">2</button>
            <button type="button" onclick="appendNumber('3')">3</button>

            <button type="button" onclick="appendNumber('4')">4</button>
            <button type="button" onclick="appendNumber('5')">5</button>
            <button type="button" onclick="appendNumber('6')">6</button>

            <button type="button" onclick="appendNumber('7')">7</button>
            <button type="button" onclick="appendNumber('8')">8</button>
            <button type="button" onclick="appendNumber('9')">9</button>

            <button type="button" onclick="appendNumber('000')">000</button>
            <button type="button" onclick="appendNumber('0')">0</button>
            <button type="button" onclick="deleteNumber()">←</button>
        </div>

        <button type="button" class="continue-btn" onclick="prosesDonasi()">
            Continue
        </button>

        <p class="note">
            Setelah dilanjutkan, sistem akan mencatat metode pembayaran yang dipilih sebelumnya.
        </p>
    </div>
</div>

<div id="successModal" class="modal">
    <div class="modal-content">
        <div class="success-icon" style="font-size: 40px; color: green; margin-bottom: 10px;">✓</div>
        <h2>Donasi Berhasil</h2>
        <p>
            Terima kasih telah berdonasi melalui RELHUB.<br>
            Bantuan Anda akan sangat berarti bagi mereka yang membutuhkan.
        </p>
        <button type="button" onclick="closeModal()" style="margin-top: 15px; padding: 10px 20px; cursor: pointer;">
            Kembali ke Dashboard
        </button>
    </div>
</div>

<script>
    // Ambil data dari parameter URL menggunakan PHP bawaan agar sinkron
    const idBencana = "<?= $id_bencana ?>";
    const currentMethod = "<?= $method ?>";

    const titleMap = {
        gopay: "Donasi melalui GoPay",
        dana: "Donasi melalui DANA",
        ovo: "Donasi melalui OVO",
        bca: "Transfer Bank BCA",
        bri: "Transfer Bank BRI",
        bni: "Transfer Bank BNI",
        indomaret: "Pembayaran Indomaret",
        alfamart: "Pembayaran Alfamart",
        alfamidi: "Pembayaran Alfamidi"
    };

    document.getElementById("paymentTitle").innerText = titleMap[currentMethod] || "Donasi";

    let amountValue = "";

    function formatAmount(raw) {
        const number = raw ? Number(raw) : 0;
        return "Rp " + number.toLocaleString("id-ID");
    }

    function updateDisplay() {
        document.getElementById("amount").value = formatAmount(amountValue);
    }

    function appendNumber(num) {
        amountValue += num;
        amountValue = amountValue.replace(/^0+/, "");
        updateDisplay();
    }

    function deleteNumber() {
        amountValue = amountValue.slice(0, -1);
        updateDisplay();
    }

    function addAmount(value) {
        amountValue = String(value);
        updateDisplay();
    }

    // LOGIKA BARU: Kirim data donasi ke server menggunakan fetch API (AJAX)
    function prosesDonasi() {
        const nominal = parseInt(amountValue);

        if (isNaN(nominal) || nominal <= 0) {
            alert("Silakan masukkan nominal donasi yang valid!");
            return;
        }

        // Siapkan data untuk dikirim
        const formData = new FormData();
        formData.append('id_bencana', idBencana);
        formData.append('nominal', nominal);
        formData.append('metode_bayar', currentMethod);

        // Tembak data ke file backend handler
        fetch('../model/proses-donasi.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById("successModal").style.display = "flex";
            } else {
                alert("Gagal memproses donasi: " + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert("Terjadi kesalahan koneksi sistem.");
        });
    }

    function closeModal() {
        window.location.href = "dashboard-user.php";
    }

    updateDisplay();
</script>

</body>
</html>