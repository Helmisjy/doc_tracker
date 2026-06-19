@extends('layouts.app')

@section('content')
    
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-foreground mb-1">Vendors</h1>
            <p class="text-secondary text-sm md:text-base">Manage your vendor information and details.</p>
        </div>
        <a href="{{ route('vendors.create') }}" class="flex items-center justify-center gap-2 px-5 py-2.5 ring-1 ring-border hover:ring-primary rounded-2xl text-white font-semibold transition-all duration-300 cursor-pointer bg-primary w-fit">
            <i data-lucide="plus" class="size-5"></i>
            <span>Vendor</span>
        </a>
    </div>

    <!-- Vendor List -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">

        @forelse($vendors as $vendor)
        <!-- Card 1 -->
        <div class="group bg-white rounded-3xl p-5 border border-border hover:border-primary/50 hover:shadow-lg hover:shadow-primary/5 transition-all duration-300 flex flex-col gap-5 relative">
          <div class="flex items-start justify-between">
            <div class="flex gap-4 flex-1">
              <div class="relative">
                <img src="{{ asset('storage/company_default.png') }}" alt="{{ $vendor->name }}" class="size-16 rounded-2xl object-cover ring-2 ring-border group-hover:ring-primary transition-all duration-300">
                <span class="absolute -bottom-1 -right-1 size-5 {{ $vendor->status == 'Registered' ? 'bg-success' : 'bg-warning' }} border-2 border-white rounded-full flex items-center justify-center">
                  <i data-lucide="{{ $vendor->status == 'Registered' ? 'check' : 'alert-circle' }}" class="size-3 text-white"></i>
                </span>
              </div>
              <div class="flex flex-col pt-1 flex-1 min-w-0">
                <h3 class="font-bold text-foreground text-lg leading-tight truncate">{{ $vendor->name }}</h3>
                <p class="text-xs text-secondary truncate">#{{ $vendor->vendor_code }}</p>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $vendor->status == 'Registered' ? 'bg-success-light text-success-dark' : 'bg-warning-light text-warning-dark' }} text-xs font-bold w-fit mt-1.5">
                  {{ $vendor->status ?? 'Draft' }}
                </span>
              </div>
            </div>
            <button class="p-2 rounded-xl hover:bg-muted text-secondary transition-colors cursor-pointer shrink-0">
              <i data-lucide="more-vertical" class="size-5"></i>
            </button>
          </div>
          
          <div class="grid grid-cols-2 gap-3 py-4 border-y border-dashed border-border">
            <div class="flex flex-col gap-1">
              <p class="text-xs font-medium text-secondary uppercase tracking-wide">PIC Name</p>
              <p class="font-semibold text-foreground font-mono text-sm truncate">{{ $vendor->contact_name ?? '-' }}</p>
            </div>
            <div class="flex flex-col gap-1">
              <p class="text-xs font-medium text-secondary uppercase tracking-wide">PIC Email</p>
              <p class="font-semibold text-foreground font-mono text-sm truncate">{{ $vendor->contact_email ?? '-' }}</p>
            </div>
            <div class="flex flex-col gap-1">
              <p class="text-xs font-medium text-secondary uppercase tracking-wide">PIC Phone</p>
              <p class="font-semibold text-foreground font-mono text-sm truncate">{{ $vendor->phone ?? '-' }}</p>
            </div>
            <div class="flex flex-col gap-1">
              <p class="text-xs font-medium text-secondary uppercase tracking-wide">NPWP</p>
              <p class="font-semibold text-foreground font-mono text-sm truncate">{{ $vendor->tax_id ?? '-' }}</p>
            </div>
            <div class="flex flex-col gap-1">
              <p class="text-xs font-medium text-secondary uppercase tracking-wide">Recurring</p>
              <div class="flex items-center gap-1">
                <i data-lucide="repeat" class="size-4 {{ $vendor->is_recurring ? 'text-success' : 'text-red-500' }}"></i>
                <span class="text-sm font-bold text-foreground ">{{ $vendor->is_recurring ? 'Yes' : 'No' }}</span>
              </div>
            </div>
            <div class="flex flex-col gap-1">
              <p class="text-xs font-medium text-secondary uppercase tracking-wide">Website</p>
              <div class="flex items-center gap-1">
                <i data-lucide="globe" class="size-4 "></i>
                <a href="{{ $vendor->website ?? '#' }}" target="_blank" class="text-sm font-bold text-blue-500 hover:text-blue-700">{{ $vendor->website ?? '-' }}</a>
              </div>
            </div>
          </div>
 
          <div class="flex items-center gap-3">
            <a href="{{ route('vendors.show', $vendor->id) }}" class="flex flex-1 items-center justify-center h-11 rounded-xl border border-border hover:border-primary text-secondary hover:text-primary font-semibold text-sm transition-all duration-300 cursor-pointer text-center">
              View
            </a>
            <a href="{{ route('vendors.edit', $vendor->id) }}" class="flex flex-1 items-center justify-center h-11 rounded-xl bg-primary text-white font-semibold text-sm hover:bg-primary-hover shadow-md shadow-primary/20 transition-all duration-300 cursor-pointer text-center">
              Manage
            </a>
          </div>
        </div>
        @empty
        <!-- Empty State -->
        <tr>
          <td colspan="7" class="px-6 py-12 text-center">
            <div class="flex flex-col items-center justify-center gap-3">
              <div class="size-16 bg-muted/50 rounded-full flex items-center justify-center">
                <i data-lucide="inbox" class="size-8 text-secondary"></i>
              </div>
              <div>
                <p class="font-semibold text-foreground mb-1">No vendors found</p>
                <p class="text-sm text-secondary">Start by creating your first vendor</p>
              </div>
              <a href="{{ route('vendors.create') }}" class="mt-3 px-4 py-2 bg-primary text-white rounded-full text-sm font-semibold hover:bg-primary-hover transition-all">
                Create Vendor
              </a>
            </div>
          </td>
        </tr>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between px-6 py-4 border-t border-border">
      <p class="text-sm text-secondary hidden sm:block">
        Showing 
        <span class="font-medium text-foreground">{{ $vendors->firstItem() ?? 0 }}</span> 
        to 
        <span class="font-medium text-foreground">{{ $vendors->lastItem() ?? 0 }}</span> 
        of 
        <span class="font-medium text-foreground">{{ $vendors->total() }}</span> 
        results
      </p>
      <div class="flex items-center gap-2 w-full sm:w-auto justify-center sm:justify-end">
        <!-- Previous Button -->
        <a href="{{ $vendors->previousPageUrl() }}" class="p-2 rounded-xl border border-border bg-white hover:ring-1 hover:ring-primary transition-all duration-300 cursor-pointer {{ $vendors->onFirstPage() ? 'opacity-50 pointer-events-none' : '' }}" aria-label="Previous">
          <i data-lucide="chevron-left" class="size-5 text-secondary"></i>
        </a>

        <!-- Page Numbers -->
        <div class="flex items-center gap-1">
          @foreach ($vendors->getUrlRange(1, $vendors->lastPage()) as $page => $url)
            @if ($page == $vendors->currentPage())
              <button class="size-9 flex items-center justify-center rounded-xl bg-primary/10 border border-primary/20 font-semibold text-primary cursor-pointer">{{ $page }}</button>
            @else
              <a href="{{ $url }}" class="size-9 flex items-center justify-center rounded-xl border border-border bg-white hover:bg-primary/10 hover:text-primary font-semibold transition-all duration-300 cursor-pointer {{ $page > 3 && $page < $vendors->lastPage() ? 'hidden sm:flex' : '' }}">{{ $page }}</a>
            @endif
          @endforeach

          @if ($vendors->lastPage() > 3)
            <span class="px-1 text-secondary hidden sm:block">...</span>
          @endif
        </div>

        <!-- Next Button -->
        <a href="{{ $vendors->nextPageUrl() }}" class="p-2 rounded-xl border border-border bg-white hover:ring-1 hover:ring-primary transition-all duration-300 cursor-pointer {{ !$vendors->hasMorePages() ? 'opacity-50 pointer-events-none' : '' }}" aria-label="Next">
          <i data-lucide="chevron-right" class="size-5 text-secondary"></i>
        </a>
      </div>
    </div>
@endsection