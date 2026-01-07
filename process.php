<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = htmlspecialchars(trim($_POST['name']));
    $message = htmlspecialchars(trim($_POST['message']));

    $error = "";

    if (strlen($name) < 3) {
        $error .= "Kesalahan: Nama minimal harus 3 karakter.<br>";
    }

    if (strlen($message) < 10) {
        $error .= "Kesalahan: Pesan minimal harus 10 karakter.<br>";
    }

    if (!empty($error)) {
        echo "<div style='padding: 2rem; font-family: sans-serif; color: #000000ff; background-color: #9bdbe4ff; border: 1px solid #c6eaf5ff; border-radius: 10px; margin: 2rem;'>";
        echo "<h3>Pesan Gagal Terkirim</h3>";
        echo "<p>$error</p>";
        echo "<a href='index.php' style='display: inline-block; margin-top: 1rem; color: #0224e7ff; text-decoration: none; font-weight: bold;'>← Kembali ke Form</a>";
        echo "</div>";
    } else {
        echo "<div style='padding: 2rem; font-family: sans-serif; color: #ffffffff; background-color: #a5d2f0ff; border: 1px solid #c3e6cb; border-radius: 10px; margin: 2rem;'>";
        echo "<h3>Berhasil!</h3>";
        echo "<p>Terima kasih <strong>$name</strong>, pesan Anda: <em>\"$message\"</em> telah diterima.</p>";
        echo "<a href='index.php' style='display: inline-block; margin-top: 1rem; color: #afc9ffff; text-decoration: none; font-weight: bold;'>← Kembali ke Beranda</a>";
        echo "</div>";
    }
} else {
    header("Location: index.php");
    exit();
}
?>