@extends('layouts.app')

@section('content')

<div class="flex-1 overflow-y-auto p-5 md:p-8 scrollbar-hide">

    <div class="max-w-5xl mx-auto">

        <!-- Page Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-foreground mb-1">
                    Create Purchase Request
                </h1>
                <p class="text-secondary text-sm md:text-base">
                    Create a new purchase request for vendor procurement.
                </p>
            </div>

            <a href="{{ route('purchase-requests.index') }}"
               class="flex items-center justify-center gap-2 px-5 py-2.5 ring-1 ring-border hover:ring-primary rounded-2xl text-foreground font-semibold transition-all duration-300 bg-white w-fit">
                <i data-lucide="arrow-left" class="size-5"></i>
                <span>Back to List</span>
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-3xl border border-border shadow-sm overflow-hidden">

            <form
                action="{{ route('purchase-requests.store') }}"
                method="POST"
                id="createPurchaseRequestForm"
                class="p-6 md:p-8 flex flex-col gap-8"
            >
                @csrf

                <!-- Request Information -->
                <div>
                    <h3 class="text-lg font-bold text-foreground mb-4 flex items-center gap-2">
                        <i data-lucide="file-text" class="size-5 text-primary"></i>
                        Request Information
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Vendor -->
                        <div class="md:col-span-2 flex flex-col gap-2">

                            <div class="flex flex-col gap-2">

                                <label class="text-sm font-medium text-foreground">
                                    Vendor
                                    <span class="text-error">*</span>
                                </label>

                                <select
                                    id="vendor_id"
                                    name="vendor_id"
                                    required
                                >
                                    <option value="">Select Vendor</option>

                                    @foreach($vendors as $vendor)
                                        <option value="{{ $vendor->id }}">
                                            {{ $vendor->vendor_code }} - {{ $vendor->name }}
                                        </option>
                                    @endforeach
                                </select>

                            </div>

                            @error('vendor_id')
                                <p class="text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Period -->
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-medium text-foreground">
                                Period
                            </label>

                            <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-center gap-2">
                                <i data-lucide="calendar" class="size-5 text-secondary"></i>

                                <input
                                    type="month"
                                    name="period"
                                    value="{{ old('period') }}"
                                    class="w-full bg-transparent outline-none font-medium text-foreground"
                                >
                            </div>

                            @error('period')
                                <p class="text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Location -->
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-medium text-foreground">
                                Location
                            </label>

                            <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-center gap-2">
                                <i data-lucide="map-pin" class="size-5 text-secondary"></i>

                                <input
                                    type="text"
                                    name="location"
                                    value="{{ old('location') }}"
                                    placeholder="Jakarta"
                                    class="w-full bg-transparent outline-none font-medium text-foreground"
                                >
                            </div>

                            @error('location')
                                <p class="text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <hr class="border-border">

                <!-- Request Details -->
                <div>

                    <h3 class="text-lg font-bold text-foreground mb-4 flex items-center gap-2">
                        <i data-lucide="clipboard-list" class="size-5 text-primary"></i>
                        Request Details
                    </h3>

                    <div class="grid grid-cols-1 gap-6">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- TOP -->
                             <!-- Terms of Payment -->
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-medium text-foreground">
                                    Terms of Payment
                                </label>

                                <!-- Select -->
                                <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-center gap-3">

                                    <i data-lucide="wallet" class="size-5 text-secondary shrink-0"></i>

                                    <select name="top" class="w-full bg-transparent outline-none text-secondary font-medium appearance-none cursor-pointer" required>
                                        <option value="">Select Terms of Payment</option>

                                        <option value="Advance Payment" {{ old('top') == 'Advance Payment' ? 'selected' : '' }}>
                                            Advance Payment
                                        </option>

                                        <optionvalue="30 Days" {{ old('top') == '30 Days' ? 'selected' : '' }} >
                                            30 Days
                                        </option>

                                        <option value="60 Days" {{ old('top') == '60 Days' ? 'selected' : '' }} >
                                            60 Days
                                        </option>

                                        <option value="50% DP – 50% before goods and invoice delivery" {{ old('top') == '50% DP – 50% before goods and invoice delivery' ? 'selected' : '' }}>
                                            50% DP – 50% before goods and invoice delivery
                                        </option>

                                    </select>

                                    <i data-lucide="chevron-down"  class="size-4 text-secondary shrink-0"></i>

                                </div>
                            </div>
                            <!-- <div class="flex flex-col gap-2 ">
                                <label class="text-sm font-medium text-foreground">
                                    Terms of Payment
                                </label>
    
                                <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-center gap-2">
                                    <i data-lucide="wallet" class="size-5 text-secondary"></i>
    
                                    <input
                                        type="text"
                                        name="top"
                                        value="{{ old('top') }}"
                                        placeholder="30 Days"
                                        class="w-full bg-transparent outline-none font-medium text-foreground"
                                    >
                                </div>
                            </div> -->
    
                            <!-- Delivery Time -->
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-medium text-foreground">
                                    Delivery Time
                                </label>
    
                                <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-center gap-2">
                                    <i data-lucide="clock-3" class="size-5 text-secondary"></i>
    
                                    <input
                                        type="text"
                                        name="delivery_time"
                                        value="{{ old('delivery_time') }}"
                                        placeholder="7 Working Days"
                                        class="w-full bg-transparent outline-none font-medium text-foreground"
                                    >
                                </div>
                            </div>
                        </div>

                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- Delivery Place -->
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-medium text-foreground">
                                    Delivery Place
                                </label>
    
                                <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-center gap-2">
                                    <i data-lucide="truck" class="size-5 text-secondary"></i>
    
                                    <input
                                        type="text"
                                        name="delivery_place"
                                        value="{{ old('delivery_place') }}"
                                        placeholder="Warehouse Jakarta"
                                        class="w-full bg-transparent outline-none font-medium text-foreground"
                                    >
                                </div>
                            </div>

                            <!-- Amount -->
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-medium text-foreground">
                                    Amount
                                </label>
    
                                <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-center gap-2">
                                    <i data-lucide="dollar-sign" class="size-5 text-secondary"></i>
    
                                    <input
                                        type="text"
                                        name="amount"
                                        value="{{ old('amount') }}"
                                        placeholder="Total Amount"
                                        class="w-full bg-transparent outline-none font-medium text-foreground"
                                    >
                                </div>
                            </div>
    
                        </div>

                        <!-- Remarks -->
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-medium text-foreground">
                                Remarks
                            </label>

                            <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-start gap-2">
                                <i data-lucide="message-square" class="size-5 text-secondary mt-1"></i>

                                <textarea
                                    name="description"
                                    rows="4"
                                    placeholder="Additional information..."
                                    class="w-full bg-transparent outline-none font-medium text-foreground"
                                >{{ old('description') }}</textarea>
                            </div>
                        </div>

                    </div>

                </div>

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-border">

                    <a href="{{ route('purchase-requests.index') }}"
                       class="w-full sm:w-auto px-6 py-3.5 ring-1 ring-border hover:ring-primary rounded-full text-foreground font-semibold transition-all duration-300 text-center bg-white">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="w-full sm:w-auto px-8 py-3.5 bg-primary text-white rounded-full font-bold hover:bg-primary-hover transition-all duration-300 flex items-center justify-center gap-2 shadow-lg shadow-primary/20"
                    >
                        <i data-lucide="save" class="size-5"></i>
                        <span>Save</span>
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@push('scripts')
<script>

document.addEventListener('DOMContentLoaded', function () {

    new TomSelect('#vendor_id', {
        create: false,
        placeholder: 'Search Vendor...',
        maxOptions: 1000,
    });

});

</script>
@endpush

@endsection