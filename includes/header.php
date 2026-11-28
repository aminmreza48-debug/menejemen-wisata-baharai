<?php
/**
 * BahariGIS — Public Header Template
 */
require_once __DIR__ . '/../config/db.php';
$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = !empty($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — ' : '' ?>WebGIS Wisata Bahari Pamekasan | Pemetaan Spasial Pesisir Madura</title>
    
    <!-- Meta SEO -->
    <meta name="description" content="Sistem Informasi Geografis Web (WebGIS) Wisata Bahari Kabupaten Pamekasan — Pemetaan persebaran spasial interaktif objek wisata pantai, tebing karang, ekowisata mangrove, dermaga nelayan, dan eduwisata garam di Kabupaten Pamekasan, Madura.">
    <meta name="keywords" content="wisata bahari pamekasan, pantai jumiang, pantai talang siring, pantai batu kerbuy, mangrove lembung, dermaga branta, pantai the legend, eduwisata garam bunder, webgis pamekasan, gis madura">
    <meta name="author" content="Tim Manajemen Web GIS — Wisata Bahari Kabupaten Pamekasan">

    <!-- Bootstrap 5.3 & Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Leaflet CSS 1.9.4 -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

    <!-- Favicon Pantai Jumiang -->
    <link rel="icon" type="image/jpeg" href="assets/img/logo_pantai_jumiang.jpg">

    <!-- Custom Oceanic Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Navbar WebGIS Wisata Bahari Kabupaten Pamekasan -->
<nav class="navbar navbar-expand-lg navbar-bahari sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <img src="assets/img/logo_pantai_jumiang.jpg" alt="Logo WebGIS Wisata Bahari Pamekasan" class="brand-logo-img">
            <div class="d-flex flex-column justify-content-center">
                <span class="brand-title-text lh-1">Bahari<span class="text-ocean-accent">GIS</span> <span class="badge bg-primary text-white rounded-pill px-2 py-1 fs-6 ms-1">Pamekasan</span></span>
                <span class="brand-location-text d-flex align-items-center gap-1 mt-1">
                    <i class="bi bi-geo-alt-fill text-danger"></i> Wisata Bahari Kab. Pamekasan, Madura
                </span>
            </div>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <i class="bi bi-list fs-2 text-ocean-primary"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">
                        <i class="bi bi-house-door me-1"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#sectionPeta">
                        <i class="bi bi-map me-1"></i> Peta Wisata
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'daftar-wisata.php' ? 'active' : '' ?>" href="daftar-wisata.php">
                        <i class="bi bi-compass me-1"></i> Daftar Wisata
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'tentang.php' ? 'active' : '' ?>" href="tentang.php">
                        <i class="bi bi-info-circle me-1"></i> Tentang
                    </a>
                </li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <?php if ($isLoggedIn): ?>
                        <a href="admin/index.php" class="btn btn-nav-admin">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
                        </a>
                    <?php else: ?>
                        <a href="admin/login.php" class="btn btn-nav-admin">
                            <i class="bi bi-lock-fill me-1"></i> Login Admin
                        </a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>
</nav>
