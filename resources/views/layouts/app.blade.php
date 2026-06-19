<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PO Tracker</title>
    <meta name="description" content="Detailed audience segment analysis with sales, products, and demographic insights.">
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@100..900&display=swap" rel="stylesheet">

    <!-- tom-select -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
    @stack('scripts')

    <!-- Leaflet JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script src="{{ asset('js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js" onload="window.lucideLoaded=true; if(window.initLucide) window.initLucide();"></script>
    <script>
    window.initLucide = function() { if(window.lucide) lucide.createIcons(); };
    document.addEventListener('DOMContentLoaded', function() { if(window.lucideLoaded) window.initLucide(); });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style type="text/tailwindcss">
    :root {
        --primary: #1d9705;
        --primary-hover: #d9370e;
        --foreground: #080C1A;
        --secondary: #6A7686;
        --muted: #EFF2F7;
        --border: #F3F4F3;
        --card-grey: #F1F3F6;
        --card-message: #C9E6FC;
        --success: #30B22D;
        --success-light: #DCFCE7;
        --error: #ED6B60;
        --error-light: #FEE2E2;
        --warning: #FED71F;
        --warning-light: #FEF9C3;
        --font-sans: 'Lexend Deca', sans-serif;
    }
    @theme inline {
        --color-primary: var(--primary);
        --color-primary-hover: var(--primary-hover);
        --color-foreground: var(--foreground);
        --color-secondary: var(--secondary);
        --color-muted: var(--muted);
        --color-border: var(--border);
        --color-card-grey: var(--card-grey);
        --color-success: var(--success);
        --color-success-light: var(--success-light);
        --color-error: var(--error);
        --color-error-light: var(--error-light);
        --color-warning: var(--warning);
        --color-warning-light: var(--warning-light);
        --font-sans: var(--font-sans);
        --radius-card: 24px;
        --radius-button: 50px;
    }
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="font-sans bg-white min-h-screen overflow-x-hidden">

    <!-- Mobile Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/80 z-40 lg:hidden hidden" onclick="toggleSidebar()"></div>

    <div class="flex h-screen max-h-screen flex-1 bg-muted overflow-hidden">
        <!-- SIDEBAR -->
        @include('components.sidebar')

        
        <!-- MAIN CONTENT -->
        <main class="flex-1 lg:ml-[280px] flex flex-col bg-white min-h-screen overflow-x-hidden">
            <!--NAVBAR-->
            @include('components.navbar')

            <div class="flex-1 bg-muted overflow-y-auto p-5 md:p-8">
            <!--CONTENT-->
            @yield('content')
            </div>
        </main>
    </div>

    <!-- Search Modal -->
    <div id="search-modal" class="fixed inset-0 bg-black/50 z-[100] hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-2xl max-h-[80vh] overflow-hidden shadow-2xl">
        <div class="p-4 border-b border-border">
        <div class="flex items-center gap-3 bg-muted rounded-xl px-4">
            <i data-lucide="search" class="size-5 text-secondary"></i>
            <input type="text" id="search-input" placeholder="Search audiences, products, or reports..." class="flex-1 py-3 bg-transparent outline-none text-foreground placeholder:text-secondary">
            <button onclick="closeSearchModal()" class="p-1 hover:bg-gray-200 rounded-full cursor-pointer">
            <i data-lucide="x" class="size-4 text-secondary"></i>
            </button>
        </div>
        </div>
        <div class="p-4 overflow-y-auto max-h-[60vh]">
        <p class="text-sm text-secondary mb-3">Recent searches</p>
        <div class="flex flex-col gap-2">
            <a href="#" class="flex items-center gap-3 p-3 rounded-xl hover:bg-muted transition-all cursor-pointer">
            <div class="size-10 bg-primary/10 rounded-xl flex items-center justify-center">
                <i data-lucide="users" class="size-5 text-primary"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-medium text-foreground truncate">Young Professionals</p>
                <p class="text-sm text-secondary truncate">Audience Segment</p>
            </div>
            </a>
        </div>
        </div>
    </div>
    </div>

    <!-- Page Not Found Modal -->
    <div id="page-not-found-modal" class="fixed inset-0 bg-black/50 z-[100] hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-card p-6 max-w-sm w-full text-center">
        <div class="w-16 h-16 bg-warning-light rounded-full flex items-center justify-center mx-auto mb-4">
        <i data-lucide="alert-triangle" class="w-8 h-8 text-warning-dark"></i>
        </div>
        <h3 class="text-foreground text-xl font-bold mb-2">Page Not Available</h3>
        <p class="text-gray-500 text-sm mb-6">This page hasn't been created yet. Generate it using the chat!</p>
        <button onclick="closePageNotFoundModal()" class="w-full px-4 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200 cursor-pointer">
        Got it
        </button>
    </div>
    </div>


</body>

<script src="{{ asset('js/main.js') }}"></script>

</html>