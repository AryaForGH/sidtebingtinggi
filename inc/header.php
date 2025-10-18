<?php
// inc/header.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tebing Tinggi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="assets/img/logo-desa.png">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .hero-section {
            position: relative;
            height: 85vh;
            background: url('assets/img/main.jpeg') center center/cover no-repeat;
        }

        .hero-section .overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.5);
        }

        .hero-section .container {
            position: relative;
            z-index: 2;
        }

        footer {
            background-color: #198754;
            color: white;
            padding: 15px 0;
            margin-top: 50px;
        }

        .navbar {
            background-color: #198754 !important;
        }

        .navbar-brand {
            font-weight: bold;
            color: white !important;
        }

.hero-section2 {
    position: relative;
    background: linear-gradient(to right, rgba(0, 100, 200, 0.8), rgba(0, 200, 150, 0.8)), 
                url('../assets/img/main.jpeg') center/cover no-repeat;
    color: #fff;
    padding: 120px 0;
    text-align: center;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    border-bottom: 5px solid #00b894;
}

.hero-section2 .overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.35);
}

.hero-section2 h1 {
    font-size: 3rem;
    font-weight: 800;
    text-transform: uppercase;
    color: #fff;
    text-shadow: 2px 2px 5px rgba(0,0,0,0.4);
    animation: fadeInDown 1s ease;
}

.hero-section2 p {
    font-size: 1.25rem;
    font-weight: 400;
    color: #e0f7fa;
    animation: fadeInUp 1.2s ease;
}

/* Efek animasi sederhana */
@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

    </style>
</head>
<body>
