<?php

$p = $_GET['page']?? 'dashboard';

switch($p){
    case 'dashboard':
        require_once 'dashboard.php';
        break;
    case 'petani':
        require_once 'petani.php';
        break;
    case 'stok_gabah':
        require_once 'stok_gabah.php';
        break;
    case 'stok_beras':
        require_once 'stok_beras.php';
        break;
    case 'permintaan':
        require_once 'permintaan.php';
        break;
    case 'proses_permintaan':
        require_once 'proses_permintaan.php';
        break;
    case 'tambah':
        require_once 'tambah_petani.php';
        break;
    case 'edit':
        require_once 'edit_petani.php';
        break;
    case 'hapus':
        require_once 'hapus_petani.php';
        break;
    case 'tambah_gabah':
        require_once 'tambah_gabah.php';
        break;
    case 'edit_gabah':
        require_once 'edit_gabah.php';
        break;
    case 'hapus_gabah':
        require_once 'hapus_gabah.php';
        break;
    case 'tambah_beras':
        require_once 'tambah_beras.php';   
        break;
    case 'edit_beras':
        require_once 'edit_beras.php';
        break;
    case 'hapus_beras':
        require_once 'hapus_beras.php';
        break;
    default:
        require_once 'dashboard.php';
        break;
}