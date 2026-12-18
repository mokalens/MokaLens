<?php

switch ($page) {
    case 'dashboard':
        require_once __DIR__ . '/dashboard.php';
        break;

    case 'frames':
        require_once __DIR__ . '/frames.php';
        break;

    case 'tambah_frame':
        require_once __DIR__ . '/tambah_frame.php';
        break;

    case 'edit_frame':
        require_once __DIR__ . '/edit_frame.php';
        break;

    case 'hapus_frame':
        require_once __DIR__ . '/hapus_frame.php';
        break;

    case 'users':
        require_once __DIR__ . '/users.php';
        break;

    case 'photos':
        require_once __DIR__ . '/photos.php';
        break;

    default:
        require_once __DIR__ . '/dashboard.php';
        break;
}
?>
