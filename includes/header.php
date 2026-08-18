<?php
require_once __DIR__ . '/../config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo isset($page_title) ? $page_title . ' - ITC Attendance System' : 'ITC Attendance System'; ?></title>
  
  <!-- Google Fonts: IBM Plex Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Tailwind CSS CDN + Configuration -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#0f62fe',
            ink: '#161616',
            'ink-muted': '#525252',
            'ink-subtle': '#8c8c8c',
            canvas: '#ffffff',
            'surface-1': '#f4f4f4',
            'surface-2': '#e0e0e0',
            hairline: '#e0e0e0',
            'hairline-strong': '#161616',
            'inverse-canvas': '#161616',
            'inverse-ink': '#ffffff',
            'inverse-ink-muted': '#f4f4f4',
            'semantic-success': '#24a148',
            'semantic-warning': '#f1c21b',
            'semantic-error': '#da1e28',
            'semantic-info': '#0f62fe',
            'blue-hover': '#0353e9',
          },
          fontFamily: {
            sans: ['IBM Plex Sans', 'Helvetica Neue', 'Arial', 'sans-serif'],
          },
          letterSpacing: {
            carbon: '0.16px',
          }
        }
      }
    }
  </script>

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <!-- QRCode.js -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

  <!-- jsQR for Webcam Scanning -->
  <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>

  <!-- Chart.js for Admin Dashboard Graphs -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body {
      font-family: 'IBM Plex Sans', sans-serif;
      background-color: #ffffff;
      color: #161616;
      letter-spacing: 0.16px;
    }
    /* Enforce Carbon System flat geometry (0px border-radius) */
    *, *::before, *::after {
      border-radius: 0px !important;
    }
    .swal2-popup {
      border-radius: 0px !important;
      border: 1px solid #e0e0e0 !important;
      box-shadow: none !important;
    }
    .swal2-styled.swal2-confirm {
      border-radius: 0px !important;
      padding: 12px 16px !important;
      font-size: 14px !important;
      font-weight: 400 !important;
      letter-spacing: 0.16px !important;
    }
  </style>
</head>
<body class="bg-canvas text-ink antialiased">
