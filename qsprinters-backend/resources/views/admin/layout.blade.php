
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Admin') | QS Printers</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --admin-bg: #101b2a;
            --admin-surface: #1b2b3d;
            --admin-surface-soft: #22364b;
            --admin-border: #40566d;
            --admin-text: #f1f5f9;
            --admin-muted: #c2ceda;
            --admin-accent: #67d5e8;
        }

        /* General layout */

        body {
            background: radial-gradient(
                circle at top right,
                #18364b 0,
                transparent 34%
            ), var(--admin-bg) !important;

            color: var(--admin-text);
            min-height: 100vh;
        }

        main {
            color: var(--admin-text);
        }

        main h1,
        main h2,
        main h3,
        main h4,
        main h5,
        main h6,
        main label,
        main dt,
        main strong {
            color: var(--admin-text);
        }

        main p,
        main dd,
        main li,
        main span {
            color: inherit;
        }

        /* Navbar */

        .navbar {
            background: rgba(8, 20, 33, .94) !important;
            border-bottom: 1px solid var(--admin-border);
            padding: .9rem 0;
        }

        .navbar .container {
            gap: 1rem;
        }

        .navbar a,
        .navbar .navbar-brand {
            color: #fff;
        }

        .navbar a:hover {
            color: var(--admin-accent) !important;
        }

        .admin-nav-link {
            padding: .45rem .65rem;
            border-radius: 8px;
        }

        .admin-nav-link:hover {
            background: rgba(255,255,255,.07);
        }

        /* Dashboard statistics cards */

        .admin-stat {
            position: relative;
            overflow: hidden;
            min-height: 142px;
        }

        .admin-stat:after {
            content: '';
            position: absolute;
            width: 115px;
            height: 115px;
            border-radius: 50%;
            right: -32px;
            top: -42px;
            background: rgba(103,213,232,.08);
        }

        .admin-stat .stat-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: rgba(103,213,232,.13);
            color: var(--admin-accent);
            font-size: 1.25rem;
        }

        /* Dashboard panels */

        .admin-panel {
            background: var(--admin-surface);
            border: 1px solid var(--admin-border);
            border-radius: 16px;
        }

        /* Dashboard chart */

        .admin-chart-bar {
            min-width: 20px;
            border-radius: 7px 7px 2px 2px;
            background: linear-gradient(
                180deg,
                #67d5e8,
                #1684a6
            );
            transition: height .25s ease;
        }

        /* Cards */

        .card {
            background: var(--admin-surface);
            color: var(--admin-text);
            border: 1px solid var(--admin-border);
            border-radius: .75rem;
        }

        .card-body {
            color: var(--admin-text);
        }

        .card h5 {
            font-weight: 650;
            margin-bottom: 1rem;
        }

        /* Definition lists */

        dl dt {
            color: #dce6ef;
            font-weight: 600;
        }

        dl dd {
            color: #f1f5f9;
            overflow-wrap: anywhere;
        }

        /* Text and links */

        .text-muted {
            color: var(--admin-muted) !important;
        }

        a {
            color: var(--admin-accent);
        }

        a:hover {
            color: #a5f0fb;
        }

        /* Forms */

        .form-label {
            color: var(--admin-text) !important;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            background-color: #122235;
            color: #f4f7fb;
            border: 1px solid var(--admin-border);
        }

        .form-control::placeholder {
            color: #aebdcb;
            opacity: 1;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #122235;
            color: #fff;
            border-color: var(--admin-accent);
            box-shadow: 0 0 0 .2rem rgba(103, 213, 232, .18);
        }

        .form-select option {
            background: #17283e;
            color: #fff;
        }

        .form-control:disabled,
        .form-select:disabled {
            background-color: #26384b;
            color: #c2ceda;
        }

        .invalid-feedback {
            color: #ff9b9b;
        }

        /* Buttons */

        .btn-primary {
            color: #081923;
            background: #67d5e8;
            border-color: #67d5e8;
            font-weight: 650;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            color: #081923;
            background: #91e6f2;
            border-color: #91e6f2;
        }

        /* Alerts */

        .alert-success {
            color: #d1fae5;
            background: #123c32;
            border-color: #23634f;
        }

        .alert-danger {
            color: #fee2e2;
            background: #4a2028;
            border-color: #803744;
        }

        /* Tables */

        .table {
            --bs-table-bg: var(--admin-surface);
            --bs-table-color: var(--admin-text);
            --bs-table-hover-bg: var(--admin-surface-soft);
            --bs-table-hover-color: #fff;
        }

        .table td,
        .table th {
            color: var(--admin-text);
        }

        .table thead th {
            font-size: .76rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #c9d8e5;
            white-space: nowrap;
        }

        .table tbody tr {
            border-color: rgba(255,255,255,.07);
        }

        .table .text-muted {
            color: var(--admin-muted) !important;
        }

        .table-light {
            --bs-table-bg: #263d53;
            --bs-table-color: #fff;
        }

        .table .btn-outline-dark {
            color: #ffffff !important;
            background-color: #087ea4 !important;
            border: 1px solid #087ea4 !important;
            font-weight: 600;
        }

        .table .btn-outline-dark:hover {
            color: #ffffff !important;
            background-color: #05617f !important;
            border-color: #05617f !important;
        }

        /* Horizontal line */

        hr {
            border-color: var(--admin-border);
            opacity: 1;
        }

        /* Page headings */

        main > .d-flex h3,
        main > h3 {
            color: #f1f5f9 !important;
            font-weight: 700;
        }

        main > h3 small,
        main > h3.mt-2 small.text-muted {
            color: #c2ceda !important;
            font-weight: 500;
        }

        /* All Orders link */

        main > a.text-decoration-none {
            color: #67d5e8 !important;
            font-weight: 600;
        }

        main > a.text-decoration-none:hover {
            color: #a5f0fb !important;
        }

        /* Responsive layout */

        @media (max-width: 768px) {

            .navbar .container {
                align-items: flex-start;
            }

            .admin-stat {
                min-height: 125px;
            }

            main.container {
                padding-left: 15px;
                padding-right: 15px;
            }

        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark bg-dark mb-4">

        <div class="container">

            <a class="navbar-brand"
               href="{{ route('admin.dashboard') }}">

                <i class="bi bi-printer-fill me-2"></i>
                QS Printers Admin

            </a>


            @if (session('is_admin'))

                <div class="d-flex align-items-center gap-3 me-auto ms-4 flex-wrap">

                    <a class="text-light text-decoration-none admin-nav-link"
                       href="{{ route('admin.dashboard') }}">

                        <i class="bi bi-grid-1x2 me-1"></i>
                        Dashboard

                    </a>


                    <a class="text-light text-decoration-none admin-nav-link"
                       href="{{ route('admin.orders.index') }}">

                        <i class="bi bi-receipt me-1"></i>
                        Orders

                    </a>


                    <a class="text-light text-decoration-none admin-nav-link"
                       href="{{ route('admin.products.index') }}">

                        <i class="bi bi-box-seam me-1"></i>
                        Products

                    </a>


                    <a class="text-light text-decoration-none admin-nav-link"
                       href="{{ route('admin.reviews.index') }}">

                        <i class="bi bi-star me-1"></i>
                        Reviews

                    </a>

                </div>

            @endif


            @if (session('is_admin'))

                <form method="POST"
                      action="{{ route('admin.logout') }}">

                    @csrf

                    <button class="btn btn-sm btn-outline-light">

                        <i class="bi bi-box-arrow-right me-1"></i>
                        Log out

                    </button>

                </form>

            @endif

        </div>

    </nav>


    <main class="container pb-5">

        @if (session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        @yield('content')

    </main>

</body>
</html>
