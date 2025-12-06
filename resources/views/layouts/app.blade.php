<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $settings->site_name ?? 'Simple Ecommerce')</title>
    <meta name="description"
        content="@yield('meta_description', 'Authentic organic food and grocery items delivered to your doorstep.')">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', $settings->site_name ?? 'Simple Ecommerce')">
    <meta property="og:description"
        content="@yield('meta_description', 'Authentic organic food and grocery items delivered to your doorstep.')">
    <meta property="og:image"
        content="@yield('meta_image', isset($settings->site_logo) && $settings->site_logo ? Storage::url($settings->site_logo) : '')">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', $settings->site_name ?? 'Simple Ecommerce')">
    <meta property="twitter:description"
        content="@yield('meta_description', 'Authentic organic food and grocery items delivered to your doorstep.')">
    <meta property="twitter:image"
        content="@yield('meta_image', isset($settings->site_logo) && $settings->site_logo ? Storage::url($settings->site_logo) : '')">

    @stack('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Add FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @if(isset($settings->site_favicon) && $settings->site_favicon)
        <link rel="icon" href="{{ Storage::url($settings->site_favicon) }}">
    @endif
    @livewireStyles
</head>

<body style="min-height: 100vh; display: flex; flex-direction: column;">
    <header style="background: white; border-bottom: 1px solid var(--color-border); padding: 0.75rem 0;" x-data="{ mobileSearchOpen: false }">
        <div class="container"
            style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;">
            <a href="{{ route('home') }}" class="logo"
                style="font-weight: 800; font-size: 1.5rem; color: var(--color-primary); display: flex; align-items: center; gap: 0.5rem; text-decoration: none;">
                @if($settings->site_logo)
                    <img src="{{ Storage::url($settings->site_logo) }}" alt="{{ $settings->site_name }}"
                        style="height: 40px; width: auto; object-fit: contain;">
                @else
                    <i class="fas fa-leaf"></i> {{ $settings->site_name }}
                @endif
            </a>

            <!-- Mobile Search Icon -->
            <button @click="mobileSearchOpen = !mobileSearchOpen" class="mobile-search-toggle"
                style="display: none; background: none; border: none; font-size: 1.25rem; color: var(--color-primary); cursor: pointer; padding: 0.5rem;">
                <i class="fas fa-search"></i>
            </button>

            <!-- Search Bar livewire component -->
            <div class="search-wrapper" :class="{ 'mobile-search-active': mobileSearchOpen }">
                <livewire:search-bar />
            </div>

            <nav class="desktop-nav">
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <a href="{{ route('track.order') }}" class="btn-outline"
                        style="border: none; padding: 0.5rem;">Track Order</a>
                    <livewire:header-cart />
                </div>
            </nav>
        </div>
        <style>
            .search-wrapper {
                flex: 1;
            }

            @media (max-width: 768px) {
                .desktop-nav {
                    display: none;
                }

                header {
                    padding: 0.75rem 0 !important;
                }

                header .container {
                    flex-direction: row;
                    align-items: center;
                    gap: 1rem;
                    padding-left: 0.75rem;
                    padding-right: 0.75rem;
                    flex-wrap: wrap;
                }

                .logo {
                    flex: 1;
                    justify-content: flex-start;
                    margin-top: 10px;
                    margin-bottom: 10px;
                }

                .logo img {
                    height: 50px !important;
                }

                .mobile-search-toggle {
                    display: block !important;
                    margin-top: 10px;
                    margin-bottom: 10px;
                }

                .search-wrapper {
                    display: none;
                    width: 100%;
                    order: 3;
                }

                .search-wrapper.mobile-search-active {
                    display: block;
                    animation: slideDown 0.3s ease-out;
                }

                @keyframes slideDown {
                    from {
                        opacity: 0;
                        transform: translateY(-10px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
            }

            @media (min-width: 769px) {
                .mobile-search-toggle {
                    display: none !important;
                }

                .search-wrapper {
                    display: block !important;
                }
            }
        </style>
    </header>

    <main class="container mt-2" style="flex: 1;">
        @if(session('success'))
            <div
                style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 2rem;">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <footer class="mt-4"
        style="background: #f9fafb; padding: 4rem 0; border-top: 1px solid var(--color-border); color: var(--color-text-muted);">
        <div class="container text-center">
            <h4 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--color-primary); font-weight: 700;">
                {{ $settings->site_name }}
            </h4>
            <p style="margin-bottom: 2rem; max-width: 500px; margin-left: auto; margin-right: auto;">
                Authentic organic food and grocery items delivered to your doorstep. <br>
                {{ $settings->address }}
            </p>
            <div style="margin-bottom: 2rem; font-size: 1.5rem; display: flex; justify-content: center; gap: 1.5rem;">
                @if($settings->facebook_url)
                    <a href="{{ $settings->facebook_url }}" target="_blank" rel="noopener noreferrer"
                        style="color: var(--color-text-muted); transition: color 0.3s;">
                        <i class="fab fa-facebook"></i>
                    </a>
                @endif
                @if($settings->instagram_url)
                    <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer"
                        style="color: var(--color-text-muted); transition: color 0.3s;">
                        <i class="fab fa-instagram"></i>
                    </a>
                @endif
                @if($settings->youtube_url)
                    <a href="{{ $settings->youtube_url }}" target="_blank" rel="noopener noreferrer"
                        style="color: var(--color-text-muted); transition: color 0.3s;">
                        <i class="fab fa-youtube"></i>
                    </a>
                @endif
            </div>
            <p style="font-size: 0.875rem;">&copy; {{ date('Y') }} {{ $settings->site_name }}. All rights reserved.</p>
        </div>
    </footer>

    <!-- Mobile Sticky Footer -->
    <div class="mobile-footer"
        style="display: none; position: fixed; bottom: 0; left: 0; width: 100%; background: #fff; box-shadow: 0 -2px 10px rgba(0,0,0,0.1); z-index: 999; padding: 0.75rem; justify-content: space-around; align-items: center; border-top: 1px solid var(--color-border);">
        <a href="tel:{{ $settings->contact_phone }}"
            style="flex: 1; text-align: center; color: var(--color-text); font-weight: 600; font-size: 0.9rem;">
            <i class="fas fa-phone-alt"
                style="color: var(--color-primary); margin-bottom: 0.25rem; display: block; font-size: 1.25rem;"></i>
            Call Now
        </a>
        <a href="{{ route('track.order') }}"
            style="flex: 1; text-align: center; color: var(--color-text); font-weight: 600; font-size: 0.9rem;">
            <i class="fas fa-search-location"
                style="color: var(--color-text-muted); margin-bottom: 0.25rem; display: block; font-size: 1.25rem;"></i>
            Track
        </a>
        <a href="{{ route('cart.index') }}"
            style="flex: 1; text-align: center; color: var(--color-text); font-weight: 600; font-size: 0.9rem; position: relative;">
            <i class="fas fa-shopping-cart"
                style="color: var(--color-primary); margin-bottom: 0.25rem; display: block; font-size: 1.25rem;"></i>
            Cart
            @if(session('cart') && count(session('cart')) > 0)
                <span
                    style="position: absolute; top: -5px; right: 20px; background: #ef4444; color: #fff; font-size: 0.7rem; padding: 0.1rem 0.4rem; border-radius: 99px;">{{ count(session('cart')) }}</span>
            @endif
        </a>
    </div>

    <style>
        @media (max-width: 768px) {
            .mobile-footer {
                display: flex !important;
            }

            body {
                padding-bottom: 70px;
            }

            /* Prevent content from being hidden */
        }
    </style>
    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->contact_phone) }}" target="_blank"
        style="position: fixed; bottom: 90px; right: 20px; background-color: #25d366; color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.3); z-index: 1000; transition: all 0.3s ease; font-size: 30px;"
        class="whatsapp-float">
        <i class="fab fa-whatsapp"></i>
    </a>
    <style>
        .whatsapp-float:hover {
            transform: scale(1.1);
        }

        @media (min-width: 769px) {
            .whatsapp-float {
                bottom: 30px !important;
            }
        }
    </style>

    <!-- Cart Drawer -->
    <livewire:cart-drawer />

    @livewireScripts
</body>

</html>