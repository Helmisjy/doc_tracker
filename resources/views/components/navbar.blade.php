<!-- Top Header -->
     <div class="flex items-center justify-between w-full h-[90px] shrink-0 border-b border-border bg-white px-5 md:px-8">
         <button onclick="toggleSidebar()" class="lg:hidden size-11 flex items-center justify-center rounded-xl ring-1 ring-border hover:ring-primary transition-all duration-300 cursor-pointer">
             <i data-lucide="menu" class="size-6 text-foreground"></i>
         </button>
         
         <!-- Breadcrumbs -->
         <div class="hidden md:flex items-center gap-2 text-sm">
             <a href="#" class="text-secondary hover:text-primary">Main Menu</a>
             <i data-lucide="chevron-right" class="size-4 text-secondary"></i>

            @yield('breadcrumbs')

         </div>

         <!-- Right Actions -->

        <div class="relative">
            <button onclick="toggleProfileMenu()" class="hidden md:flex items-center gap-3 pl-3 border-l border-border cursor-pointer">
                
                <div class="text-right">
                    <p class="font-semibold text-foreground text-sm">{{ Auth::user()->name }}</p>
                    <p class="text-secondary text-xs">{{ Auth::user()->email }}</p>
                </div>

                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop"
                    class="size-11 rounded-full object-cover ring-2 ring-border">

            </button>

            <!-- Dropdown -->
            <div id="profileMenu"
                class="hidden absolute right-0 mt-3 w-48 bg-white rounded-xl shadow-lg border border-border overflow-hidden z-50">

                <a href="/profile"
                class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-gray-100">
                <i data-lucide="user" class="size-4"></i>
                Update Profile
                </a>

                <a href="/change-password"
                class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-gray-100">
                <i data-lucide="lock" class="size-4"></i>
                Change Password
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-2 px-4 py-3 text-sm text-red-600 hover:bg-red-50">
                        <i data-lucide="log-out" class="size-4"></i>
                        Logout
                    </button>
                </form>

            </div>
        </div>
        <!-- <div class="flex items-center gap-3">
            <button onclick="openSearchModal()" class="size-11 flex items-center justify-center rounded-xl ring-1 ring-border hover:ring-primary transition-all duration-300 cursor-pointer">
                <i data-lucide="search" class="size-6 text-secondary"></i>
            </button>
            <button class="size-11 flex items-center justify-center rounded-xl ring-1 ring-border hover:ring-primary transition-all duration-300 cursor-pointer relative">
                <i data-lucide="bell" class="size-6 text-secondary"></i>
                <span class="absolute -top-1 -right-1 h-5 px-1.5 rounded-full bg-error text-white text-xs font-medium flex items-center justify-center">2</span>
            </button>
            <div class="hidden md:flex items-center gap-3 pl-3 border-l border-border">
                <div class="text-right">
                    <p class="font-semibold text-foreground text-sm">Administrator</p>
                    <p class="text-secondary text-xs">HR Manager</p>
                </div>
                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop" alt="Profile" class="size-11 rounded-full object-cover ring-2 ring-border">
            </div>
        </div> -->
     </div>

<!-- script -->
<script>
    function toggleProfileMenu() {
        const menu = document.getElementById("profileMenu");
        menu.classList.toggle("hidden");
    }

    // close when click outside
    document.addEventListener("click", function(event) {
        const menu = document.getElementById("profileMenu");
        if (!event.target.closest(".relative")) {
            menu.classList.add("hidden");
        }
    });
</script>