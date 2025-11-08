<?php

/**
 * Redirect ke URL lain dan hentikan eksekusi script.
 *
 * @param string $url URL tujuan redirect
 * @return void
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Fungsi untuk menyimpan dan menampilkan flash message (pesan sementara).
 *
 * @param string|null $key   Kunci pesan
 * @param mixed|null  $value Nilai pesan (opsional)
 * @return string|null        Pesan yang tersimpan (saat diambil)
 */
function flash(?string $key = null, $value = null): ?string
{
    if (!session_id()) {
        session_start();
    }

    // Simpan flash message
    if ($key !== null && $value !== null) {
        $_SESSION['flash'][$key] = $value;
        return null;
    }

    // Ambil dan hapus flash message
    if ($key !== null && isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }

    return null;
}
