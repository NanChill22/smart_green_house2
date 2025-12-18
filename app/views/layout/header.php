<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Smart Green House' ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
        }
        .sidebar {
            width: 220px;
            min-height: 100vh;
            background-color: #f8f9fa;
            border-right: 1px solid #dee2e6;
        }
        .sidebar .nav-link {
            color: #333;
        }
        .sidebar .nav-link.active {
            background-color: #198754;
            color: #fff;
        }
        .content-wrapper {
            margin-left: 220px;
        }
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -220px;
                transition: 0.3s;
                z-index: 1050;
            }
            .sidebar.show {
                left: 0;
            }
            .content-wrapper {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <aside class="sidebar p-3" id="sidebar">
        <h6 class="mb-4">
            <i class="bi bi-house-heart-fill"></i> Smart Green House
        </h6>

        <?php if (isset($_SESSION['user_id'])): ?>
            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>dashboard"
                       class="nav-link <?= ($title === 'Dashboard') ? 'active' : '' ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>

                <?php if ($_SESSION['user_role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>dashboard/kontrolsensor"
                           class="nav-link <?= ($title === 'Kontrol Manual') ? 'active' : '' ?>">
                            <i class="bi bi-toggles"></i> Kontrol Manual
                        </a>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>dashboard/laporanharian"
                       class="nav-link <?= ($title === 'Laporan Harian') ? 'active' : '' ?>">
                        <i class="bi bi-calendar-check"></i> Laporan Harian
                    </a>
                </li>


            </ul>
        <?php endif; ?>
    </aside>

    <!-- CONTENT -->
    <div class="content-wrapper flex-grow-1">

        <!-- NAVBAR -->
        <nav class="navbar navbar-light bg-light border-bottom px-3">
            <button class="btn btn-outline-success d-md-none" id="toggleSidebar">
                <i class="bi bi-list"></i>
            </button>

            <div class="ms-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
                            <?= htmlspecialchars($_SESSION['user_nama']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>dashboard/profile">Ubah Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>auth/logout">Logout</a></li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </nav>

        <!-- MAIN CONTENT -->
        <main class="container-fluid p-4">
