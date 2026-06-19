@extends('layouts.app')


@section('content')

<!-- Page Header -->
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
        <div>
          <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">PO Tracker</h1>
          <p class="text-secondary text-sm md:text-base">Manage data purchase orders & status purchase orders.</p>
        </div>
        <div class="grid grid-cols-2 gap-2 w-full md:w-auto md:flex md:items-center md:gap-3">
          <button onclick="openAddModal()" class="flex items-center justify-center gap-2 px-4 md:px-6 py-3 bg-primary text-white rounded-full font-bold hover:bg-primary-hover transition-all duration-300 cursor-pointer">
            <i data-lucide="download" class="w-5 h-5"></i>
            <span>Export Excel</span>
          </button>
        </div>
      </div>

      <!-- 4 Stats Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
        <!-- Card 1 -->
        <div class="flex flex-col rounded-2xl border border-border p-6 gap-3 bg-white shadow-sm">
          <div class="flex items-center gap-[6px]">
            <div class="size-11 bg-primary/10 rounded-xl flex items-center justify-center shrink-0">
                <i data-lucide="file-text" class="size-6 text-primary"></i>
            </div>
            <p class="font-medium text-secondary">Total PO Requests</p>
          </div>
          <div class="flex items-center gap-3">
            <p class="font-bold text-[32px] leading-10">{{ $widgets['total'] }}</p>
            <span class="text-success text-sm font-semibold">Request</span>
          </div>
        </div>
        <!-- Card 2 -->
        <div class="flex flex-col rounded-2xl border border-border p-6 gap-3 bg-white shadow-sm">
          <div class="flex items-center gap-[6px]">
            <div class="size-11 bg-success/10 rounded-xl flex items-center justify-center shrink-0">
                <i data-lucide="clock" class="size-6 text-success"></i>
              <!-- <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="sun" aria-hidden="true" class="lucide lucide-sun lucide-heart-pulse size-6 text-success"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2"></path><path d="M12 20v2"></path><path d="m4.93 4.93 1.41 1.41"></path><path d="m17.66 17.66 1.41 1.41"></path><path d="M2 12h2"></path><path d="M20 12h2"></path><path d="m6.34 17.66-1.41 1.41"></path><path d="m19.07 4.93-1.41 1.41"></path></svg> -->
            </div>
            <p class="font-medium text-secondary">Waiting PO</p>
          </div>
          <div class="flex items-center gap-3">
            <p class="font-bold text-[32px] leading-10">{{ $widgets['waiting_po'] }}</p>
            <span class="text-success text-sm font-semibold">Waiting</span>
          </div>
        </div>
        <!-- Card 3 -->
        <div class="flex flex-col rounded-2xl border border-border p-6 gap-3 bg-white shadow-sm">
          <div class="flex items-center gap-[6px]">
            <div class="size-11 bg-warning/10 rounded-xl flex items-center justify-center shrink-0">
            <i data-lucide="file-check" class="size-6 text-warning-dark"></i>
            </div>
            <p class="font-medium text-secondary">Purchase Orders Completed</p>
          </div>
          <div class="flex items-center gap-3">
            <p class="font-bold text-[32px] leading-10">{{ $widgets['completed'] }}</p>
            <span class="text-error text-sm font-semibold">Complete</span>
          </div>
        </div>
        <!-- Card 4 -->
        <div class="flex flex-col rounded-2xl border border-border p-6 gap-3 bg-white shadow-sm">
          <div class="flex items-center gap-[6px]">
            <div class="size-11 bg-error/10 rounded-xl flex items-center justify-center shrink-0">
                <i data-lucide="dollar-sign" class="size-6 text-error"></i>
            </div>
            <p class="font-medium text-secondary">Amount</p>
          </div>
          <div class="flex items-center gap-3">
            <p class="font-bold text-[32px] leading-10">IDR {{ number_format($widgets['total_amount'],0,',','.') }}</p>
            <span class="text-secondary text-sm font-semibold">Stabil</span>
          </div>
        </div>
      </div>

    <!-- Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Activities Feed (2/3 width) -->
        <div class="lg:col-span-2 flex flex-col rounded-2xl border border-border p-6 bg-white">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-bold text-lg text-foreground">Recent Activities</h3>
                <a href="#" class="cursor-pointer text-sm text-primary font-semibold hover:underline">View All</a>
            </div>
          
            <div class="flex flex-col">

                @forelse($activities as $activity)
                <!-- Item -->
                <a href="#" class="group cursor-pointer">
                    <div class="flex items-start gap-4 py-4 border-b border-border hover:bg-muted/30 -mx-2 px-2 rounded-xl transition-all duration-300">
                        <!-- profile -->
                        <div class="size-11 rounded-full {{ $activity->icon_color }} flex items-center justify-center shrink-0 ring-1 ring-border">
                            <i data-lucide="{{ $activity->icon }}" class="size-5 {{ $activity->icon_color }}"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-1">
                                <p class="font-semibold text-foreground text-sm">{{ $activity->actor?->name ?? 'System' }} <span class="font-medium text-secondary">{{ str_replace('_', ' ', $activity->action) }}</span></p>
                            </div>
                            <p class="text-sm text-secondary line-clamp-1 mb-1">{{ $activity->description }}</p>
                            <p class="text-xs text-secondary shrink-0">{{ $activity->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="size-11 rounded-full bg-green-100 flex items-center justify-center shrink-0 ring-1 ring-border">
                            <i data-lucide="user" class="size-5 text-primary"></i>
                        </div>
                    </div>
                </a>

                @empty
                    <div class="text-center py-8 text-secondary">
                        No activities found
                    </div>
                @endforelse

            </div>

        </div>
    </div>

</div>
    

@endsection
