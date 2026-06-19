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
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-6">

<div class="w-full max-w-lg">

    <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">

        {{-- Header --}}
        <div class="bg-green-600 px-8 py-8 text-center">

            <div class="mx-auto w-20 h-20 bg-white rounded-full flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-10 h-10 text-green-600"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <h1 class="text-2xl font-bold text-white mt-4">
                Purchase Order Uploaded
            </h1>

            <p class="text-green-100 mt-2">
                This upload link has already been used successfully.
            </p>

        </div>

        {{-- Content --}}
        <div class="p-8 text-center">

            <div class="rounded-2xl bg-green-50 border border-green-200 p-5">

                <p class="text-slate-700">
                    Thank you.
                </p>

                <p class="text-slate-700 mt-2">
                    The Purchase Order document has been received and recorded in our system.
                </p>

            </div>

            @if(isset($purchaseOrder))
                <div class="mt-6 text-left bg-slate-50 rounded-2xl p-5 border border-slate-200">

                    <h3 class="font-semibold text-slate-800 mb-3">
                        Upload Information
                    </h3>

                    <div class="space-y-2 text-sm">

                        <div class="flex justify-between">
                            <span class="text-slate-500">PO Number</span>
                            <span class="font-medium">
                                {{ $purchaseOrder->po_number }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-slate-500">Uploaded At</span>
                            <span class="font-medium">
                                {{ $purchaseOrder->created_at->format('d M Y H:i') }}
                            </span>
                        </div>

                    </div>

                </div>
            @endif

            <div class="mt-8 text-xs text-slate-500">
                PO Tracker System
            </div>

        </div>

    </div>

</div>

</body>