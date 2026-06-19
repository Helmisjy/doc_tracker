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
<div class="min-h-screen bg-slate-100 flex items-center justify-center p-6">
    
    {{-- Card --}}
    <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
    
        {{-- Header --}}
        <div class="px-8 py-6 border-b bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
            <h1 class="text-2xl font-bold">
                Purchase Order Upload
            </h1>
    
            <p class="text-sm text-blue-100 mt-1">
                Upload your Purchase Order document.
            </p>
        </div>
    
        {{-- Content --}}
        <div class="p-8">
    
            @if(session('success'))
                <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif
    
            @if($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-700">
                    <ul class="list-disc ml-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
    
            <form
                action="{{ route('po.upload.submit', $uploadToken->token) }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-6"
            >
                @csrf
    
                {{-- PO Number --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        PO Number
                    </label>
    
                    <input
                        type="text"
                        name="po_number"
                        value="{{ old('po_number') }}"
                        required
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                        placeholder="Enter PO Number"
                    >
                </div>
    
                {{-- File Upload --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Purchase Order File
                    </label>
    
                    <label
                        for="po_file"
                        class="flex items-center justify-center w-full h-40 border-2 border-dashed border-slate-300 rounded-2xl cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition"
                    >
                        <div class="text-center">
                            <div class="text-4xl mb-2">
                                📄
                            </div>
    
                            <p class="font-medium text-slate-700">
                                Click to select PDF
                            </p>
    
                            <p class="text-sm text-slate-500">
                                PDF only
                            </p>
    
                            <p
                                id="selectedFile"
                                class="mt-2 text-blue-600 font-medium"
                            ></p>
                        </div>
                    </label>
    
                    <input
                        id="po_file"
                        type="file"
                        name="po_file"
                        accept=".pdf"
                        required
                        class="hidden"
                    >
                </div>
    
                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-2xl transition duration-200 shadow-lg"
                >
                    Upload Purchase Order
                </button>
            </form>
    
        </div>
    </div>
    
    <p class="text-center text-xs text-slate-500 mt-4">
        PO Tracker System
    </p>
</div>



<script>
document
    .getElementById('po_file')
    .addEventListener('change', function () {

        const fileName =
            this.files.length
                ? this.files[0].name
                : '';

        document.getElementById(
            'selectedFile'
        ).textContent = fileName;
    });
</script>
</body>
</html>

@endsection