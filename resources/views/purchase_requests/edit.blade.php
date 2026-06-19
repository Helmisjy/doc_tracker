@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto py-6">

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <div class="size-10 bg-primary/10 rounded-xl flex items-center justify-center">
                    <i data-lucide="edit-3" class="size-5 text-primary"></i>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-foreground">
                    Edit Purchase Request
                </h1>
            </div>
            <p class="text-secondary text-sm md:text-base">
                Update details for <span class="font-semibold text-foreground">#{{ $purchaseRequest->request_no }}</span>
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('purchase-requests.show', $purchaseRequest) }}"
               class="flex items-center justify-center gap-2 px-4 py-2.5 ring-1 ring-border hover:ring-primary rounded-2xl text-foreground font-semibold transition-all duration-300 cursor-pointer hover:bg-muted">
                <i data-lucide="arrow-left" class="size-5"></i>
                <span>Cancel</span>
            </a>
        </div>
    </div>

    @if(session('error'))
        <div class="mb-6 p-4 rounded-2xl bg-error-light border border-error/20 text-error flex items-start gap-3">
            <i data-lucide="alert-circle" class="size-5 shrink-0 mt-0.5"></i>
            <div>
                <p class="font-semibold">Error</p>
                <p class="text-sm">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <form
        action="{{ route('purchase-requests.update', $purchaseRequest) }}"
        method="POST"
        class="space-y-6"
    >
        @csrf
        @method('PUT')

        <!-- Vendor & Period Section -->
        <div class="bg-white rounded-3xl border border-border p-6">
            <div class="flex items-center gap-3 mb-6">
                <i data-lucide="building-2" class="size-5 text-primary"></i>
                <h2 class="text-lg font-bold text-foreground">Vendor & Period Information</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


            {{-- Vendor --}}
            <div>
                <label class="block text-sm font-semibold text-foreground mb-2 flex items-center gap-2">
                    <i data-lucide="store" class="size-4 text-primary"></i>
                    Vendor
                </label>

                <div class="relative">
                    <select
                        name="vendor_id"
                        class="w-full px-4 py-2.5 rounded-xl border border-border bg-muted text-foreground placeholder:text-secondary focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all disabled:opacity-60"
                        required
                        disabled
                    >
                        <option value="{{ $purchaseRequest->vendor_id }}">
                            {{ $purchaseRequest->vendor->name }}
                        </option>
                    </select>
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary pointer-events-none">
                        <i data-lucide="lock" class="size-4"></i>
                    </span>
                </div>

                <input type="hidden" name="vendor_id" value="{{ $purchaseRequest->vendor_id }}">

                <p class="text-xs text-secondary mt-2 flex items-center gap-1">
                    <i data-lucide="info" class="size-3"></i>
                    Vendor tidak dapat diubah setelah pembuatan
                </p>

                @error('vendor_id')
                    <p class="text-error text-sm mt-2 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="size-3"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Period --}}
            <div>
                <label class="block text-sm font-semibold text-foreground mb-2 flex items-center gap-2">
                    <i data-lucide="calendar" class="size-4 text-primary"></i>
                    Period
                </label>

                <input
                    type="month"
                    name="period"
                    value="{{ old('period', $purchaseRequest->period) }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-border bg-white text-foreground placeholder:text-secondary focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all"
                    required
                >

                @error('period')
                    <p class="text-error text-sm mt-2 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="size-3"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Location --}}
            <div>
                <label class="block text-sm font-semibold text-foreground mb-2 flex items-center gap-2">
                    <i data-lucide="map-pin" class="size-4 text-primary"></i>
                    Lokasi
                </label>

                <input
                    type="text"
                    name="location"
                    value="{{ old('location', $purchaseRequest->location) }}"
                    placeholder="Jakarta, Indonesia"
                    class="w-full px-4 py-2.5 rounded-xl border border-border bg-white text-foreground placeholder:text-secondary focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all"
                >

                @error('location')
                    <p class="text-error text-sm mt-2 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="size-3"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- TOP --}}
            <div>
                <label class="block text-sm font-semibold text-foreground mb-2 flex items-center gap-2">
                    <i data-lucide="timer" class="size-4 text-primary"></i>
                    Term of Payment (TOP)
                </label>

                <input
                    type="text"
                    name="top"
                    value="{{ old('top', $purchaseRequest->top) }}"
                    placeholder="Dalam 30 hari setelah invoice diterima"
                    class="w-full px-4 py-2.5 rounded-xl border border-border bg-white text-foreground placeholder:text-secondary focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all"
                >

                @error('top')
                    <p class="text-error text-sm mt-2 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="size-3"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Delivery Time --}}
            <div>
                <label class="block text-sm font-semibold text-foreground mb-2 flex items-center gap-2">
                    <i data-lucide="clock" class="size-4 text-primary"></i>
                    Waktu Pengiriman
                </label>

                <input
                    type="text"
                    name="delivery_time"
                    value="{{ old('delivery_time', $purchaseRequest->delivery_time) }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-border bg-white text-foreground placeholder:text-secondary focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all"
                >

                @error('delivery_time')
                    <p class="text-error text-sm mt-2 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="size-3"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Delivery Place --}}
            <div>
                <label class="block text-sm font-semibold text-foreground mb-2 flex items-center gap-2">
                    <i data-lucide="truck" class="size-4 text-primary"></i>
                    Tempat Pengiriman
                </label>

                <input
                    type="text"
                    name="delivery_place"
                    value="{{ old('delivery_place', $purchaseRequest->delivery_place) }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-border bg-white text-foreground placeholder:text-secondary focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all"
                >

                @error('delivery_place')
                    <p class="text-error text-sm mt-2 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="size-3"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>
        </div>

        <!-- Amount Section -->
        <div class="bg-white rounded-3xl border border-border p-6">
            <div class="flex items-center gap-3 mb-6">
                <i data-lucide="wallet" class="size-5 text-success"></i>
                <h2 class="text-lg font-bold text-foreground">Informasi Jumlah</h2>
            </div>

            <div>
                <label class="block text-sm font-semibold text-foreground mb-2 flex items-center gap-2">
                    <i data-lucide="banknote" class="size-4 text-primary"></i>
                    Jumlah Estimasi
                </label>

                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-secondary font-semibold">Rp</span>
                    <input
                        type="number"
                        step="0.01"
                        name="amount"
                        value="{{ old('amount', $purchaseRequest->amount) }}"
                        placeholder="0"
                        class="w-full pl-12 pr-4 py-2.5 rounded-xl border border-border bg-white text-foreground placeholder:text-secondary focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all"
                    >
                </div>

                @error('amount')
                    <p class="text-error text-sm mt-2 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="size-3"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>
        </div>

        <!-- Description Section -->
        <div class="bg-white rounded-3xl border border-border p-6">
            <div class="flex items-center gap-3 mb-6">
                <i data-lucide="file-text" class="size-5 text-warning"></i>
                <h2 class="text-lg font-bold text-foreground">Deskripsi & Catatan</h2>
            </div>

            <div>
                <label class="block text-sm font-semibold text-foreground mb-2 flex items-center gap-2">
                    <i data-lucide="message-square" class="size-4 text-primary"></i>
                    Keterangan
                </label>

                <textarea
                    name="description"
                    rows="6"
                    class="w-full px-4 py-2.5 rounded-xl border border-border bg-white text-foreground placeholder:text-secondary focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all resize-none"
                    placeholder="Pembayaran bulanan untuk Cloud GIO Bizznet periode Mei 2026&#10;atau masukkan rincian lainnya..."
                >{{ old('description', $purchaseRequest->description) }}</textarea>

                <p class="text-xs text-secondary mt-2">Max 500 karakter</p>

                @error('description')
                    <p class="text-error text-sm mt-2 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="size-3"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>
        </div>

        <!-- Status Section -->
        <div class="bg-white rounded-3xl border border-border p-6">
            <div class="flex items-center gap-3 mb-6">
                <i data-lucide="check-square" class="size-5 text-info-dark"></i>
                <h2 class="text-lg font-bold text-foreground">Status Permintaan</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <label class="relative flex items-center cursor-pointer group">
                    <input
                        type="radio"
                        name="status"
                        value="draft"
                        @checked(old('status', $purchaseRequest->status) === 'draft')
                        class="sr-only peer"
                    >
                    <div class="w-full p-4 rounded-xl border-2 border-border peer-checked:border-primary peer-checked:bg-primary/5 transition-all group-hover:border-primary/50">
                        <div class="flex items-center gap-3">
                            <div class="size-6 rounded-lg bg-muted peer-checked:bg-primary/20 flex items-center justify-center">
                                <i data-lucide="file-draft" class="size-4 text-secondary peer-checked:text-primary"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-foreground text-sm">Draft</p>
                                <p class="text-xs text-secondary">Belum dikirim</p>
                            </div>
                        </div>
                    </div>
                </label>

                <label class="relative flex items-center cursor-pointer group">
                    <input
                        type="radio"
                        name="status"
                        value="sent"
                        @checked(old('status', $purchaseRequest->status) === 'sent')
                        class="sr-only peer"
                    >
                    <div class="w-full p-4 rounded-xl border-2 border-border peer-checked:border-info-dark peer-checked:bg-info-dark/5 transition-all group-hover:border-info-dark/50">
                        <div class="flex items-center gap-3">
                            <div class="size-6 rounded-lg bg-muted peer-checked:bg-info-dark/20 flex items-center justify-center">
                                <i data-lucide="send" class="size-4 text-secondary peer-checked:text-info-dark"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-foreground text-sm">Sent</p>
                                <p class="text-xs text-secondary">Ke vendor</p>
                            </div>
                        </div>
                    </div>
                </label>

                <label class="relative flex items-center cursor-pointer group">
                    <input
                        type="radio"
                        name="status"
                        value="approved"
                        @checked(old('status', $purchaseRequest->status) === 'approved')
                        class="sr-only peer"
                    >
                    <div class="w-full p-4 rounded-xl border-2 border-border peer-checked:border-success peer-checked:bg-success-light/30 transition-all group-hover:border-success/50">
                        <div class="flex items-center gap-3">
                            <div class="size-6 rounded-lg bg-muted peer-checked:bg-success/20 flex items-center justify-center">
                                <i data-lucide="check-circle" class="size-4 text-secondary peer-checked:text-success"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-foreground text-sm">Approved</p>
                                <p class="text-xs text-secondary">Diterima</p>
                            </div>
                        </div>
                    </div>
                </label>

                <label class="relative flex items-center cursor-pointer group">
                    <input
                        type="radio"
                        name="status"
                        value="rejected"
                        @checked(old('status', $purchaseRequest->status) === 'rejected')
                        class="sr-only peer"
                    >
                    <div class="w-full p-4 rounded-xl border-2 border-border peer-checked:border-error peer-checked:bg-error-light/30 transition-all group-hover:border-error/50">
                        <div class="flex items-center gap-3">
                            <div class="size-6 rounded-lg bg-muted peer-checked:bg-error/20 flex items-center justify-center">
                                <i data-lucide="x-circle" class="size-4 text-secondary peer-checked:text-error"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-foreground text-sm">Rejected</p>
                                <p class="text-xs text-secondary">Ditolak</p>
                            </div>
                        </div>
                    </div>
                </label>
            </div>

            @error('status')
                <p class="text-error text-sm mt-4 flex items-center gap-1">
                    <i data-lucide="alert-circle" class="size-3"></i>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end gap-3 pt-4">

            <a
                href="{{ route('purchase-requests.show', $purchaseRequest) }}"
                class="flex items-center justify-center gap-2 px-5 py-2.5 ring-1 ring-border hover:ring-primary rounded-2xl text-foreground font-semibold transition-all duration-300 cursor-pointer hover:bg-muted"
            >
                <i data-lucide="x" class="size-4"></i>
                Cancel
            </a>

            <button
                type="submit"
                class="flex items-center justify-center gap-2 px-6 py-2.5 rounded-2xl bg-primary text-white font-semibold hover:bg-primary-hover transition-all duration-300 cursor-pointer shadow-lg hover:shadow-xl active:scale-95"
            >
                <i data-lucide="save" class="size-4"></i>
                Update
            </button>

        </div>

    </form>

</div>

@endsection
