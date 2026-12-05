@php
    // ======================================================================
    // MANUAL ICON SETUP:
    // Place your circular icon images inside:
    //   public/images/categories-dropdown/
    // Missing files gracefully fall back to the circular placeholder.
    // ======================================================================

    // SHOP
    $shopRow = [
        ['name' => 'Fashion', 'image' => 'images/categories-dropdown/fashion.png', 'route' => route('home') . '#categories'],
        ['name' => 'Electronics', 'image' => 'images/categories-dropdown/electronics.png', 'route' => route('home') . '#categories'],
        ['name' => 'Groceries', 'image' => 'images/categories-dropdown/groceries.png', 'route' => route('home') . '#categories'],
        ['name' => 'Travel', 'image' => 'images/categories-dropdown/travel.png', 'route' => route('home') . '#categories'],
        ['name' => 'Home & Kitchen', 'image' => 'images/categories-dropdown/home-kitchen.png', 'route' => route('home') . '#categories'],
        ['name' => 'Beauty', 'image' => 'images/categories-dropdown/beauty.png', 'route' => route('home') . '#categories'],
        ['name' => 'Baby & Kids', 'image' => 'images/categories-dropdown/baby-kids.png', 'route' => route('home') . '#categories'],
        ['name' => 'Fine Dine', 'image' => 'images/categories-dropdown/fine-dine.png', 'route' => route('home') . '#categories'],
    ];

    // SERVICES
    $servicesRow = [
        ['name' => 'AC Service', 'image' => 'images/categories-dropdown/ac-service.png', 'route' => route('home') . '#services'],
        ['name' => 'Yoga', 'image' => 'images/categories-dropdown/yoga.png', 'route' => route('home') . '#services'],
        ['name' => 'Advocate', 'image' => 'images/categories-dropdown/advocate.png', 'route' => route('home') . '#services'],
        ['name' => 'Dry Cleaning', 'image' => 'images/categories-dropdown/dry-cleaning.png', 'route' => route('home') . '#services'],
        ['name' => 'Insurance', 'image' => 'images/categories-dropdown/insurance.png', 'route' => route('home') . '#services'],
        ['name' => 'Plumber', 'image' => 'images/categories-dropdown/plumber.png', 'route' => route('home') . '#services'],
        ['name' => 'Tax Lawyer', 'image' => 'images/categories-dropdown/tax-lawyer.png', 'route' => route('home') . '#services'],
        ['name' => 'Advertising', 'image' => 'images/categories-dropdown/advertising.png', 'route' => route('home') . '#services'],
    ];
@endphp

<div class="dropdown-cat-inner">
    <!-- Section 1: SHOP -->
    <div class="dropdown-cat-section">
        <div class="dropdown-cat-section-title">SHOP</div>

        <div class="dropdown-cat-grid">
            @foreach($shopRow as $item)
                <a href="{{ $item['route'] }}" class="cat-drop-item" aria-label="{{ $item['name'] }}">
                    <div class="cat-drop-icon-wrap">
                        @if(!empty($item['image']))
                            <img src="{{ str_starts_with($item['image'], 'http') ? $item['image'] : asset($item['image']) }}"
                                 alt="{{ $item['name'] }}"
                                 class="cat-drop-img"
                                 onerror="this.style.display='none';">
                        @endif
                    </div>
                    <span class="cat-drop-label">{!! $item['name'] === 'Home & Kitchen' ? 'Home &<br>Kitchen' : e($item['name']) !!}</span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Section 2: SERVICES -->
    <div class="dropdown-cat-section dropdown-cat-section-services">
        <div class="dropdown-cat-section-title">SERVICES</div>

        <div class="dropdown-cat-grid">
            @foreach($servicesRow as $item)
                <a href="{{ $item['route'] }}" class="cat-drop-item" aria-label="{{ $item['name'] }}">
                    <div class="cat-drop-icon-wrap">
                        @if(!empty($item['image']))
                            <img src="{{ str_starts_with($item['image'], 'http') ? $item['image'] : asset($item['image']) }}"
                                 alt="{{ $item['name'] }}"
                                 class="cat-drop-img"
                                 onerror="this.style.display='none';">
                        @endif
                    </div>
                    <span class="cat-drop-label">{{ $item['name'] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Section 3: Bottom Footer -->
    <div class="dropdown-cat-footer">
        <a href="{{ route('home') }}#categories" class="dropdown-cat-view-all">
            <span>View all categories</span>
            <span class="view-all-arrow" aria-hidden="true">&rarr;</span>
        </a>
    </div>
</div>
