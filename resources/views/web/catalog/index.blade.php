@extends('layouts.app')

@section('title', 'All Earthen Collections | Oréon Living')
@section('meta_description', 'Explore handcrafted terracotta water pots, botanical planters, and pure clay cookware for modern living.')

@section('content')
    @php
        $activeFilterCount = (request()->filled('category') ? 1 : 0)
            + (request()->filled('min_price') || request()->filled('max_price') ? 1 : 0)
            + (request('in_stock') === '1' ? 1 : 0);
    @endphp
    <div class="container section-tight">
        <!-- Breadcrumb -->
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span class="breadcrumb-separator">/</span>
            <span>Shop All</span>
        </nav>

        <!-- Header -->
        <div class="flex justify-between items-center" style="margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1 style="font-size: clamp(2rem, 3.5vw, 2.75rem);">Earthen Collections</h1>
                <p class="text-muted" style="margin-top: 0.25rem;">Showing {{ $products->total() }} pieces handcrafted from natural terracotta</p>
            </div>

            <!-- Sorting -->
            <form method="GET" action="{{ route('shop.index') }}" id="sortForm">
                @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                @if(request('min_price')) <input type="hidden" name="min_price" value="{{ request('min_price') }}"> @endif
                @if(request('max_price')) <input type="hidden" name="max_price" value="{{ request('max_price') }}"> @endif
                @if(request('in_stock')) <input type="hidden" name="in_stock" value="{{ request('in_stock') }}"> @endif

                <div class="flex items-center gap-1">
                    <label for="sortSelect" style="font-size: 0.8125rem; color: var(--color-text-muted); font-weight: 500;">Sort By:</label>
                    <select name="sort" id="sortSelect" onchange="this.form.submit()" class="form-control" style="width: auto; padding: 0.5rem 1rem; font-size: 0.875rem;">
                        <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest Arrivals</option>
                        <option value="bestseller" {{ $sort === 'bestseller' ? 'selected' : '' }}>Bestsellers</option>
                        <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </div>
            </form>
        </div>

        <!-- Collapsible Filter Dropdown (Single Contained Tile) -->
        <div class="filter-dropdown-wrapper" id="filterDropdown">
            <div class="filter-dropdown-header">
                <button type="button" class="filter-dropdown-trigger" id="filterDropdownBtn" aria-expanded="false" aria-controls="filterDropdownPanel">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="6" x2="20" y2="6"></line><line x1="7" y1="12" x2="17" y2="12"></line><line x1="10" y1="18" x2="14" y2="18"></line></svg>
                    <span>Filter Pieces by Category &amp; Price</span>
                    @if($activeFilterCount > 0)
                        <span class="badge badge-clay">{{ $activeFilterCount }}</span>
                    @endif
                    <svg class="filter-dropdown-chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </button>

                @if($activeFilterCount > 0)
                    <a href="{{ route('shop.index') }}" style="font-size: 0.8125rem; color: var(--color-clay); text-decoration: underline; font-weight: 500;">Reset All Filters</a>
                @endif
            </div>

            <div class="filter-dropdown-panel" id="filterDropdownPanel">
                <div class="filter-dropdown-grid">
                    <!-- Categories Filter -->
                    <div>
                        <h5 style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-text-muted); margin-bottom: 0.75rem; font-weight: 700;">Category</h5>
                        <ul class="filter-cat-list">
                            <li>
                                <a href="{{ route('shop.index', array_merge(request()->except('category', 'page'))) }}" class="filter-cat-pill {{ !request('category') ? 'active' : '' }}">
                                    All Categories
                                </a>
                            </li>
                            @foreach($categories as $cat)
                                <li>
                                    <a href="{{ route('shop.index', array_merge(request()->except('category', 'page'), ['category' => $cat->slug])) }}" class="filter-cat-pill {{ request('category') === $cat->slug ? 'active' : '' }}">
                                        <span>{{ $cat->name }}</span>
                                        <span style="opacity: 0.75; font-size: 0.75rem;">({{ $cat->products()->count() }})</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Price Filter -->
                    <form method="GET" action="{{ route('shop.index') }}">
                        @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                        @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

                        <h5 style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-text-muted); margin-bottom: 0.75rem; font-weight: 700;">Price Range (₹)</h5>
                        <div class="flex gap-1" style="margin-bottom: 0.75rem;">
                            <input type="number" name="min_price" min="0" placeholder="Min" value="{{ request('min_price') }}" class="form-control" style="padding: 0.45rem 0.65rem; font-size: 0.8125rem;">
                            <input type="number" name="max_price" min="0" placeholder="Max" value="{{ request('max_price') }}" class="form-control" style="padding: 0.45rem 0.65rem; font-size: 0.8125rem;">
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm btn-block">Apply Price</button>
                    </form>

                    <!-- Stock Filter -->
                    <form method="GET" action="{{ route('shop.index') }}">
                        @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                        @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif
                        @if(request('min_price')) <input type="hidden" name="min_price" value="{{ request('min_price') }}"> @endif
                        @if(request('max_price')) <input type="hidden" name="max_price" value="{{ request('max_price') }}"> @endif

                        <h5 style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-text-muted); margin-bottom: 0.75rem; font-weight: 700;">Availability</h5>
                        <label style="display: inline-flex; align-items: center; gap: 0.55rem; font-size: 0.875rem; cursor: pointer; padding: 0.5rem 0.85rem; background: var(--color-surface-subtle); border: 1px solid var(--color-border); border-radius: var(--radius-sm);">
                            <input type="checkbox" name="in_stock" value="1" {{ request('in_stock') === '1' ? 'checked' : '' }} onchange="this.form.submit()" style="accent-color: var(--color-clay); width: 16px; height: 16px;">
                            <span>In Stock Only</span>
                        </label>
                    </form>
                </div>
            </div>
        </div>

        <!-- Products Listing -->
        <div>
            @if($products->isEmpty())
                <div style="background-color: var(--color-surface); border: 1px solid var(--color-border); padding: 4rem 2rem; border-radius: var(--radius-sm); text-align: center;">
                    <h3 style="margin-bottom: 0.5rem;">No Pieces Found</h3>
                    <p class="text-muted" style="margin-bottom: 1.5rem;">Try adjusting your selected filters or price range.</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-secondary">Clear All Filters</a>
                </div>
            @else
                <div class="product-grid">
                    @foreach($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <!-- Pagination -->
                <div style="margin-top: 3.5rem; display: flex; justify-content: center;">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        (function() {
            const wrapper = document.getElementById('filterDropdown');
            const btn = document.getElementById('filterDropdownBtn');
            if (!wrapper || !btn) return;

            btn.addEventListener('click', function() {
                const isOpen = wrapper.classList.toggle('open');
                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            document.addEventListener('click', function(e) {
                if (wrapper.classList.contains('open') && !wrapper.contains(e.target)) {
                    wrapper.classList.remove('open');
                    btn.setAttribute('aria-expanded', 'false');
                }
            });
        })();
    </script>
@endsection