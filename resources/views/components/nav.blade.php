<!-- Navigation -->
<nav class="gradient-bg shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex-shrink-0 flex items-center">
                    <img class="h-9 w-auto" src="/img/LOGO INOTAL UNTUK BG GELAP.png" alt="Logo">
                </a>
            </div>

            <!-- Nav Links -->
            <div class="flex items-center space-x-6">
                <a href="{{ route('dashboard') }}" 
                   class="text-white font-medium hover:text-yellow-300 transition-colors {{ request()->routeIs('dashboard') ? 'underline' : '' }}">
                   Dashboard
                </a>

                <a href="{{ route('customers') }}" 
                   class="text-white font-medium hover:text-yellow-300 transition-colors {{ request()->routeIs('customers') ? 'underline' : '' }}">
                   Customers
                </a>
            </div>

            <!-- Right Section -->
            <div class="flex items-center space-x-4">
                <!-- Notifications -->
                <div class="relative">
                    <i class="fas fa-bell text-white text-lg cursor-pointer hover:text-yellow-300 transition-colors"></i>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-4 w-4 flex items-center justify-center">3</span>
                </div>
                
                <!-- User Info and Logout -->
                <div class="flex items-center space-x-3">
                    <div class="flex items-center space-x-2">
                        <img class="h-8 w-8 rounded-full border-2 border-white" src="/img/logo.png" alt="Profile">
                        <span class="text-white font-medium">{{ Auth::check() ? Auth::user()->username : 'Guest' }}</span>
                    </div>
                    
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="ml-2 px-3 py-1.5 rounded-md bg-red-500 hover:bg-red-600 text-white text-sm font-medium transition-colors duration-200 flex items-center space-x-1">
                            <i class="fas fa-sign-out-alt text-xs"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>
