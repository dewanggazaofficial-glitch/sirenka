<?php
switch ($p) {
    case 'katalog':      require_once 'katalog.php'; break;
    case 'form-booking': require_once 'form-booking.php'; break;
    case 'riwayat':      require_once 'riwayat.php'; break;
    default:             require_once 'index.php'; break;
}