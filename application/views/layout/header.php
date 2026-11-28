<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPPIK-AG | <?= isset($title) ? $title : '' ?></title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Set SweetAlert2 default configuration to not modify body/html height
        if (typeof Swal !== 'undefined') {
            window.Swal = Swal.mixin({
                heightAuto: false
            });
        }

        // Global alert override to display styled modal branded with 'SPPIK-AG'
        window.alert = function(message) {
            Swal.fire({
                title: 'SPPIK-AG',
                html: typeof message === 'string' ? message.replace(/\n/g, '<br>') : message,
                icon: 'info',
                confirmButtonColor: '#6c5ce7'
            });
        };
    </script>
</head>
<body>

<!-- Topbar -->
<header class="topbar">
    <div class="topbar-brand">
        SPPIK-AG
    </div>
</header>

<div class="app-container">
