<?php
switch ($page) {
    case 'dashboard':
        require_once __DIR__ . '/dashboard.php';
        break;

    case 'studio':
        require_once __DIR__ . '/studio.php';
        break;

    case 'galeri':
        require_once __DIR__ . '/galeri.php';
        break;

    case 'profil':
        require_once __DIR__ . '/profil.php';
        break;

    default:
        require_once __DIR__ . '/dashboard.php';
        break;
}
?>