@extends('layouts.app')

@section('content')

<!-- Page Content Area -->
<div class="max-w-6xl mx-auto flex flex-col gap-6 md:gap-8">

  <!-- Section 1: Vendor Profile Header -->
  <div class="flex flex-col lg:flex-row gap-6 md:gap-8">

    <!-- Vendor Icon -->
    <div class="w-full lg:w-[320px] shrink-0">
      <div class="aspect-square rounded-3xl overflow-hidden ring-1 ring-border bg-white p-2 flex items-center justify-center">
         <img src="{{ asset('storage/company_default.png') }}" alt="{{ $vendor->name }}" class="w-full h-full object-cover rounded-2xl ring-2 ring-border transition-all duration-300">
      </div>
    </div>

    <!-- Vendor Info -->
    <div class="flex-1 flex flex-col justify-center gap-6">
      <div class="flex flex-col gap-2">
        <div class="flex items-center gap-3">
          <h1 class="text-3xl md:text-4xl font-bold text-foreground">{{ $vendor->name }}</h1>
          <span class="px-3 py-1 {{ $vendor->status == 'Registered' ? 'bg-success-light text-success-dark' : 'bg-warning-light text-warning-dark' }} text-xs font-bold rounded-full flex items-center gap-1">
            <span class="size-1.5 rounded-full {{ $vendor->status == 'Registered' ? 'bg-success-dark' : 'bg-warning-dark' }}"></span> {{ $vendor->status ?? 'Draft' }}
          </span>
        </div>
        <p class="text-secondary font-medium flex items-center gap-2">
          <i data-lucide="hash" class="size-4"></i> Vendor Code: {{ $vendor->vendor_code ?? '#' . $vendor->id }}
        </p>
      </div>

      <!-- Info Grid -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white ring-1 ring-border rounded-2xl p-4 flex flex-col gap-1 hover:ring-primary transition-all duration-300">
          <span class="text-secondary text-xs font-medium uppercase tracking-wider">Spending</span>
          <div class="flex items-center gap-2">
            <div class="size-6 rounded-md bg-primary/10 flex items-center justify-center shrink-0">
              <i data-lucide="landmark" class="size-3.5 text-primary"></i>
            </div>
            <span class="text-foreground font-semibold truncate">{{ number_format($total_amount, 0,',','.') }}</span>
          </div>
        </div>
        
        <div class="bg-white ring-1 ring-border rounded-2xl p-4 flex flex-col gap-1 hover:ring-primary transition-all duration-300">
          <span class="text-secondary text-xs font-medium uppercase tracking-wider">Total PO Requests</span>
          <div class="flex items-center gap-2">
            <div class="size-6 rounded-md bg-primary/10 flex items-center justify-center shrink-0">
              <i data-lucide="clipboard-list" class="size-3.5 text-primary"></i>
            </div>
            <span class="text-foreground font-semibold">{{ $vendor->purchaseRequests->count() }}</span>
          </div>
        </div>
        
        <div class="bg-white ring-1 ring-border rounded-2xl p-4 flex flex-col gap-1 hover:ring-primary transition-all duration-300">
          <span class="text-secondary text-xs font-medium uppercase tracking-wider">Recurring</span>
          <div class="flex items-center gap-2">
            <div class="size-6 rounded-md {{ $vendor->is_recurring ? 'bg-success/10' : 'bg-muted' }} flex items-center justify-center shrink-0">
              <i data-lucide="repeat" class="size-3.5 {{ $vendor->is_recurring ? 'text-success' : 'text-secondary' }}"></i>
            </div>
            <span class="text-foreground font-semibold">{{ $vendor->is_recurring ? 'Yes' : 'No' }}</span>
          </div>
        </div>

        <div class="bg-white ring-1 ring-border rounded-2xl p-4 flex flex-col gap-1 hover:ring-primary transition-all duration-300">
          <span class="text-secondary text-xs font-medium uppercase tracking-wider">Joined Date</span>
          <div class="flex items-center gap-2">
            <div class="size-6 rounded-md bg-primary/10 flex items-center justify-center shrink-0">
              <i data-lucide="calendar" class="size-3.5 text-primary"></i>
            </div>
            <span class="text-foreground font-semibold">{{ $vendor->created_at->format('d M Y') }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Section 2: Vendor Information Card -->
  <div class="bg-white ring-1 ring-border rounded-3xl p-6 md:p-8">
    <div class="flex items-center justify-between mb-6">
      <h3 class="text-xl font-bold text-foreground">Vendor Information</h3>
      <div class="flex items-center gap-3">
        <a href="mailto:{{ $vendor->contact_email }}" class="size-10 flex items-center justify-center rounded-xl ring-1 ring-border hover:ring-primary transition-all duration-300 cursor-pointer" aria-label="Contact Vendor">
          <i data-lucide="mail" class="size-5 text-primary"></i>
        </a>
        <a href="https://wa.me/62{{ $vendor->phone }}" class="size-10 flex items-center justify-center rounded-xl ring-1 ring-border hover:ring-success transition-all duration-300 cursor-pointer" aria-label="Contact Vendor">
          <i data-lucide="message-circle-more" class="size-5 text-green-500"></i>
        </a>
      </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="flex items-start gap-4">
        <div class="size-12 rounded-xl bg-muted flex items-center justify-center shrink-0 ring-1 ring-border">
          <i data-lucide="hash" class="size-6 text-secondary"></i>
        </div>
        <div class="flex flex-col gap-1 min-w-0">
          <p class="text-xs text-secondary font-medium uppercase tracking-wider">Vendor Code</p>
          <p class="font-semibold text-foreground text-sm truncate">{{ $vendor->vendor_code ?? '-' }}</p>
        </div>
      </div>

      <div class="flex items-start gap-4">
        <div class="size-12 rounded-xl bg-muted flex items-center justify-center shrink-0 ring-1 ring-border">
          <i data-lucide="activity" class="size-6 text-secondary"></i>
        </div>
        <div class="flex flex-col gap-1 min-w-0">
          <p class="text-xs text-secondary font-medium uppercase tracking-wider">Status</p>
          <span class="inline-flex items-center px-2.5 py-1 text-xs font-bold rounded-full {{ $vendor->status == 'Registered' ? 'bg-success-light text-success-dark' : 'bg-warning-light text-warning-dark' }} w-fit">
            {{ $vendor->status ?? 'Draft' }}
          </span>
        </div>
      </div>

      <div class="flex items-start gap-4">
        <div class="size-12 rounded-xl bg-muted flex items-center justify-center shrink-0 ring-1 ring-border">
          <i data-lucide="user" class="size-6 text-secondary"></i>
        </div>
        <div class="flex flex-col gap-1 min-w-0">
          <p class="text-xs text-secondary font-medium uppercase tracking-wider">Contact Person</p>
          <p class="font-semibold text-foreground text-sm truncate">{{ $vendor->contact_name ?? '-' }}</p>
        </div>
      </div>

      <div class="flex items-start gap-4">
        <div class="size-12 rounded-xl bg-muted flex items-center justify-center shrink-0 ring-1 ring-border">
          <i data-lucide="phone" class="size-6 text-secondary"></i>
        </div>
        <div class="flex flex-col gap-1 min-w-0">
          <p class="text-xs text-secondary font-medium uppercase tracking-wider">Phone Number</p>
          <p class="font-semibold text-foreground text-sm truncate">{{ $vendor->phone ?? '-' }}</p>
        </div>
      </div>

      <div class="flex items-start gap-4">
        <div class="size-12 rounded-xl bg-muted flex items-center justify-center shrink-0 ring-1 ring-border">
          <i data-lucide="mail" class="size-6 text-secondary"></i>
        </div>
        <div class="flex flex-col gap-1 min-w-0">
          <p class="text-xs text-secondary font-medium uppercase tracking-wider">Email</p>
          <p class="font-semibold text-foreground text-sm truncate">{{ $vendor->contact_email ?? '-' }}</p>
        </div>
      </div>

      <div class="flex items-start gap-4">
        <div class="size-12 rounded-xl bg-muted flex items-center justify-center shrink-0 ring-1 ring-border">
          <i data-lucide="globe" class="size-6 text-secondary"></i>
        </div>
        <div class="flex flex-col gap-1 min-w-0">
          <p class="text-xs text-secondary font-medium uppercase tracking-wider">Website</p>
          <a href="{{ $vendor->website ?? '#' }}" target="_blank" class="font-semibold text-primary text-sm truncate hover:underline">
            {{ $vendor->website ? parse_url($vendor->website, PHP_URL_HOST) : '-' }}
          </a>
        </div>
      </div>

      <div class="flex items-start gap-4">
        <div class="size-12 rounded-xl bg-muted flex items-center justify-center shrink-0 ring-1 ring-border">
          <i data-lucide="file" class="size-6 text-secondary"></i>
        </div>
        <div class="flex flex-col gap-1 min-w-0">
          <p class="text-xs text-secondary font-medium uppercase tracking-wider">Tax ID / NPWP</p>
          <p class="font-semibold text-foreground text-sm truncate">{{ $vendor->tax_id ?? '-' }}</p>
        </div>
      </div>



      <div class="flex items-start gap-4">
        <div class="size-12 rounded-xl bg-muted flex items-center justify-center shrink-0 ring-1 ring-border">
          <i data-lucide="repeat" class="size-6 text-secondary"></i>
        </div>
        <div class="flex flex-col gap-1 min-w-0">
          <p class="text-xs text-secondary font-medium uppercase tracking-wider">Recurring Vendor</p>
          <p class="font-semibold text-foreground text-sm">{{ $vendor->is_recurring ? 'Yes' : 'No' }}</p>
        </div>
      </div>

      <div class="flex items-start gap-4">
        <div class="size-12 rounded-xl bg-muted flex items-center justify-center shrink-0 ring-1 ring-border">
          <i data-lucide="calendar" class="size-6 text-secondary"></i>
        </div>
        <div class="flex flex-col gap-1 min-w-0">
          <p class="text-xs text-secondary font-medium uppercase tracking-wider">Last Updated</p>
          <p class="font-semibold text-foreground text-sm truncate">{{ $vendor->updated_at->format('d M Y') }}</p>
        </div>
      </div>

      
    </div>
    <div class="flex items-start gap-4 mt-6">
      <div class="size-12 rounded-xl bg-muted flex items-center justify-center shrink-0 ring-1 ring-border">
        <i data-lucide="map-pin" class="size-6 text-secondary"></i>
      </div>
      <div class="flex flex-col gap-1 min-w-0">
        <p class="text-xs text-secondary font-medium uppercase tracking-wider">Address</p>
        <p class="font-medium text-foreground text-sm leading-relaxed">{{ $vendor->address ?? '-' }}</p>
      </div>
    </div>
  </div>

  <!-- Section 3: Transaction History Table -->
  <div class="bg-white ring-1 ring-border rounded-3xl overflow-hidden flex flex-col">
    <div class="p-6 md:p-8 border-b border-border flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <div class="size-10 bg-primary/10 rounded-xl flex items-center justify-center shrink-0">
          <i data-lucide="clipboard-list" class="size-5 text-primary"></i>
        </div>
        <h3 class="text-xl font-bold text-foreground">Transaction History</h3>
      </div>
      <!-- <button class="flex items-center justify-center gap-2 px-5 py-2.5 bg-primary/10 text-primary rounded-full font-semibold hover:bg-primary/20 transition-all duration-300 cursor-pointer">
        <i data-lucide="plus" class="size-4"></i>
        <span>Add Record</span>
      </button> -->
    </div>
    
    <div class="overflow-x-auto">
      <table class="w-full min-w-[1000px]">
        <thead class="bg-muted/50 border-b border-border">
          <tr>
            <th class="w-[12%] px-6 py-4 text-left text-xs font-semibold text-secondary uppercase tracking-wider">Date</th>
            <th class="w-[18%] px-6 py-4 text-left text-xs font-semibold text-secondary uppercase tracking-wider">PO Request Code</th>
            <th class="w-[20%] px-6 py-4 text-left text-xs font-semibold text-secondary uppercase tracking-wider">Notes</th>
            <th class="w-[15%] px-6 py-4 text-left text-xs font-semibold text-secondary uppercase tracking-wider">Payment Term</th>
            <th class="w-[10%] px-6 py-4 text-left text-xs font-semibold text-secondary uppercase tracking-wider">Amount</th>
            <th class="w-[10%] px-6 py-4 text-center text-xs font-semibold text-secondary uppercase tracking-wider">Status</th>
            <th class="w-[10%] px-6 py-4 text-center text-xs font-semibold text-secondary uppercase tracking-wider">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-border">
          @foreach($transactions as $transaction)
          <!-- Row 1 -->
          <tr class="hover:bg-card-grey transition-colors duration-200 group">
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="flex items-center gap-2">
                <i data-lucide="calendar" class="size-4 text-secondary"></i>
                <span class="font-medium text-sm text-foreground">{{ $transaction->created_at->format('d M Y') }}</span>
              </div>
            </td>
            <td class="px-6 py-4">
              <a href="{{ route('purchase-requests.show', $transaction) }}" class="font-semibold text-primary">
                  {{ $transaction->request_no }}
              </a>
            </td>
            <td class="px-6 py-4">
              <span class="text-sm text-secondary">{{ $transaction->description }}</span>
            </td>
            <td class="px-6 py-4">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-muted text-secondary ring-1 ring-border">
                {{ $transaction->top ?? '-' }}
              </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span class="font-semibold text-sm text-foreground">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $transaction->status_badge['class'] }} w-fit">
                  {{ $transaction->status_badge['label'] }}
              </span>
            </td>
            <td class="px-6 py-4 text-center">
              <button onclick="openDocumentModal('{{ $transaction->id }}')" class="p-2 rounded-lg hover:bg-white ring-1 ring-transparent hover:ring-border transition-all cursor-pointer text-primary">
                  <i data-lucide="file-text" class="size-4"></i>
              </button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <!-- Pagination -->
    <div class="p-4 border-t border-border flex items-center justify-between bg-white">
      <p class="text-sm text-secondary font-medium">Showing 1 to 3 of 12 entries</p>
      <div class="flex items-center gap-2">
        <button class="size-8 flex items-center justify-center rounded-lg ring-1 ring-border hover:ring-primary text-secondary transition-all cursor-pointer disabled:opacity-50" disabled>
          <i data-lucide="chevron-left" class="size-4"></i>
        </button>
        <button class="size-8 flex items-center justify-center rounded-lg bg-primary text-white font-medium text-sm cursor-pointer">1</button>
        <button class="size-8 flex items-center justify-center rounded-lg ring-1 ring-border hover:ring-primary text-secondary hover:text-primary font-medium text-sm transition-all cursor-pointer">2</button>
        <button class="size-8 flex items-center justify-center rounded-lg ring-1 ring-border hover:ring-primary text-secondary hover:text-primary font-medium text-sm transition-all cursor-pointer">3</button>
        <button class="size-8 flex items-center justify-center rounded-lg ring-1 ring-border hover:ring-primary text-secondary transition-all cursor-pointer">
          <i data-lucide="chevron-right" class="size-4"></i>
        </button>
      </div>
    </div>
  </div>

</div>

<!-- Success Modal -->

<div id="documentModal" class="fixed inset-0 bg-black/50 z-[100] hidden flex items-center justify-center p-4 opacity-0 transition-opacity duration-300">
    <div id="documentModalContent" class="bg-white rounded-3xl p-8 max-w-2xl w-full shadow-2xl transform scale-95 transition-transform duration-300">

        <!-- Header -->
        <div class="text-center mb-8">

            <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                <i data-lucide="file-text" class="w-10 h-10 text-primary"></i>
            </div>

            <h3 class="text-foreground text-2xl font-bold mb-2">
                Transaction Documents
            </h3>

            <p class="text-secondary font-medium">
                View all related Purchase Order and Invoice documents.
            </p>

        </div>

        <!-- Dynamic Content -->
        <div id="documentContent" class="space-y-6 max-h-[450px] overflow-y-auto"></div>

        <!-- Footer -->
        <div class="mt-8">
            <button onclick="closeDocumentModal()" class="w-full py-4 bg-primary text-white rounded-full font-bold hover:bg-primary-hover transition-all duration-300 cursor-pointer">
                Close
            </button>
        </div>

    </div>

</div>

<script>
 async function openDocumentModal(id)
{
    const modal = document.getElementById('documentModal');
    const modalContent = document.getElementById('documentModalContent');
    const content = document.getElementById('documentContent');

    /*
    |--------------------------------------------------------------------------
    | Show Modal
    |--------------------------------------------------------------------------
    */

    modal.classList.remove('hidden');

    setTimeout(() => {

        modal.classList.remove('opacity-0');

        modalContent.classList.remove('scale-95');
        modalContent.classList.add('scale-100');

    }, 10);

    /*
    |--------------------------------------------------------------------------
    | Loading State
    |--------------------------------------------------------------------------
    */

    content.innerHTML = `
        <div class="flex justify-center py-10">
            <div class="animate-spin rounded-full h-10 w-10 border-4 border-primary border-t-transparent"></div>
        </div>
    `;

    try {

        const response = await fetch(
            `/purchase-requests/${id}/documents`
        );

        if (!response.ok) {
            throw new Error(
                `HTTP Error ${response.status}`
            );
        }

        const data = await response.json();

        let html = '';

        /*
        |--------------------------------------------------------------------------
        | Invoice Section
        |--------------------------------------------------------------------------
        */

        html += `
        <div class="border border-border rounded-2xl p-5">

            <div class="flex items-center gap-3 mb-4">

                <div class="size-10 rounded-xl bg-green-100 flex items-center justify-center">
                    <i data-lucide="receipt" class="size-5 text-green-600"></i>
                </div>

                <div>
                    <h4 class="font-bold text-foreground">
                        Invoices
                    </h4>

                    <p class="text-xs text-secondary">
                        Uploaded invoice documents
                    </p>
                </div>

            </div>
        `;

        if (data.invoice.length > 0) {

            data.invoice.forEach(file => {

                html += `
                <div class="flex items-center justify-between p-3 rounded-xl bg-muted/30 mb-2">

                    <div class="flex items-center gap-3">

                        <i
                            data-lucide="file-text"
                            class="size-5 text-primary"
                        ></i>

                        <span class="text-sm font-medium text-foreground">
                            ${file.name}
                        </span>

                    </div>

                    <div class="flex gap-2">

                        <a
                            href="${file.url}"
                            target="_blank"
                            class="px-3 py-2 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-hover transition"
                        >
                            View
                        </a>

                    </div>

                </div>
                `;
            });

        } else {

            html += `
                <div class="text-sm text-secondary">
                    No invoice uploaded.
                </div>
            `;
        }

        html += `</div>`;

        /*
        |--------------------------------------------------------------------------
        | Purchase Orders Section
        |--------------------------------------------------------------------------
        */

        html += `
        <div class="border border-border rounded-2xl p-5">

            <div class="flex items-center gap-3 mb-4">

                <div class="size-10 rounded-xl bg-blue-100 flex items-center justify-center">
                    <i data-lucide="file-check" class="size-5 text-blue-600"></i>
                </div>

                <div>
                    <h4 class="font-bold text-foreground">
                        Purchase Orders
                    </h4>

                    <p class="text-xs text-secondary">
                        Uploaded PO documents
                    </p>
                </div>

            </div>
        `;

        if (data.po.length > 0) {

            data.po.forEach(file => {

                html += `
                <div class="flex items-center justify-between p-3 rounded-xl bg-muted/30 mb-2">

                    <div class="flex items-center gap-3">

                        <i
                            data-lucide="file-text"
                            class="size-5 text-primary"
                        ></i>

                        <span class="text-sm font-medium text-foreground">
                            ${file.name}
                        </span>

                    </div>

                    <div class="flex gap-2">

                        <a
                            href="${file.url}"
                            target="_blank"
                            class="px-3 py-2 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-hover transition"
                        >
                            View
                        </a>

                    </div>

                </div>
                `;
            });

        } else {

            html += `
                <div class="text-sm text-secondary">
                    No purchase order uploaded.
                </div>
            `;
        }

        html += `</div>`;

        /*
        |--------------------------------------------------------------------------
        | Render Content
        |--------------------------------------------------------------------------
        */

        content.innerHTML = html;

        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

    } catch (error) {

        console.error(error);

        content.innerHTML = `
            <div class="text-center py-10">

                <div class="size-16 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="alert-circle" class="size-8 text-red-500"></i>
                </div>

                <h4 class="font-bold text-red-600 mb-2">
                    Failed to load documents
                </h4>

                <p class="text-sm text-secondary">
                    Please try again later.
                </p>

            </div>
        `;

        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }
}

/*
|--------------------------------------------------------------------------
| Close Modal
|--------------------------------------------------------------------------
*/

function closeDocumentModal()
{
    const modal = document.getElementById('documentModal');
    const modalContent = document.getElementById('documentModalContent');

    modal.classList.add('opacity-0');

    modalContent.classList.remove('scale-100');
    modalContent.classList.add('scale-95');

    setTimeout(() => {

        modal.classList.add('hidden');

    }, 300);
}

/*
|--------------------------------------------------------------------------
| Close on Outside Click
|--------------------------------------------------------------------------
*/

document.addEventListener('click', function(event) {

    const modal = document.getElementById('documentModal');
    const modalContent = document.getElementById('documentModalContent');

    if (
        !modal.classList.contains('hidden') &&
        event.target === modal
    ) {
        closeDocumentModal();
    }
});
</script>

@endsection