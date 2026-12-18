<?php
switch ($p) {
    case 'dashboard':  require_once 'dashboard.php'; break;
    case 'unit':       require_once 'unit.php'; break;
    case 'form-unit':  require_once 'form-unit.php'; break;
    case 'blokir':     require_once 'blokir.php'; break;
    case 'transaksi':  require_once 'transaksi.php'; break;
    case 'hapus-unit': require_once 'hapus-unit.php'; break;
    case 'hapus-blokir': require_once 'hapus-blokir.php'; break;
    case 'detail-transaksi': require_once 'detail-transaksi.php'; break;
    default:           require_once 'dashboard.php'; break;
}