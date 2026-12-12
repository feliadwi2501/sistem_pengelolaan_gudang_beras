<?php
session_start();
if (!isset($_SESSION['id_petugas'])) {
    header('Location: ' . $base . 'index.php');
    exit;
}
