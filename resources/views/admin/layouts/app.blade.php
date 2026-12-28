<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin') - Pemko Padangsidimpuan</title>

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #26334d;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #243783;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 18px;
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(255,255,255,.2);
        }

        .brand img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        .brand h3 {
            font-size: 12px;
            line-height: 1.5;
        }

        .sidebar-title {
            margin: 25px 0 12px;
            font-size: 11px;
            text-transform: uppercase;
            color: rgba(255,255,255,.6);
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu a,
        .logout-button {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            color: rgba(255,255,255,.8);
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.16);
            color: white;
        }

        .menu i,
        .logout-button i {
            font-size: 18px;
        }

        .logout-form {
            margin-top: auto;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 14px;
        }

        .logout-button:hover {
            background: rgba(255,255,255,.16);
            color: white;
        }

        .admin-main {
            margin-left: 250px;
            min-height: 100vh;
            padding: 30px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .brand {
                justify-content: center;
            }

            .brand h3,
            .sidebar-title,
            .menu span,
            .logout-button span {
                display: none;
            }

            .menu a,
            .logout-button {
                justify-content: center;
                padding: 13px 5px;
            }

            .admin-main {
                margin-left: 70px;
                padding: 20px 15px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    @include('admin.partials.sidebar')

    <main class="admin-main">
        @yield('content')
    </main>

    @stack('scripts')

</body>
</html>