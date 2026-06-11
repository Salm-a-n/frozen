<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Frozen Admin Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('images/favicon.ico')}}" />
    
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/css/vendors.min.css')}}" />
    <link rel="stylesheet" href="{{ asset('vendors/css/daterangepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

   <style>
        :root {
            --theme-primary: #d96236; 
            --theme-sidebar-bg: linear-gradient(180deg, #bd5235 0%, #87311c 100%);
            --theme-card-bg: rgba(255, 255, 255, 0.85);
            --sidebar-width-open: 260px;
            --sidebar-width-closed: 85px;
        }

        body {
            background: url('{{ asset("images/gallery/bg6.jpeg") }}') no-repeat center center fixed !important;
            background-size: cover !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            color: #333;
        }

        /* 1. FORCE TRANSPARENCY ON HEADERS */
        .nxl-container, .nxl-content, .page-header, .nxl-header {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }
        
        .nxl-navigation .m-header {
            background: transparent !important;
            border: none !important;
            border-bottom: 1px solid rgba(255,255,255,0.08) !important;
        }

        /* 2. BULLETPROOF SIDEBAR BASE */
        .custom-frozen-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: var(--theme-sidebar-bg) !important;
            z-index: 1024;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
            transition: width 0.3s ease, transform 0.3s ease !important;
        }

        .nxl-container {
            transition: margin-left 0.3s ease !important;
        }

        .custom-frozen-sidebar .nxl-link {
            color: rgba(255, 255, 255, 0.85) !important;
            padding: 12px 20px !important;
            display: flex;
            align-items: center;
            border-radius: 10px;
            margin: 4px 12px;
            transition: all 0.2s ease;
            text-decoration: none;
            white-space: nowrap !important; /* Stops text wrapping glitches */
        }

        .custom-frozen-sidebar .nxl-micon {
            margin-right: 15px;
            font-size: 18px;
            min-width: 24px;
            text-align: center;
        }

        .custom-frozen-sidebar .nxl-item:hover > .nxl-link, 
        .custom-frozen-sidebar .nxl-item.active > .nxl-link {
            background: rgba(255, 255, 255, 0.15) !important;
            color: #ffffff !important;
        }

        

        /* 3. DESKTOP VIEW (>= 992px) */
        @media (min-width: 992px) {
            .custom-frozen-sidebar {
                width: var(--sidebar-width-open) !important;
                transform: translateX(0) !important; /* Ensure it stays visible */
            }
            .nxl-container {
                margin-left: var(--sidebar-width-open) !important;
            }
            
            /* Hide the mobile toggle button on Desktop */
            #mobile-toggle-btn { display: none !important; }

            /* Desktop Minimized State */
            body.frozen-mini .custom-frozen-sidebar { width: var(--sidebar-width-closed) !important; }
            body.frozen-mini .nxl-container { margin-left: var(--sidebar-width-closed) !important; }
            body.frozen-mini .nxl-mtext, 
            body.frozen-mini .nxl-arrow, 
            body.frozen-mini .profile-text-container, 
            body.frozen-mini .nxl-submenu,
            body.frozen-mini .logo-lg { display: none !important; }
            
            body.frozen-mini .logo-sm { display: flex !important; }
            body.frozen-mini .m-header { flex-direction: column !important; padding: 20px 0 !important; gap: 15px; }
            body.frozen-mini #frozen-toggle-btn { margin: 0 auto !important; }
            body.frozen-mini .nxl-link { justify-content: center !important; padding: 12px 0 !important; margin: 6px auto !important; width: 50px !important; }
            body.frozen-mini .nxl-micon { margin-right: 0 !important; }
            body.frozen-mini .sidebar-user-box { width: 50px !important; height: 50px !important; padding: 8px !important; border-radius: 50% !important; justify-content: center !important; margin: 15px auto !important; }
        }

        /* 4. MOBILE VIEW (< 992px) */
        @media (max-width: 991.98px) {
            .custom-frozen-sidebar {
                width: var(--sidebar-width-open) !important;
                transform: translateX(-100%) !important; /* Hide off-screen by default */
            }
            .nxl-container {
                margin-left: 0 !important;
            }
            
            /* Hide the desktop toggle button on Mobile */
            #frozen-toggle-btn { display: none !important; }
            /* Show the mobile toggle button */
            #mobile-toggle-btn { display: flex !important; }

            /* Mobile Open State */
            body.sidebar-mobile-open .custom-frozen-sidebar {
                transform: translateX(0) !important;
            }
            
            /* Prevent desktop mini-state classes from breaking mobile view */
            body.frozen-mini .custom-frozen-sidebar { width: var(--sidebar-width-open) !important; }
        }

        /* 5. CARDS & UI */
        .card {
            background: var(--theme-card-bg) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.6) !important;
            border-radius: 16px !important;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.05) !important;
        }
        .metric-icon-box { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; }
        .bg-theme-soft { background: #f5e6e1 !important; color: var(--theme-primary) !important; }
        .bg-theme { background: var(--theme-primary) !important; }
    </style>
</head>
<body>
    @include('layouts.header')
    @include('layouts.sidebar')

    <main class="nxl-container">
        <div class="nxl-content">
            @include('layouts.pageheader')
            @yield('content')
        </div>
    </main>

    <script src="https://www.gstatic.com/firebasejs/9.22.2/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.2/firebase-database-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.2/firebase-auth-compat.js"></script>
    <script>
      const firebaseConfig = {
        apiKey: "AIzaSyBMAwREz8bAvLP_SdxwbAzWNo-fQRnhAZY",
        authDomain: "digital-marketing-30d9d.firebaseapp.com",
        databaseURL: "https://digital-marketing-30d9d-default-rtdb.firebaseio.com",
        projectId: "digital-marketing-30d9d",
        storageBucket: "digital-marketing-30d9d.firebasestorage.app",
        messagingSenderId: "793776761012",
        appId: "1:793776761012:web:d592198ece65a20e7d0fe1",
        measurementId: "G-86DKNH049D"
      };
      firebase.initializeApp(firebaseConfig);
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="{{ asset('vendors/js/vendors.min.js') }}"></script>
    <script src="{{ asset('vendors/js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('vendors/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('vendors/js/circle-progress.min.js') }}"></script>

    <script src="{{ asset('js/common-init.min.js') }}"></script>
    <!-- <script src="{{ asset('js/dashboard-init.min.js') }}"></script> -->
    <script src="{{ asset('js/theme-customizer-init.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileBtn = document.getElementById('mobile-toggle-btn');
        
        if(mobileBtn) {
            mobileBtn.addEventListener('click', function(e) {
                e.preventDefault();
                document.body.classList.toggle('sidebar-mobile-open');
            });
        }
    });
</script>
</body>
</html>