<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <title>{{ config('app.name') }} - Member</title>

    @vite(['resources/css/dashboard.css', 'resources/js/app.js'])
    <!-- Google Font: Nunito -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito&display=swap" rel="stylesheet">
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-mini bg-body-tertiary">
    <div class="app-wrapper">
        @include('member.template.navbar')

        <aside class="app-sidebar bg-body-secondary shadow">
            <div class="sidebar-brand">
                <a href="{{ route('member.index') }}" class="brand-link">
                    <i class="fa-solid fa-shirt brand-image"></i>
                    <span class="brand-text">{{ config('app.name') }}</span>
                </a>
            </div>

            @include('member.template.sidebar')
        </aside>

        <main class="app-main">
            @yield('main-content')
        </main>

        <footer class="app-footer">
            Copyright &copy; 2022 {{ config('app.name') }} All rights reserved.
        </footer>
    </div>

    <x-member.modals.logout-modal />
</body>

</html>
