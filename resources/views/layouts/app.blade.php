<!DOCTYPE html>
{{-- تحديد اتجاه الصفحة ولغتها بناءً على الإعدادات الحالية --}}
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @isset($title)
        @if ($title !== '')
        {{ $title }}
        @else
        {{ __("menu.Kandura_Store") }}
        @endif
        @endisset
    </title>

    <link rel="icon" type="image/x-icon" href="{{Vite::asset('resources/images/error.svg')}}" />

    @vite(['resources/scss/layouts/horizontal-light-menu/light/loader.scss'])
    @vite(['resources/scss/layouts/horizontal-light-menu/dark/loader.scss'])
    @vite(['resources/layouts/horizontal-light-menu/loader.js'])

    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    {{-- إضافة خط Cairo لدعم اللغة العربية بشكل أفضل --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('plugins/src/bootstrap/css/bootstrap.min.css') }}">

    {{-- تحميل ملفات الـ RTL الخاصة بالبوتستراب إذا كانت اللغة عربية --}}
    @if(app()->getLocale() == 'ar')
        <link rel="stylesheet" href="{{ asset('plugins/src/bootstrap/css/bootstrap.rtl.min.css') }}">
    @endif

    @vite(['resources/scss/light/assets/main.scss'])
    @vite(['resources/scss/dark/assets/main.scss'])
    @vite(['resources/scss/light/plugins/perfect-scrollbar/perfect-scrollbar.scss'])
    @vite(['resources/scss/dark/plugins/perfect-scrollbar/perfect-scrollbar.scss'])
    <link rel="stylesheet" href="{{ asset('plugins/src/waves/waves.min.css') }}">

    @vite(['resources/scss/layouts/horizontal-light-menu/light/structure.scss'])
    @vite(['resources/scss/layouts/horizontal-light-menu/dark/structure.scss'])

    <link rel="stylesheet" href="{{ asset('plugins/src/highlight/styles/monokai-sublime.css') }}">
    <link href="{{ asset('assets/css/ux-enhancements.css') }}" rel="stylesheet">
    <!-- AOS & SweetAlert -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    @isset($scrollspy)
    @if ($scrollspy)
    @vite(['resources/scss/light/assets/scrollspyNav.scss'])
    @vite(['resources/scss/dark/assets/scrollspyNav.scss'])
    @endif
    @endisset
    <!-- END GLOBAL MANDATORY STYLES -->

    <style>
        /* إعدادات الخطوط العامة */
        body {
            /* جعل Cairo الخط الأساسي، ثم Nunito للإنجليزية */
            font-family: 'Cairo', 'Nunito', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            /* تحسين نعومة الخطوط لجعلها تبدو أوضح في الوضع الداكن */
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* تعديلات خاصة للوضع الداكن لتعويض "نحافة" الخط الأبيض */
        body.dark {
            font-weight: 500; /* زيادة سمك الخط قليلاً في الوضع الداكن */
        }

        /* تعديل العناوين لتكون أكثر وضوحاً */
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cairo', 'Nunito', sans-serif;
        }

        /* إصلاحات RTL للقائمة الجانبية والعناصر */
        /* ملاحظة: يتم تطبيق هذا فقط إذا كان الـ body يحتوي على كلاس rtl */
        body.rtl .sidebar-wrapper {
            right: 0;
            left: auto;
            border-left: 1px solid #e0e6ed; /* عكس الحدود */
            border-right: none;
        }

        body.dark.rtl .sidebar-wrapper {
            border-left: 1px solid #3b3f5c;
            border-right: none;
        }

        /* عكس اتجاه أيقونات القائمة */
        body.rtl .sidebar-wrapper ul.menu-categories li.menu > .dropdown-toggle svg:not(.badge-icon) {
            margin-left: 10px;
            margin-right: 0;
        }

        body.rtl .sidebar-wrapper ul.menu-categories li.menu > .dropdown-toggle svg.feather-chevron-right {
            transform: rotate(180deg); /* تدوير السهم ليشير لليسار */
        }

        body.rtl .sidebar-wrapper ul.menu-categories li.menu > .dropdown-toggle[aria-expanded="true"] svg.feather-chevron-right {
            transform: rotate(270deg); /* تدوير السهم للأسفل عند الفتح */
        }

        /* تحسين حقل البحث في القائمة للغة العربية */
        body.rtl .sidebar-search-wrapper input {
            padding-right: 20px;
            padding-left: 35px; /* مساحة للأيقونة على اليسار */
        }

        body.rtl .sidebar-search-wrapper svg {
            right: auto;
            left: 30px; /* نقل الأيقونة لليسار */
        }

        /* تحسينات عامة للمسافات في العربية */
        body.rtl .ms-auto { margin-right: auto !important; margin-left: 0 !important; }
        body.rtl .me-auto { margin-left: auto !important; margin-right: 0 !important; }
        body.rtl .ms-0 { margin-right: 0 !important; }
        body.rtl .me-0 { margin-left: 0 !important; }

        /* تحسين اللوجو */
        body:not(.dark) .logo-light { display: block; }
        body:not(.dark) .logo-dark { display: none; }
        body.dark .logo-light { display: none; }
        body.dark .logo-dark { display: block; }

    </style>
    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM STYLES -->
    @yield('styles')
    <!-- END PAGE LEVEL PLUGINS/CUSTOM STYLES -->
</head>
<body class="
    {{ app()->getLocale() == 'ar' ? 'rtl' : '' }}
    {{ Request::routeIs('error404') ? 'error text-center' : '' }}
    {{ Request::routeIs('maintenance') ? 'maintanence text-center' : '' }}
    {{
        (Request::routeIs('boxedSignIn') ||
        Request::routeIs('boxedSignUp') ||
        Request::routeIs('boxedLockscreen') ||
        Request::routeIs('boxedPasswordReset') ||
        Request::routeIs('boxed2sv')) ? 'form' : ''
    }}
    {{
        (Request::routeIs('coverSignIn') ||
        Request::routeIs('coverSignUp') ||
        Request::routeIs('coverLockscreen') ||
        Request::routeIs('coverPasswordReset') ||
        Request::routeIs('cover2sv')) ? 'form' : ''
    }}
    {{ Request::routeIs('collapsed') ? 'alt-menu' : '' }}
" layout="{{ Request::routeIs('boxed') ? 'boxed' : 'full-width' }}">

    <!-- BEGIN LOADER -->
    <div id="load_screen">
        <div class="loader">
            <div class="loader-content">
                <div class="spinner-grow align-self-center"></div>
            </div>
        </div>
    </div>
    <!-- END LOADER -->

    @isset($simplePage)
    @if ($simplePage)
    @yield('content')
    @else
    @if (!Request::routeIs('blank'))
    <!-- BEGIN NAVBAR -->
    @include('layouts.navbar')
    <!-- END NAVBAR -->
    @endif

    <!-- BEGIN MAIN CONTAINER -->
    <div class="main-container" id="container">
        <div class="overlay"></div>
        <div class="search-overlay"></div>

        @if (!Request::routeIs('blank'))
        <!-- BEGIN SIDEBAR -->
        @include('layouts.sidebar')
        <!-- END SIDEBAR -->
        @endif

        <!-- BEGIN CONTENT AREA -->
        <div id="content" class="main-content {{ Request::routeIs('blank') ? 'ms-0 mt-0' : '' }}">

            @isset($scrollspy)
            @if ($scrollspy)
            <div class="container">
                <div class="container">
                    <div class="middle-content container-xxl p-0">
                        <!-- BEGIN CONTENT -->
                        @yield('content')
                        <!-- END CONTENT -->
                    </div>
                </div>
            </div>
            @else
            <div class="layout-px-spacing">
                <div class="middle-content {{ Request::routeIs('boxed') ? 'container-xxl' : '' }} p-0">
                    @if (!Request::routeIs('blank'))
                    {{-- @include('layouts.secondaryNav') --}}
                    @endif

                    <!-- BEGIN CONTENT -->
                    @yield('content')
                    <!-- END CONTENT -->
                </div>
            </div>
            @endif
            @endisset

            @if (!Request::routeIs('blank'))
            <!-- BEGIN FOOTER -->
            @include('layouts.footer')
            <!-- END FOOTER -->
            @endif
        </div>
        <!-- END CONTENT AREA -->
    </div>
    <!-- END MAIN CONTAINER -->
    @endif
    @endisset

    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    <script src="{{ asset('plugins/src/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('plugins/src/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('plugins/src/mousetrap/mousetrap.min.js') }}"></script>
    <script src="{{ asset('plugins/src/waves/waves.min.js') }}"></script>
    <script src="{{ asset('plugins/src/highlight/highlight.pack.js') }}"></script>

    @vite(['resources/layouts/horizontal-light-menu/app.js'])

    @isset($scrollspy)
    @if ($scrollspy)
    @vite(['resources/js/scrollspyNav.js'])
    @endif
    @endisset

    <!-- AOS & SweetAlert JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- END GLOBAL MANDATORY SCRIPTS -->

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    @yield('scripts')
    <!-- END PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    <script src="{{ asset('assets/js/sidebar-search.js') }}"></script>
    <script src="{{ asset('assets/js/loader-enhanced.js') }}"></script>
    <script src="{{ asset('assets/js/sidebar-logic.js') }}"></script>
</body>
</html>
