<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title><?= $title; ?></title>

    <!-- Custom fonts for this template-->
    <link href="<?= base_url('assets/'); ?>vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="<?= base_url('assets/'); ?>https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?= base_url('assets/'); ?>css/sb-admin-2.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/'); ?>css/dashboard.css" rel="stylesheet">
    <style>
        /* Menambahkan background pada seluruh halaman atau div dashboard */
        .dashboard-background {
            background-image: url("assets/img/background/background2.jpg");
            /* Pastikan path gambar benar */
            background-size: cover;
            /* Agar gambar menutupi seluruh area */
            background-position: center;
            /* Pusatkan gambar */
            background-repeat: no-repeat;
            /* Hindari pengulangan gambar */
            min-height: 100vh;
            /* Set tinggi minimum 100% dari viewport */
            width: 100%;
            /* Set lebar 100% */
        }

        .modal-backdrop {
            z-index: 0 !important;
            /* Hanya untuk debugging */
        }
    </style>
</head>

<body id="page-top ">

    <!-- Page Wrapper -->
    <div id="wrapper">