    <aside id="sidebar" class="flex flex-col w-[280px] shrink-0 h-screen fixed inset-y-0 left-0 z-50 bg-white border-r border-border transform -translate-x-full lg:translate-x-0 transition-transform duration-300 overflow-hidden">
        <!-- Top Bar -->
        <div class="flex items-center justify-between border-b border-border h-[90px] px-5 gap-3">
            <div class="flex items-center gap-3">
                <div class="w-11 h-9 bg-primary rounded-xl flex items-center justify-center">
                    <i data-lucide="app-window" class="w-5 h-5 text-white"></i>
                </div>
                <h1 class="font-semibold text-xl">Doc Tracker</h1>
            </div>
            <button onclick="toggleSidebar()" class="lg:hidden size-11 flex shrink-0 bg-white rounded-xl p-[10px] items-center justify-center ring-1 ring-border hover:ring-primary transition-all duration-300 cursor-pointer">
                <i data-lucide="x" class="size-6 text-secondary"></i>
            </button>
        </div>

        <!-- Navigation -->
        <div class="flex flex-col p-5 pb-28 gap-6 overflow-y-auto flex-1">
            <div class="flex flex-col gap-4">
                <h3 class="font-medium text-sm text-secondary">Main Menu</h3>
                <div class="flex flex-col gap-1">

                    <a href="{{ route('dashboard') }}" class="group cursor-pointer">
                        <div class="flex items-center rounded-xl p-4 gap-3 
                            {{ request()->routeIs('dashboard.*') ? 'bg-muted' : 'bg-white' }}
                            group-hover:bg-muted transition-all duration-300">
                            
                            <i data-lucide="layout-dashboard" 
                            class="size-6 {{ request()->routeIs('dashboard.*') ? 'text-foreground' : 'text-secondary' }}"></i>
                            
                            <span class="font-semibold 
                            {{ request()->routeIs('dashboard.*') ? 'text-foreground' : 'text-secondary' }}">
                            Dashboard
                            </span>
                        </div>
                    </a>

                    <a href="{{ route('vendors.index') }}" class="group cursor-pointer">
                        <div class="flex items-center rounded-xl p-4 gap-3 
                            {{ request()->routeIs('vendors.*') ? 'bg-muted' : 'bg-white' }}
                            group-hover:bg-muted transition-all duration-300">
                            
                            <i data-lucide="notebook-tabs" 
                            class="size-6 {{ request()->routeIs('vendors.*') ? 'text-foreground' : 'text-secondary' }}"></i>
                            
                            <span class="font-semibold 
                            {{ request()->routeIs('vendors.*') ? 'text-foreground' : 'text-secondary' }}">
                            Vendor
                            </span>
                        </div>
                    </a>

                    <a href="{{ route('purchase-requests.index') }}" class="group cursor-pointer">
                        <div class="flex items-center rounded-xl p-4 gap-3 
                            {{ request()->routeIs('purchase-requests.*') ? 'bg-muted' : 'bg-white' }}
                            group-hover:bg-muted transition-all duration-300">
                            
                            <i data-lucide="clipboard-clock" 
                            class="size-6 {{ request()->routeIs('purchase-requests.*') ? 'text-foreground' : 'text-secondary' }}"></i>
                            
                            <span class="font-semibold 
                            {{ request()->routeIs('purchase-requests.*') ? 'text-foreground' : 'text-secondary' }}">
                            PO Requests
                            </span>
                        </div>
                    </a>

                </div>
            </div>
        </div>

        <!-- Bottom Help -->
        <div class="absolute bottom-0 left-0 w-[280px]">
            <div class="flex items-center justify-between border-t bg-white border-border p-5 gap-3">
                <div class="min-w-0">
                    <p class="font-semibold text-foreground">Need help?</p>
                    <a href="#" class="cursor-pointer"><span class="text-sm text-secondary hover:text-primary hover:underline">Contact support</span></a>
                </div>
                <div class="size-11 bg-primary/10 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i data-lucide="message-circle-question" class="size-6 text-primary"></i>
                </div>
            </div>
        </div>
    </aside>