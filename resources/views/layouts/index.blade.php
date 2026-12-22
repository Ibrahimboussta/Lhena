<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'SorvaRent - Votre plateforme immobilière de confiance')</title>
    @yield('meta')
    @include('partials.google-analytics')
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
    <link rel="icon" href="{{ asset('images/iconTab.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|ibm-plex-sans-arabic:400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/fr.js"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>

</head>

<body class="font-sans text-[#29332d] antialiased">

    <nav
        class="fixed left-0 top-0 z-50 w-full border-b border-[#e7ece8] bg-white/90 shadow-sm backdrop-blur-xl {{ request()->is('/') ? 'home-nav' : '' }}">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="home-nav__brand flex items-center">
                        <img class="home-nav__logo h-12 w-auto " src="{{ asset('images/newlogo.png') }}" alt="SorvaRent">
                    </a>
                </div>

                <!-- Navigation principale - Desktop -->
                <div class="hidden lg:flex lg:items-center lg:gap-8">
                    <a href="/"
                        class="home-nav__link relative text-gray-600 hover:text-black px-1 py-1 text-sm font-medium transition-colors duration-200
               after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-0 after:h-[2px] after:bg-[#0b3b31]
               after:transition-all after:duration-500 hover:after:w-full">
                        {{ __('ui.home') }}
                    </a>
                    <a href="{{ route('proprites') }}"
                        class="home-nav__link relative text-gray-600 hover:text-black px-1 py-1 text-sm font-medium transition-colors duration-200
               after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-0 after:h-[2px] after:bg-[#0b3b31]
               after:transition-all after:duration-500 hover:after:w-full">
                        {{ __('ui.properties') }}
                    </a>
                    <a href="{{ route('a-propos') }}"
                        class="home-nav__link relative text-gray-600 hover:text-black px-1 py-1 text-sm font-medium transition-colors duration-200
               after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-0 after:h-[2px] after:bg-[#0b3b31]
               after:transition-all after:duration-500 hover:after:w-full">
                        {{ __('ui.about') }}
                    </a>
                    <a href="{{ route('contact') }}"
                        class="home-nav__link relative text-gray-600 hover:text-black px-1 py-1 text-sm font-medium transition-colors duration-200
               after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-0 after:h-[2px] after:bg-[#0b3b31]
               after:transition-all after:duration-500 hover:after:w-full">
                        {{ __('ui.contact') }}
                    </a>
                </div>


                <!-- Boutons d'action -->
                <div class="flex items-center gap-3 sm:gap-4">
                    @include('components.language-switcher', ['wrapperClass' => 'home-nav__language hidden lg:block'])
                    @auth
                        <a href="{{ route('publish') }}"
                            class="home-nav__action hidden lg:flex items-center space-x-2 rounded-full bg-[#0b3b31] px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-[#0b4b3e]">
                            <span>{{ __('ui.publish_listing') }}</span>
                        </a>

                        <!-- Profile Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <!-- Profile Button -->
                            <button @click="open = !open" @click.away="open = false"
                                :aria-expanded="open.toString()"
                                aria-haspopup="true"
                                aria-label="{{ __('ui.profile') }}"
                                class="home-nav__profile p-2 rounded-full border border-gray-300 hover:bg-black hover:border-black hover:text-white transition duration-200">
                                <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 7a4 4 0 1 1 8 0 4 4 0 0 1-8 0z" />
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 py-1">

                                <!-- Dashboard -->
                                <a href="{{ Auth::user()->role == 'user' ? route('dashboard') : route('users') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    {{ Auth::user()->role == 'user' ? __('ui.dashboard') : __('ui.admin_panel') }}
                                </a>

                                <!-- Profile -->
                                <a href="{{ route('profile.edit') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    {{ __('ui.profile') }}
                                </a>

                                <!-- Logout -->
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        {{ __('ui.logout') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('login') }}"
                                class="home-nav__action hidden lg:flex items-center rounded-full bg-[#0b3b31] px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-[#0b4b3e]">
                                <span>{{ __('ui.login') }}</span>
                            </a>
                            <a href="{{ route('register') }}"
                                class="home-nav__register hidden lg:flex items-center whitespace-nowrap rounded-full bg-[#e8d2a7] px-4 py-2.5 text-sm font-semibold text-[#2e392f] transition duration-300 hover:bg-[#f0dfc0]">
                                <span>{{ __('ui.register') }}</span>
                            </a>
                            <a href="{{ route('login') }}"
                                class="home-nav__register flex lg:hidden items-center whitespace-nowrap rounded-full bg-[#e8d2a7] px-3.5 py-2 text-xs sm:text-sm font-semibold text-[#2e392f] transition duration-300 hover:bg-[#f0dfc0]">
                                <span>{{ __('ui.login') }}</span>
                            </a>
                        </div>
                    @endauth

                    <!-- Menu Mobile -->
                    <button id="menu-toggle" aria-label="{{ __('ui.open_menu') }}" aria-expanded="false" aria-controls="mobile-menu" class="home-nav__toggle lg:hidden p-2 rounded-md hover:bg-gray-100 focus:outline-none">
                        <svg aria-hidden="true" class="h-6 w-6 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path data-menu-icon="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path data-menu-icon="close" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Menu Mobile -->
            <div id="mobile-menu" class="home-nav__mobile-menu lg:hidden rounded-2xl border border-[#e7ece8] bg-white shadow-xl" aria-hidden="true">
                <div class="home-nav__mobile-menu-inner space-y-1">
                    <a href="/"
                        class="home-nav__mobile-link block px-3 py-2 text-base font-medium text-[#29332d] hover:text-[#0b3b31] hover:bg-gray-50 rounded-md">{{ __('ui.home') }}</a>
                    <a href="{{ route('proprites') }}"
                        class="home-nav__mobile-link block px-3 py-2 text-base font-medium text-[#29332d] hover:text-[#0b3b31] hover:bg-gray-50 rounded-md">{{ __('ui.properties') }}</a>
                    <a href="{{ route('a-propos') }}"
                        class="home-nav__mobile-link block px-3 py-2 text-base font-medium text-[#29332d] hover:text-[#0b3b31] hover:bg-gray-50 rounded-md">{{ __('ui.about') }}</a>
                    <a href="{{ route('contact') }}"
                        class="home-nav__mobile-link block px-3 py-2 text-base font-medium text-[#29332d] hover:text-[#0b3b31] hover:bg-gray-50 rounded-md">{{ __('ui.contact') }}</a>
                    @auth
                        <a href="{{ route('publish') }}"
                            class="home-nav__mobile-host block px-3 py-2 text-base font-semibold rounded-md mt-2">{{ __('ui.publish_listing') }}</a>
                    @else
                        <a href="{{ route('login') }}"
                            class="home-nav__mobile-link block px-3 py-2 text-base font-medium text-[#29332d] hover:text-[#0b3b31] hover:bg-gray-50 rounded-md">{{ __('ui.login') }}</a>
                        <a href="{{ route('register') }}"
                            class="home-nav__mobile-host block px-3 py-2 text-base font-semibold rounded-md mt-2">{{ __('ui.register') }}</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Script pour gérer le menu mobile -->
    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const openMenuIcon = menuToggle.querySelector('[data-menu-icon="open"]');
        const closeMenuIcon = menuToggle.querySelector('[data-menu-icon="close"]');

        const setMobileMenuOpen = (isOpen) => {
            menuToggle.setAttribute('aria-expanded', String(isOpen));
            menuToggle.setAttribute('aria-label', isOpen ? @js(__('ui.close_menu')) : @js(__('ui.open_menu')));
            mobileMenu.classList.toggle('is-open', isOpen);
            mobileMenu.setAttribute('aria-hidden', String(!isOpen));
            openMenuIcon?.classList.toggle('hidden', isOpen);
            closeMenuIcon?.classList.toggle('hidden', !isOpen);
        };

        menuToggle.addEventListener('click', () => {
            const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
            setMobileMenuOpen(!isExpanded);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
                setMobileMenuOpen(false);
            }
        });

        document.addEventListener('click', (event) => {
            if (
                menuToggle.getAttribute('aria-expanded') === 'true' &&
                !mobileMenu.contains(event.target) &&
                !menuToggle.contains(event.target)
            ) {
                setMobileMenuOpen(false);
            }
        });

        const homeNav = document.querySelector('.home-nav');

        if (homeNav) {
            const updateHomeNav = () => {
                homeNav.classList.toggle('home-nav--scrolled', window.scrollY > 16);
            };

            window.addEventListener('scroll', updateHomeNav, { passive: true });
            updateHomeNav();
        }
    </script>


    @yield('content')


    <x-site-footer />

    <!-- Mobile floating language switcher -->
    <div class="fixed bottom-4 end-4 z-40 lg:hidden">
        @include('components.language-switcher', [
            'direction' => 'up',
            'buttonClass' => 'border-[#dce4df] bg-white/95 text-[#173d35] shadow-[0_10px_28px_rgba(15,25,20,0.18)] backdrop-blur-md hover:bg-white'
        ])
    </div>

</body>

</html>
