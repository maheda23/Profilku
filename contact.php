<?php include 'header.php'; ?>
<div class="container">
    <h1>Hubungi Saya</h1>
    
    <form method="post">
        <input type="text" name="nama" placeholder="wawang maheda" required>
        <input type="email" name="email" placeholder="wawangmaheda@gmail.com" required>
        <textarea name="pesan" placeholder="Pesan Anda" required></textarea>
        <button type="submit" class="btn">Kirim</button>
    </form>

</div>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "<script>alert('Pesan berhasil dikirim!');</script>";
}
?>

<?php include 'footer.php'; ?>
