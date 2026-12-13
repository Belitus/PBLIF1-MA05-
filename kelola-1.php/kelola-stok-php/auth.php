<?php
/**
 * Penjaga Sesi Login.
 * Sertakan file ini di baris paling atas setiap halaman yang wajib login.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
