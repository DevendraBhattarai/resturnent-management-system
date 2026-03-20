@extends('user.layouts.app')

@section('title', 'Menu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-display font-bold text-gray-900 mb-4">Our Menu</h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Discover our delicious selection of freshly prepared dishes made with the finest ingredients
        </p>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <label for="search" class="sr-only">Search</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input
                        type="text"
                        id="search"
                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500"
                        placeholder="Search dishes..."
                        value="{{ request('search') }}"
                    >
                </div>
            </div>

            <!-- Category Filter -->
            <div>
                <select id="category-filter" class="block w-full py-2.5 px-3 border border-gray-300 bg-white rounded-lg focus:ring-primary-500 focus:border-primary-500">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" {{ request('category') === $category->slug ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Sort -->
            <div>
                <select id="sort-filter" class="block w-full py-2.5 px-3 border border-gray-300 bg-white rounded-lg focus:ring-primary-500 focus:border-primary-500">
                    <option value="popular"   {{ request('sort', 'popular') === 'popular'    ? 'selected' : '' }}>Popular</option>
                    <option value="price_low" {{ request('sort') === 'price_low'             ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high"{{ request('sort') === 'price_high'            ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="name"      {{ request('sort') === 'name'                  ? 'selected' : '' }}>Name: A-Z</option>
                </select>
            </div>
        </div>

        <!-- Dietary Filter Tags -->
        <div class="flex flex-wrap gap-2 mt-4" id="dietary-tags">
            <button
                data-diet="vegetarian"
                class="diet-tag inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium transition-colors
                       {{ request('vegetarian') ? 'bg-primary-100 text-primary-800 ring-2 ring-primary-400' : 'bg-gray-100 text-gray-800 hover:bg-gray-200' }}"
            >
                🥗 Vegetarian
            </button>
            <button
                data-diet="vegan"
                class="diet-tag inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium transition-colors
                       {{ request('vegan') ? 'bg-primary-100 text-primary-800 ring-2 ring-primary-400' : 'bg-gray-100 text-gray-800 hover:bg-gray-200' }}"
            >
                🌱 Vegan
            </button>
        </div>
    </div>

    <!-- Loading Spinner (hidden by default) -->
    <div id="loading-indicator" class="hidden flex justify-center items-center py-12">
        <svg class="animate-spin h-8 w-8 text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
        </svg>
        <span class="ml-3 text-gray-500 text-sm">Searching...</span>
    </div>

    <!-- Menu Items Grid (AJAX target) -->
    <div id="menu-results">
        @include('user.menu._items', ['menuItems' => $menuItems])
    </div>
</div>

@push('scripts')
<script>
    // ── State ──────────────────────────────────────────────────────────────────
    const BASE_URL   = "{{ route('user.menu.index') }}";
    const cartItemIds = @json(array_keys(session('cart', []))).map(k => String(k).replace('item_', ''));

    const filters = {
        search:      "{{ request('search', '') }}",
        category:    "{{ request('category', '') }}",
        sort:        "{{ request('sort', 'popular') }}",
        vegetarian:  "{{ request('vegetarian', '') }}",
        vegan:       "{{ request('vegan', '') }}",
    };

    // ── Elements ───────────────────────────────────────────────────────────────
    const searchInput    = document.getElementById('search');
    const categorySelect = document.getElementById('category-filter');
    const sortSelect     = document.getElementById('sort-filter');
    const dietTags       = document.querySelectorAll('.diet-tag');
    const resultsWrapper = document.getElementById('menu-results');
    const loadingEl      = document.getElementById('loading-indicator');

    // ── Debounce helper ────────────────────────────────────────────────────────
    function debounce(fn, delay) {
        let timer;
        return (...args) => {
            clearTimeout(timer);
            timer = setTimeout(() => fn(...args), delay);
        };
    }

    // ── Fetch & Render ─────────────────────────────────────────────────────────
    function buildQueryString() {
        const params = new URLSearchParams();
        if (filters.search)     params.set('search',     filters.search);
        if (filters.category)   params.set('category',   filters.category);
        if (filters.sort)       params.set('sort',        filters.sort);
        if (filters.vegetarian) params.set('vegetarian',  '1');
        if (filters.vegan)      params.set('vegan',       '1');
        return params.toString();
    }

    async function fetchResults() {
        loadingEl.classList.remove('hidden');
        resultsWrapper.classList.add('opacity-40', 'pointer-events-none');

        const qs  = buildQueryString();
        const url = qs ? `${BASE_URL}?${qs}` : BASE_URL;

        try {
            const resp = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html',
                }
            });

            if (!resp.ok) throw new Error(`HTTP ${resp.status}`);

            const html    = await resp.text();
            const parser  = new DOMParser();
            const doc     = parser.parseFromString(html, 'text/html');
            const newGrid = doc.getElementById('menu-results');

            resultsWrapper.innerHTML = newGrid ? newGrid.innerHTML : html;

            // Update browser URL bar without reload
            window.history.replaceState(null, '', url);

            // Re-mark cart buttons
            markCartButtons();
        } catch (err) {
            console.error('Menu fetch error:', err);
        } finally {
            loadingEl.classList.add('hidden');
            resultsWrapper.classList.remove('opacity-40', 'pointer-events-none');
        }
    }

    const debouncedFetch = debounce(fetchResults, 350);

    // ── Event Listeners ────────────────────────────────────────────────────────
    searchInput.addEventListener('input', (e) => {
        filters.search = e.target.value.trim();
        debouncedFetch();
    });

    categorySelect.addEventListener('change', (e) => {
        filters.category = e.target.value;
        fetchResults();
    });

    sortSelect.addEventListener('change', (e) => {
        filters.sort = e.target.value;
        fetchResults();
    });

    dietTags.forEach(btn => {
        btn.addEventListener('click', () => {
            const diet = btn.dataset.diet;          // 'vegetarian' | 'vegan'
            const isActive = !!filters[diet];

            // Toggle filter value
            filters[diet] = isActive ? '' : '1';

            // Toggle visual state
            if (filters[diet]) {
                btn.classList.add('bg-primary-100', 'text-primary-800', 'ring-2', 'ring-primary-400');
                btn.classList.remove('bg-gray-100', 'text-gray-800', 'hover:bg-gray-200');
            } else {
                btn.classList.remove('bg-primary-100', 'text-primary-800', 'ring-2', 'ring-primary-400');
                btn.classList.add('bg-gray-100', 'text-gray-800', 'hover:bg-gray-200');
            }

            fetchResults();
        });
    });

    // ── Cart helpers ───────────────────────────────────────────────────────────
    function markAsInCart(button) {
        button.innerHTML = 'Already in Cart';
        button.disabled  = true;
        button.classList.remove('bg-primary-500', 'hover:bg-primary-600');
        button.classList.add('bg-gray-400', 'cursor-not-allowed');
    }

    function markCartButtons() {
        document.querySelectorAll('[data-item-id]').forEach(button => {
            if (cartItemIds.includes(String(button.dataset.itemId))) {
                markAsInCart(button);
            }
        });
    }

    // Delegate add-to-cart clicks on the dynamic results container
    resultsWrapper.addEventListener('click', (e) => {
        const button = e.target.closest('[data-cart-url]');
        if (!button) return;

        const url = button.dataset.cartUrl;
        addToCart(url, button);
    });

    function addToCart(url, button) {
        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const itemId = button.dataset.itemId;
                if (!cartItemIds.includes(String(itemId))) {
                    cartItemIds.push(String(itemId));
                }
                markAsInCart(button);

                const cartCount = document.getElementById('cart-count');
                if (cartCount) cartCount.textContent = data.cartCount;
            }
        })
        .catch(err => console.error('Cart error:', err));
    }

    // ── Init ───────────────────────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', markCartButtons);
</script>
@endpush
@endsection