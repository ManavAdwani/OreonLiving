<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteName = \App\Models\WebsiteSetting::get('site_name', 'ORÉON LIVING');
        $defaultMetaTitle = 'ORÉON LIVING | Premium Sustainable Handcrafted Home & Living';
        $settingMetaTitle = \App\Models\WebsiteSetting::get('meta_title_default');
        if ($settingMetaTitle && !str_contains($settingMetaTitle, 'Natural Bio')) {
            $defaultMetaTitle = $settingMetaTitle;
        }
        $defaultMetaDesc = \App\Models\WebsiteSetting::get('meta_description_default', 'Discover handcrafted porous terracotta water carafes, botanical planters, and pure clay cookware. Mindfully designed for everyday living.');
        $googleSearchConsoleTag = \App\Models\WebsiteSetting::get('google_search_console_tag');
    @endphp

    <title>@yield('title', $defaultMetaTitle)</title>
    <meta name="description" content="@yield('meta_description', $defaultMetaDesc)">
    <link rel="canonical" href="{{ url()->current() }}">
    @if($googleSearchConsoleTag)
        <meta name="google-site-verification" content="{{ $googleSearchConsoleTag }}">
    @endif
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='45' fill='%23B85D3B'/><path d='M30 65 Q50 25 70 65' stroke='%23FAF7F2' stroke-width='8' fill='none'/></svg>">

    <!-- Open Graph / Social Media -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Oréon Living | Modern Earthen Living')">
    <meta property="og:description"
        content="@yield('meta_description', 'Porous terracotta carafes, botanical planters, and kitchen handis crafted from pure riverbed clay.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('images/og-oreon-living.jpg'))">

    <!-- Google Fonts: Ibarra Real Nova (Display Serif) & Manrope (Clean Modern Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Ibarra+Real+Nova:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Manrope:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Design System CSS -->
    <link rel="stylesheet" href="{{ asset('css/oreon.css') }}">

    <!-- Structured Data (Schema.org Organization & Store) -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "HomeGoodsStore",
      "name": "Oréon Living",
      "description": "Premium modern handcrafted earthen clay and terracotta home goods.",
      "url": "{{ url('/') }}",
      "telephone": "+919876543210",
      "priceRange": "₹499 - ₹5499",
      "address": {
        "@@type": "PostalAddress",
        "streetAddress": "42 Pottery Lane, Heritage Crafts District",
        "addressLocality": "Bengaluru",
        "addressRegion": "Karnataka",
        "postalCode": "560001",
        "addressCountry": "IN"
      }
    }
    </script>

    @stack('head')
</head>

<body>
    @php
        $whatsappNumber = \App\Models\WebsiteSetting::get('whatsapp_number', '919876543210');
        $cartCount = app(\App\Services\CartService::class)->getCalculations()['items_count'] ?? 0;
        $instagramUrl = \App\Models\WebsiteSetting::get('instagram_url', 'https://www.instagram.com/oreonliving/');
        $facebookUrl = 'https://www.facebook.com/share/1FV5gSqnms/';
        $settingFb = \App\Models\WebsiteSetting::get('facebook_url');
        if ($settingFb && str_contains($settingFb, 'share/')) {
            $facebookUrl = $settingFb;
        }
        $xUrl = \App\Models\WebsiteSetting::get('x_url', 'https://x.com/oreonliving');
        $youtubeUrl = \App\Models\WebsiteSetting::get('youtube_url', 'https://www.youtube.com/@oreonliving');
        $pinterestUrl = \App\Models\WebsiteSetting::get('pinterest_url', 'https://pin.it/4WLMp9jMb');
        $linkedinUrl = \App\Models\WebsiteSetting::get('linkedin_url', 'https://www.linkedin.com/company/oreon-living');
    @endphp

    <!-- Announcement Bar -->
    <div class="announcement-bar">
        <span>Use <strong>FIRST10</strong> to get a flat 10% off on your first order.</span>
        <span class="announcement-sep">&bull;</span>
        <span>Available Pan India</span>
    </div>

    <!-- Global Header / Navbar -->
    <header class="site-header" id="siteHeader">
        <div class="container">
            <div class="nav-container">
                <!-- Mobile Toggle -->
                <button class="mobile-nav-toggle" id="mobileMenuBtn" aria-label="Toggle navigation menu">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>

                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="brand-logo">
                    <span class="logo-title">ORÉON LIVING</span>
                    <span class="logo-subtitle">SOIL &middot; CRAFT &middot; FORM</span>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="nav-links" id="navLinks">
                    <a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.*') ? 'active' : '' }}">Shop
                        All</a>
                    <a href="{{ route('shop.category', 'water-pots-and-carafes') }}">Water Carafes</a>
                    <a href="{{ route('shop.category', 'botanical-planters') }}">Planters</a>
                    <a href="{{ route('shop.category', 'earthen-cookware') }}">Cookware</a>
                    <a href="{{ route('pages.about') }}"
                        class="{{ request()->routeIs('pages.about') ? 'active' : '' }}">Our Story</a>
                </nav>

                <!-- Utility Actions -->
                <div class="nav-actions">
                    <!-- Search Pop-up Trigger -->
                    <button type="button" class="nav-icon-btn" id="searchModalBtn" title="Search catalogue"
                        aria-label="Search">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>

                    <!-- Wishlist -->
                    <a href="{{ route('wishlist.index') }}" class="nav-icon-btn" title="Saved pieces"
                        aria-label="Wishlist">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                            </path>
                        </svg>
                    </a>

                    <!-- Account / Staff -->
                    @auth
                        <a href="{{ auth()->user()->isStaff() ? route('admin.dashboard') : route('account.dashboard') }}"
                            class="nav-icon-btn" title="My Account" aria-label="Account">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="nav-icon-btn" title="Sign in" aria-label="Login">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </a>
                    @endauth

                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="nav-icon-btn" title="Shopping Cart" aria-label="Cart">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-2z"></path>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                        <span class="nav-badge" id="cartBadge"
                            style="{{ $cartCount > 0 ? '' : 'display:none;' }}">{{ $cartCount }}</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Live Search Pop-up Overlay -->
    <div class="search-modal-backdrop" id="searchModalBackdrop" aria-hidden="true">
        <div class="search-modal" role="dialog" aria-modal="true" aria-label="Search products">
            <div class="search-modal-header">
                <form action="{{ route('search') }}" method="GET" class="search-modal-form" id="searchPopupForm">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" class="search-modal-icon">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="search" name="q" id="searchPopupInput"
                        placeholder="Search water carafes, planters, cookware, clayware..." autocomplete="off">
                    <button type="button" class="search-modal-close" id="searchModalClose" aria-label="Close search">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </form>
            </div>
            <div class="search-modal-body" id="searchSuggestionsBody">
                <div class="search-modal-label" id="searchSuggestionsLabel">Popular Pieces</div>
                <div class="search-suggestions-list" id="searchSuggestionsList">
                    <p
                        style="font-size: 0.875rem; color: var(--color-text-muted); padding: 1rem 0; text-align: center;">
                        Start typing to see matching products...</p>
                </div>
                <div id="searchViewAllWrap"
                    style="display: none; padding-top: 0.75rem; border-top: 1px solid var(--color-border-subtle); text-align: center;">
                    <a href="{{ route('search') }}" id="searchViewAllLink"
                        style="font-size: 0.875rem; color: var(--color-clay); font-weight: 600;">View all matching
                        results</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer & Backdrop -->
    <div class="mobile-drawer-backdrop" id="mobileDrawerBackdrop"></div>
    <aside class="mobile-drawer" id="mobileDrawer" aria-label="Mobile Navigation Drawer">
        <div class="mobile-drawer-header">
            <a href="{{ route('home') }}" class="brand-logo" onclick="closeMobileDrawer()">
                <span class="logo-title" style="font-size: 1.4rem;">ORÉON LIVING</span>
                <span class="logo-subtitle" style="font-size: 0.55rem;">SOIL &middot; CRAFT &middot; FORM</span>
            </a>
            <button type="button" class="mobile-drawer-close" id="mobileDrawerClose" aria-label="Close menu">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <div class="mobile-drawer-search">
            <form action="{{ route('search') }}" method="GET">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="search" name="q" placeholder="Search clay cookware, planters, carafes..."
                    value="{{ request('q') }}">
            </form>
        </div>

        <div class="mobile-drawer-body">
            <div class="mobile-drawer-section-title">Shop Collections</div>
            <ul class="mobile-drawer-links">
                <li><a href="{{ route('shop.index') }}"><span>Shop All Pieces</span></a></li>
                <li><a href="{{ route('shop.category', 'water-pots-and-carafes') }}"><span>Water Pots &
                            Carafes</span></a></li>
                <li><a href="{{ route('shop.category', 'botanical-planters') }}"><span>Botanical Planters</span></a>
                </li>
                <li><a href="{{ route('shop.category', 'earthen-cookware') }}"><span>Clay Cookware & Handis</span></a>
                </li>
                <li><a href="{{ route('shop.category', 'serveware-and-tableware') }}"><span>Serveware &
                            Tableware</span></a></li>
                <li><a href="{{ route('shop.category', 'sculptural-vases') }}"><span>Sculptural Vases</span></a></li>
                <li><a href="{{ route('shop.category', 'ritual-diyas-and-lamps') }}"><span>Ritual Diyas &
                            Lamps</span></a></li>
            </ul>

            <div class="mobile-drawer-section-title">The Studio & Care</div>
            <ul class="mobile-drawer-links">
                <li><a href="{{ route('pages.about') }}"><span>Our Story</span></a></li>
                <li><a href="{{ route('pages.return-policy') }}"><span>Returns &amp; Replacements</span></a></li>
                <li><a href="{{ route('pages.contact') }}"><span>Contact Studio Concierge</span></a></li>
            </ul>

            <div class="mobile-drawer-section-title">Patron Sanctuary</div>
            <ul class="mobile-drawer-links">
                @auth
                    <li><a href="{{ auth()->user()->isStaff() ? route('admin.dashboard') : route('account.dashboard') }}"><span>My
                                Account ({{ auth()->user()->name }})</span> <span>&rsaquo;</span></a></li>
                    <li><a href="{{ route('account.orders') }}"><span>My Orders</span> <span>&rsaquo;</span></a></li>
                    <li><a href="{{ route('wishlist.index') }}"><span>Saved Pieces (Wishlist)</span>
                            <span>&rsaquo;</span></a></li>
                    <li><a href="{{ route('cart.index') }}"><span>Cart ({{ $cartCount }})</span> <span
                                style="font-weight: 600; color: var(--color-clay);">View</span></a></li>
                @else
                    <li><a href="{{ route('login') }}"><span>Sign In / Create Account</span> <span>&rsaquo;</span></a></li>
                    <li><a href="{{ route('wishlist.index') }}"><span>Wishlist</span> <span>&rsaquo;</span></a></li>
                    <li><a href="{{ route('cart.index') }}"><span>Cart ({{ $cartCount }})</span> <span
                                style="font-weight: 600; color: var(--color-clay);">View</span></a></li>
                @endauth
            </ul>
        </div>

        <div class="mobile-drawer-footer">
            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Hello Oréon Living, I have a question about your earthen collections.') }}"
                target="_blank" rel="noopener" class="btn btn-block"
                style="background: #25D366; color: #fff; font-size: 0.85rem; padding: 0.75rem 1rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    style="display:inline-block; vertical-align:middle; margin-right: 6px;">
                    <path
                        d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z">
                    </path>
                </svg>
                WhatsApp Artisan Concierge
            </a>
        </div>
    </aside>

    <!-- Flash Messages -->
    <div class="container" style="margin-top: 1rem;">
        @if(session('success'))
            <div class="alert alert-success">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
                <span>{{ session('info') }}</span>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Floating WhatsApp Concierge Button (PDF item 26, 148, 151) -->
    <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Hello Oréon Living, I would like to inquire about your earthen clay collections.') }}"
        target="_blank" rel="noopener noreferrer" class="whatsapp-floating" title="Chat with Clay Concierge">
        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path
                d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z">
            </path>
        </svg>
    </a>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <span
                        style="font-family: var(--font-display); font-size: 1.85rem; letter-spacing: 0.04em; color: #FAF7F2; display: block; margin-bottom: 0.5rem;">ORÉON
                        LIVING</span>
                    <p
                        style="font-size: 0.875rem; color: #A8A29E; line-height: 1.7; max-width: 320px; margin-bottom: 1.5rem;">
                        Natural materials. Thoughtful design. Made for everyday living. Handcrafted from indigenous
                        riverbed clay to bring serenity to your home.
                    </p>
                    <div class="footer-social-icons" aria-label="Social Media Links">
                        <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" title="Instagram"
                            aria-label="Instagram">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                        </a>
                        <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer" title="Facebook"
                            aria-label="Facebook">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                            </svg>
                        </a>
                        <a href="{{ $xUrl }}" target="_blank" rel="noopener noreferrer" title="X (Twitter)"
                            aria-label="X">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z">
                                </path>
                            </svg>
                        </a>
                        <a href="{{ $youtubeUrl }}" target="_blank" rel="noopener noreferrer" title="YouTube"
                            aria-label="YouTube">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z">
                                </path>
                            </svg>
                        </a>
                        <a href="{{ $pinterestUrl }}" target="_blank" rel="noopener noreferrer" title="Pinterest"
                            aria-label="Pinterest">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.401.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.354-.629-2.758-1.379l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.607 0 11.985-5.365 11.985-11.987C23.97 5.39 18.592.026 11.985.026L12.017 0z">
                                </path>
                            </svg>
                        </a>
                        <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" title="LinkedIn"
                            aria-label="LinkedIn">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z">
                                </path>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="footer-col">
                    <h4>Collections</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('shop.category', 'water-pots-and-carafes') }}">Water Pots & Carafes</a>
                        </li>
                        <li><a href="{{ route('shop.category', 'botanical-planters') }}">Botanical Planters</a></li>
                        <li><a href="{{ route('shop.category', 'earthen-cookware') }}">Clay Cookware</a></li>
                        <li><a href="{{ route('shop.category', 'serveware-and-tableware') }}">Serveware & Tableware</a>
                        </li>
                        <li><a href="{{ route('shop.category', 'sculptural-vases') }}">Sculptural Vases</a></li>
                        <li><a href="{{ route('shop.category', 'ritual-diyas-and-lamps') }}">Ritual Diyas</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Company & Care</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('pages.about') }}">Our Story</a></li>
                        <li><a href="{{ route('pages.return-policy') }}">Returns &amp; Replacements</a></li>
                        <li><a href="{{ route('pages.contact') }}">Concierge Studio</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Mindful Living Dispatch</h4>
                    <p style="font-size: 0.8125rem; color: #A8A29E; margin-bottom: 1rem; line-height: 1.6;">
                        Receive seasonal dispatches on earthen pottery rituals, artisan interviews, and early access to
                        limited kilns.
                    </p>
                    <form action="#" method="POST"
                        onsubmit="event.preventDefault(); alert('Thank you for subscribing to Oréon Living journal.'); this.reset();"
                        style="display: flex; gap: 0.5rem;">
                        <input type="email" placeholder="Your email address" required
                            style="flex:1; padding: 0.75rem 1rem; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: var(--radius-sm); color: #FFF; font-size: 0.875rem;">
                        <button type="submit" class="btn btn-primary btn-sm">Join</button>
                    </form>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Oréon Living. All rights reserved.</p>
                <div class="flex gap-3">
                    <a href="{{ route('pages.privacy-policy') }}">Privacy Policy</a>
                    <a href="{{ route('pages.terms') }}">Terms & Conditions</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Vanilla JS Interactivity -->
    <script>
        // Sticky Header Effect
        window.addEventListener('scroll', () => {
            const header = document.getElementById('siteHeader');
            if (header) {
                if (window.scrollY > 20) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            }
        });

        // Mobile Drawer Controller
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileDrawer = document.getElementById('mobileDrawer');
        const mobileDrawerBackdrop = document.getElementById('mobileDrawerBackdrop');
        const mobileDrawerClose = document.getElementById('mobileDrawerClose');

        function openMobileDrawer() {
            if (mobileDrawer && mobileDrawerBackdrop) {
                mobileDrawer.classList.add('active');
                mobileDrawerBackdrop.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeMobileDrawer() {
            if (mobileDrawer && mobileDrawerBackdrop) {
                mobileDrawer.classList.remove('active');
                mobileDrawerBackdrop.classList.remove('active');
                document.body.style.overflow = '';
            }
        }

        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', openMobileDrawer);
        }
        if (mobileDrawerClose) {
            mobileDrawerClose.addEventListener('click', closeMobileDrawer);
        }
        if (mobileDrawerBackdrop) {
            mobileDrawerBackdrop.addEventListener('click', closeMobileDrawer);
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (mobileDrawer && mobileDrawer.classList.contains('active')) {
                    closeMobileDrawer();
                }
                closeSearchModal();
            }
        });

        // Live Search Pop-up Controller
        const searchModalBtn = document.getElementById('searchModalBtn');
        const searchModalBackdrop = document.getElementById('searchModalBackdrop');
        const searchModalClose = document.getElementById('searchModalClose');
        const searchPopupInput = document.getElementById('searchPopupInput');
        const searchSuggestionsList = document.getElementById('searchSuggestionsList');
        const searchSuggestionsLabel = document.getElementById('searchSuggestionsLabel');
        const searchViewAllWrap = document.getElementById('searchViewAllWrap');
        const searchViewAllLink = document.getElementById('searchViewAllLink');
        let searchDebounceTimer = null;

        function openSearchModal() {
            if (!searchModalBackdrop) return;
            searchModalBackdrop.classList.add('active');
            searchModalBackdrop.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                if (searchPopupInput) searchPopupInput.focus();
            }, 60);
            fetchSearchSuggestions(searchPopupInput ? searchPopupInput.value.trim() : '');
        }

        function closeSearchModal() {
            if (!searchModalBackdrop) return;
            searchModalBackdrop.classList.remove('active');
            searchModalBackdrop.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }

        function fetchSearchSuggestions(query) {
            if (!searchSuggestionsList) return;
            fetch(`{{ route('api.search-suggestions') }}?q=${encodeURIComponent(query)}`, {
                headers: { 'Accept': 'application/json' }
            })
                .then(res => res.json())
                .then(data => {
                    if (searchSuggestionsLabel) {
                        searchSuggestionsLabel.textContent = data.label || 'Suggestions';
                    }
                    const results = data.results || [];
                    if (results.length === 0) {
                        searchSuggestionsList.innerHTML = `<p style="font-size: 0.875rem; color: var(--color-text-muted); padding: 1.5rem 0; text-align: center;">No matching pieces found for "${escapeHtml(query)}".</p>`;
                        if (searchViewAllWrap) searchViewAllWrap.style.display = 'none';
                        return;
                    }

                    searchSuggestionsList.innerHTML = results.map(item => `
                    <a href="${escapeHtml(item.url)}" class="search-suggestion-item">
                        <img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}">
                        <div class="search-suggestion-meta">
                            <span class="search-suggestion-cat">${escapeHtml(item.category)}</span>
                            <span class="search-suggestion-name">${escapeHtml(item.name)}</span>
                        </div>
                        <span class="search-suggestion-price">${escapeHtml(item.price)}</span>
                    </a>
                `).join('');

                    if (searchViewAllWrap && searchViewAllLink) {
                        if (query.length > 0 && data.search_url) {
                            searchViewAllLink.href = data.search_url;
                            searchViewAllWrap.style.display = 'block';
                        } else {
                            searchViewAllWrap.style.display = 'none';
                        }
                    }
                })
                .catch(() => {
                    searchSuggestionsList.innerHTML = '<p style="font-size: 0.875rem; color: var(--color-text-muted); padding: 1rem 0; text-align: center;">Unable to load suggestions right now.</p>';
                });
        }

        if (searchModalBtn) {
            searchModalBtn.addEventListener('click', openSearchModal);
        }
        if (searchModalClose) {
            searchModalClose.addEventListener('click', closeSearchModal);
        }
        if (searchModalBackdrop) {
            searchModalBackdrop.addEventListener('click', (e) => {
                if (e.target === searchModalBackdrop) {
                    closeSearchModal();
                }
            });
        }
        if (searchPopupInput) {
            searchPopupInput.addEventListener('input', (e) => {
                const q = e.target.value.trim();
                clearTimeout(searchDebounceTimer);
                searchDebounceTimer = setTimeout(() => fetchSearchSuggestions(q), 200);
            });
        }

        // Global AJAX Wishlist Toggle
        function toggleWishlist(productId, btnElement) {
            fetch(`/wishlist/toggle/${productId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
                .then(res => {
                    if (res.status === 401) {
                        window.location.href = "{{ route('login') }}";
                        return;
                    }
                    return res.json();
                })
                .then(data => {
                    if (!data) return;
                    if (data.success) {
                        if (data.added) {
                            btnElement.classList.add('active');
                            btnElement.querySelector('svg').setAttribute('fill', 'var(--color-clay)');
                            btnElement.querySelector('svg').setAttribute('stroke', 'var(--color-clay)');
                        } else {
                            btnElement.classList.remove('active');
                            btnElement.querySelector('svg').setAttribute('fill', 'none');
                            btnElement.querySelector('svg').setAttribute('stroke', 'currentColor');
                        }
                    }
                })
                .catch(err => console.error(err));
        }

        // Global Quick Add to Cart
        function quickAddToCart(productId) {
            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', 1);

            fetch("{{ route('cart.add') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const badge = document.getElementById('cartBadge');
                        if (badge) {
                            badge.textContent = data.items_count;
                            badge.style.display = 'flex';
                        }
                        showToast(data.message);
                    } else {
                        alert(data.message || 'Unable to add item to cart.');
                    }
                })
                .catch(err => console.error(err));
        }

        function showToast(message) {
            const toast = document.createElement('div');
            toast.style.position = 'fixed';
            toast.style.bottom = '90px';
            toast.style.right = '28px';
            toast.style.backgroundColor = 'var(--color-text)';
            toast.style.color = '#FFFFFF';
            toast.style.padding = '0.9rem 1.4rem';
            toast.style.borderRadius = 'var(--radius-sm)';
            toast.style.boxShadow = 'var(--shadow-card)';
            toast.style.zIndex = '9999';
            toast.style.fontSize = '0.875rem';
            toast.style.fontWeight = '500';
            toast.textContent = message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }

        /* ==========================================================================
           Vertical Parallax Depth Engine (High-Performance GPU-Accelerated)
           ========================================================================== */
        (function () {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            const parallaxElements = [];
            const selector = '[data-parallax-speed], .parallax-img, .parallax-layer';

            function registerElements() {
                const elements = document.querySelectorAll(selector);
                parallaxElements.length = 0;

                elements.forEach(el => {
                    const speed = parseFloat(el.getAttribute('data-parallax-speed')) || 0.15;
                    const scale = parseFloat(el.getAttribute('data-parallax-scale')) || 1;
                    const maxOffset = parseFloat(el.getAttribute('data-parallax-max')) || 160;
                    const direction = el.getAttribute('data-parallax-dir') || 'vertical';

                    parallaxElements.push({
                        el,
                        speed,
                        scale,
                        maxOffset,
                        direction,
                        isVisible: true
                    });
                });
            }

            // Viewport intersection observer to avoid computing offscreen elements
            let observer;
            if ('IntersectionObserver' in window) {
                observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        const match = parallaxElements.find(item => item.el === entry.target);
                        if (match) {
                            match.isVisible = entry.isIntersecting;
                        }
                    });
                }, {
                    rootMargin: '120px 0px 120px 0px'
                });
            }

            let ticking = false;
            let windowHeight = window.innerHeight;
            const isMobile = window.innerWidth <= 768;
            const mobileFactor = isMobile ? 0.6 : 1.0;

            function updateParallax() {
                const viewportCenter = windowHeight / 2;

                for (let i = 0; i < parallaxElements.length; i++) {
                    const item = parallaxElements[i];
                    if (!item.isVisible) continue;

                    const rect = item.el.getBoundingClientRect();
                    const elementCenter = rect.top + rect.height / 2;
                    const distanceFromCenter = elementCenter - viewportCenter;

                    let offset = distanceFromCenter * item.speed * mobileFactor;

                    if (item.maxOffset) {
                        offset = Math.max(-item.maxOffset, Math.min(item.maxOffset, offset));
                    }

                    const scaleStr = item.scale !== 1 ? ` scale(${item.scale})` : '';

                    if (item.direction === 'vertical') {
                        item.el.style.transform = `translate3d(0, ${offset.toFixed(2)}px, 0)${scaleStr}`;
                    } else if (item.direction === 'horizontal') {
                        item.el.style.transform = `translate3d(${offset.toFixed(2)}px, 0, 0)${scaleStr}`;
                    }
                }

                ticking = false;
            }

            function requestParallaxTick() {
                if (!ticking) {
                    window.requestAnimationFrame(updateParallax);
                    ticking = true;
                }
            }

            window.addEventListener('scroll', requestParallaxTick, { passive: true });
            window.addEventListener('resize', function () {
                windowHeight = window.innerHeight;
                requestParallaxTick();
            }, { passive: true });

            // Initialize
            registerElements();
            if (observer) {
                parallaxElements.forEach(item => observer.observe(item.el));
            }
            requestParallaxTick();
        })();
    </script>

    @stack('scripts')
</body>

</html>