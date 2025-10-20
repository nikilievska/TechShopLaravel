<nav x-data="{ open: false }" class="border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Left Side -->
            <div class="flex items-center space-x-8">
                <!-- Logo -->
                <div class="shrink-0">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>
                
                <!-- Navigation Links -->
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('TechShop') }}
                </x-nav-link>
                <x-nav-link :href="route('dashboard')">
                    {{ __('Products') }}
                </x-nav-link>

                <x-nav-link :href="'#footer'">
                    {{ __('About') }}
                </x-nav-link>
                
                <!-- Dropdown for Categories -->
                <div x-data="{ selected: 'Categories' }">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 focus:outline-none">
                                <span x-text="selected"></span>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            @foreach($categories as $category)
                                <!-- Remove the @click that updates the 'selected' text, so the button doesn't change -->
                                <x-dropdown-link :href="route('product.category', $category->id)">
                                    {{ $category->name }}
                                </x-dropdown-link>
                            @endforeach
                        </x-slot>
                    </x-dropdown>
                </div>

                <x-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-nav-link>
            </div>

            <!-- Right Side -->
            <div class="flex items-center space-x-4">
                <!-- Search Form -->
                <form action="{{ route('product.search') }}" method="GET" class="d-flex position-relative search-container">
                    <input type="text" name="query" class="form-control rounded-pill px-4" placeholder="Search" required>
                    <button type="submit" class="btn position-absolute end-0 top-50 translate-middle-y rounded-circle search-btn">
                        <img src="{{ asset('images/searchbtn.jpeg') }}" alt="Search" class="search-icon">
                    </button>
                </form>

                <a href="{{ route('cart.index') }}" class="inline-flex items-center">
                    <img src="{{ asset('images/cartbtn.png') }}" alt="Cart" class="cart-icon">
                </a>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-button">Log out</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<style>
    form {
        max-width: 300px; 
    }

    .search-btn {
        width: 40px;
        height: 40px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        overflow: hidden; 
        border-radius: 50%;
    }

    .search-icon {
        width: 100%;  
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        transition: transform 0.2s ease-in-out; 
    }

    .search-container {
        position: absolute;
        left: -250px; 
    }

    .search-btn:hover .search-icon {
        transform: scale(1.1); 
    }

    .cart-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        padding: 5px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .cart-icon:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        cursor: pointer;
    }

    .logout-button {
        padding: 10px 20px;
        color: black;
        font-weight: bold;
        border-radius: 50px; 
        border: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .logout-button:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    nav {
        background-color: #4f3b78; 
    }

    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }
</style>
