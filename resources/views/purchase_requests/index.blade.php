@extends('layouts.app')

@section('content')


    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-foreground mb-1">Purchase Order Requests</h1>
            <p class="text-secondary text-sm md:text-base">Manage your purchase requests and their status.</p>
        </div>
        <a href="{{ route('purchase-requests.create') }}" class="flex items-center justify-center gap-2 px-5 py-2.5 ring-1 ring-border hover:ring-primary rounded-2xl text-white font-semibold transition-all duration-300 cursor-pointer bg-primary w-fit">
            <i data-lucide="plus" class="size-5"></i>
            <span>Purchase Request</span>
        </a>
    </div>

    <!-- Stats Grid 1: Main Financials -->
      <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-3 gap-4 md:gap-6 mb-4 md:mb-6">
        <!-- Total PR -->
        <div class="flex flex-col rounded-2xl border border-border p-6 gap-3 bg-white shadow-sm">
          <div class="flex items-center gap-[6px]">
            <div class="size-11 bg-blue-100 rounded-xl flex items-center justify-center shrink-0">
              <i data-lucide="files" class="size-6 text-blue-500"></i>
              <!-- <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="users" aria-hidden="true" class="lucide lucide-users size-6 text-primary"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><path d="M16 3.128a4 4 0 0 1 0 7.744"></path><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><circle cx="9" cy="7" r="4"></circle></svg> -->
            </div>
            <p class="font-medium text-secondary">Total PR</p>
          </div>
          <div class="flex items-center gap-3">
            <p class="font-bold text-[32px] leading-10">{{ $widgets['total'] }}</p>
            <span class="text-success text-sm font-semibold">+5.2%</span>
          </div>
        </div>

        <!-- Total PR -->
        <div class="flex flex-col rounded-2xl border border-border p-6 gap-3 bg-white shadow-sm">
          <div class="flex items-center gap-[6px]">
            <div class="size-11 bg-yellow-100 rounded-xl flex items-center justify-center shrink-0">
              <i data-lucide="file-clock" class="size-6 text-yellow-500"></i>
              <!-- <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="users" aria-hidden="true" class="lucide lucide-users size-6 text-primary"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><path d="M16 3.128a4 4 0 0 1 0 7.744"></path><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><circle cx="9" cy="7" r="4"></circle></svg> -->
            </div>
            <p class="font-medium text-secondary">Waiting for PO</p>
          </div>
          <div class="flex items-center gap-3">
            <p class="font-bold text-[32px] leading-10">{{ $widgets['waiting_po'] }}</p>
            <span class="text-success text-sm font-semibold">+5.2%</span>
          </div>
        </div>

        <!-- Total PR -->
        <div class="flex flex-col rounded-2xl border border-border p-6 gap-3 bg-white shadow-sm">
          <div class="flex items-center gap-[6px]">
            <div class="size-11 bg-green-100 rounded-xl flex items-center justify-center shrink-0">
              <i data-lucide="check-circle" class="size-6 text-green-500"></i>
              <!-- <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="users" aria-hidden="true" class="lucide lucide-users size-6 text-primary"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><path d="M16 3.128a4 4 0 0 1 0 7.744"></path><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><circle cx="9" cy="7" r="4"></circle></svg> -->
            </div>
            <p class="font-medium text-secondary">Completed</p>
          </div>
          <div class="flex items-center gap-3">
            <p class="font-bold text-[32px] leading-10">{{ $widgets['completed'] }}</p>
            <span class="text-success text-sm font-semibold">+5.2%</span>
          </div>
        </div>

      </div>


    <!-- Controls: Search & Filter -->
    <div class="flex flex-col sm:flex-row gap-4 mb-6">

      <!-- Search -->
       <form
          method="GET"
          action="{{ route('purchase-requests.index') }}"
          class="flex-1"
      >
          <div class="relative">

              <i
                  data-lucide="search"
                  class="absolute left-4 top-1/2 -translate-y-1/2 size-5 text-secondary"
              ></i>

              <input
                  type="text"
                  name="search"
                  value="{{ request('search') }}"
                  placeholder="Search code or vendor..."
                  class="w-full h-12 pl-11 pr-4 rounded-2xl ring-1 ring-border focus:ring-2 focus:ring-primary outline-none font-medium transition-all duration-300 bg-white"
              >

          </div>
      </form>
      <!-- <div class="relative flex-1">
        <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 size-5 text-secondary"></i>
        <input type="text" class="w-full h-12 pl-11 pr-4 rounded-2xl ring-1 ring-border focus:ring-2 focus:ring-primary outline-none font-medium transition-all duration-300 bg-white" placeholder="Search code or vendor...">
      </div> -->

      <div class="relative w-full sm:w-48 shrink-0">
        <select class="w-full h-12 pl-4 pr-10 rounded-2xl ring-1 ring-border focus:ring-2 focus:ring-primary outline-none font-medium transition-all duration-300 bg-white text-foreground">
          <option value="">All Status</option>
          <option value="draft">Draft</option>
          <option value="waiting_po">Waiting for PO</option>
          <option value="completed">Completed</option>
        </select>
      </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl border border-border overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full min-w-[1100px]">
          <thead class="bg-muted/50 border-b border-border">
            <tr>
              <th class="w-[15%] px-6 py-4 text-left text-xs font-semibold text-secondary uppercase tracking-wider">Request Code</th>
              <th class="w-[15%] px-6 py-4 text-left text-xs font-semibold text-secondary uppercase tracking-wider">Invoice Number</th>
              <th class="w-[15%] px-6 py-4 text-left text-xs font-semibold text-secondary uppercase tracking-wider">Vendor</th>
              <th class="w-[15%] px-6 py-4 text-left text-xs font-semibold text-secondary uppercase tracking-wider">Amount</th>
              <th class="w-[10%] px-6 py-4 text-left text-xs font-semibold text-secondary uppercase tracking-wider">Status</th>
              <th class="w-[12%] px-6 py-4 text-center text-xs font-semibold text-secondary uppercase tracking-wider">period</th>
              <th class="w-[15%] px-6 py-4 text-right text-xs font-semibold text-secondary uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border" id="donationsTableBody">
            @forelse($requests as $request)
            <!-- Row 1 -->
            <tr class="hover:bg-muted/30 transition-colors duration-200" data-item-id="{{ $request->request_no }}">
              <td class="px-6 py-4">
                <div class="flex items-center">
                  <div class="flex flex-col">
                    <a href="{{ route('purchase-requests.show', $request) }}" class="font-semibold text-primary hover:text-primary/80 truncate">#{{ $request->request_no }}</a>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="flex flex-col">
                  <p class="font-semibold text-foreground text-sm">#INV/BAP/2202</p>
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="flex flex-col">
                  <p class="font-semibold text-foreground text-sm">{{ $request->vendor->name }}</p>
                  <p class="text-sm text-secondary truncate">{{ $request->vendor->contact_name }}</p>
                  <p class="text-sm text-secondary truncate">{{ $request->vendor->contact_email }}</p>
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="flex flex-col">
                  <p class="font-bold text-foreground">Rp{{ number_format($request->amount, 0, ',', '.')}}</p>
                  <p class="text-xs text-secondary">TOP : <span class="font-bold">{{ $request->top }}</span></p>
                </div>
              </td>
              <td class="px-6 py-4">
                  <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $request->status_badge['class'] }}">
                      {{ $request->status_badge['label'] }}
                  </span>
              </td>
              <td class="px-6 py-4">
                <span class="flex justify-center px-2.5 py-1 rounded-full text-xs font-bold">
                  {{ $request->period_formatted }}
                </span>
              </td>
              <!-- <td class="px-6 py-4 text-center">
                <button onclick="viewProof('https://images.unsplash.com/photo-1616077168712-fc6c788db4af?w=600&h=800&fit=crop')" class="inline-block relative group cursor-pointer" title="View Receipt">
                  <img src="https://images.unsplash.com/photo-1616077168712-fc6c788db4af?w=100&h=100&fit=crop" class="size-10 rounded-lg object-cover border border-border group-hover:border-primary transition-colors" alt="Receipt">
                  <div class="absolute inset-0 bg-black/40 rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                    <i data-lucide="zoom-in" class="size-4 text-white"></i>
                  </div>
                </button>
              </td> -->
              <td class="px-6 py-4 text-right">
                <div class="flex items-center justify-end gap-2">
                  <a href="{{ route('purchase-requests.show', $request) }}" class="size-8 flex items-center justify-center rounded-lg ring-1 ring-border hover:ring-primary hover:text-primary text-secondary transition-all cursor-pointer" title="View">
                    <i data-lucide="eye" class="size-4"></i>
                  </a>
                  <a href="{{ route('purchase-requests.edit', $request) }}" class="size-8 flex items-center justify-center rounded-lg ring-1 ring-border hover:ring-primary hover:text-primary text-secondary transition-all cursor-pointer" title="Edit">
                    <i data-lucide="edit-2" class="size-4"></i>
                  </a>
                  <button onclick="showDeleteModal('{{ $request->id }}')" class="size-8 flex items-center justify-center rounded-lg ring-1 ring-border hover:ring-error hover:text-error hover:bg-error/5 text-secondary transition-all cursor-pointer" title="Delete">
                    <i data-lucide="trash-2" class="size-4"></i>
                  </button>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

@endsection