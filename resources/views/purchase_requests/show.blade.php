@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto py-6">

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-foreground mb-1">
                #{{ $purchaseRequest->request_no }}
            </h1>
            <p class="text-secondary text-sm md:text-base">
                Purchase Request Details
            </p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="openSendEmailModal()" type="submit" class="flex items-center justify-center gap-2 px-4 py-2.5 ring-1 ring-border hover:ring-red-500 bg-red-600 text-white rounded-2xl text-white font-semibold transition-all duration-300 cursor-pointer">
                <i data-lucide="mail" class="size-5"></i>
                <span>Send</span>
            </button>
            <a href="{{ route('purchase-requests.edit', $purchaseRequest) }}"
               class="flex items-center justify-center gap-2 px-4 py-2.5 ring-1 ring-border hover:ring-primary rounded-2xl text-white font-semibold transition-all duration-300 cursor-pointer bg-primary hover:bg-primary-hover">
                <i data-lucide="edit-2" class="size-5"></i>
                <span>Edit</span>
            </a>
            <a href="{{ route('purchase-requests.index') }}"
               class="flex items-center justify-center gap-2 px-4 py-2.5 ring-1 ring-border hover:ring-primary rounded-2xl text-foreground font-semibold transition-all duration-300 cursor-pointer bg-white hover:bg-muted">
                <i data-lucide="arrow-left" class="size-5"></i>
                <span>Back</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-lg bg-success-light text-success-dark border border-success-light">
            {{ session('success') }}
        </div>
    @endif

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Column - Main Details -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Status & Basic Info -->
            <div class="bg-white rounded-3xl border border-border p-6">
                <div class="flex items-start justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-foreground mb-2">Status</h2>
                        <div class="flex items-center gap-3 flex-wrap">
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-bold {{ $purchaseRequest->status_badge['class'] }}">
                                {{ $purchaseRequest->status_badge['label'] }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-secondary mb-1">Request Code</p>
                        <p class="font-semibold text-foreground">#{{ $purchaseRequest->request_no }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-secondary mb-1">Created By</p>
                        <p class="font-semibold text-foreground">{{ $purchaseRequest->user->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-secondary mb-1">Created Date</p>
                        <p class="font-semibold text-foreground">{{ $purchaseRequest->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-secondary mb-1">Last Updated</p>
                        <p class="font-semibold text-foreground">{{ $purchaseRequest->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Vendor Information -->
            <div class="bg-white rounded-3xl border border-border p-6">
                <h2 class="text-lg font-bold text-foreground mb-4">Vendor Information</h2>

                <div class="flex items-start gap-4 mb-6">
                    <div class="flex-1">
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm text-secondary mb-1">Vendor Name</p>
                                <a href="{{ route('vendors.show', $purchaseRequest->vendor) }}" class="font-semibold text-primary hover:underline">
                                    {{ $purchaseRequest->vendor->name }}
                                </a>
                            </div>
                            <div>
                                <p class="text-sm text-secondary mb-1">Contact Person</p>
                                <p class="font-semibold text-foreground">{{ $purchaseRequest->vendor->contact_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-secondary mb-1">Contact Email</p>
                                <p class="font-semibold text-foreground">{{ $purchaseRequest->vendor->contact_email }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-secondary mb-1">Phone</p>
                                <p class="font-semibold text-foreground">{{ $purchaseRequest->vendor->phone ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Request Details -->
            <div class="bg-white rounded-3xl border border-border p-6">
                <h2 class="text-lg font-bold text-foreground mb-4">Request Details</h2>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-secondary mb-1">Period</p>
                        <p class="font-semibold text-foreground">{{ \Carbon\Carbon::parse($purchaseRequest->period)->format('F Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-secondary mb-1">Location</p>
                        <p class="font-semibold text-foreground">{{ $purchaseRequest->location ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-secondary mb-1">Term of Payment (TOP)</p>
                        <p class="font-semibold text-foreground">{{ $purchaseRequest->top ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-secondary mb-1">Delivery Time</p>
                        <p class="font-semibold text-foreground">{{ $purchaseRequest->delivery_time ?? '-' }}</p>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-border">
                    <div>
                        <p class="text-sm text-secondary mb-1">Delivery Place</p>
                        <p class="font-semibold text-foreground">{{ $purchaseRequest->delivery_place ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Amount & Description -->
            <div class="bg-white rounded-3xl border border-border p-6">
                <h2 class="text-lg font-bold text-foreground mb-4">Financial & Description</h2>

                <div class="mb-6">
                    <p class="text-sm text-secondary mb-1">Estimated Amount</p>
                    <p class="text-2xl font-bold text-success-dark">
                        Rp{{ number_format($purchaseRequest->amount ?? 0, 0, ',', '.') }}
                    </p>
                </div>

                <div class="pt-6 border-t border-border">
                    <p class="text-sm text-secondary mb-2">Description / Remarks</p>
                    <p class="text-foreground whitespace-pre-wrap">
                        {{ $purchaseRequest->description ?? '-' }}
                    </p>
                </div>
            </div>

        </div>

        <!-- Right Column - Sidebar -->
        <div class="space-y-6">

            <!-- Quick Stats -->
            <div class="bg-white rounded-3xl border border-border p-6">
                <h3 class="font-bold text-foreground mb-4">
                    Quick Stats
                </h3>

                <div class="space-y-4">

                    <!-- Workflow Status -->
                    <div class="p-3 rounded-xl bg-muted/30">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <i data-lucide="workflow"
                                class="size-5 text-primary"></i>

                                <span class="text-sm text-secondary">
                                    Workflow Status
                                </span>
                            </div>

                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $purchaseRequest->status_badge['class'] }}">
                                {{ $purchaseRequest->status_badge['label'] }}
                            </span>
                        </div>
                    </div>

                    <!-- Purchase Orders -->
                    <div class="flex items-center justify-between p-3 rounded-xl bg-muted/30">
                        <div class="flex items-center gap-2">
                            <i data-lucide="file-text"
                            class="size-5 text-info-dark"></i>

                            <span class="text-sm text-secondary">
                                Purchase Orders
                            </span>
                        </div>

                        <span class="font-bold text-foreground">
                            {{ $purchaseRequest->purchaseOrders->count() }}
                        </span>
                    </div>

                    <!-- Invoices -->
                    <div class="flex items-center justify-between p-3 rounded-xl bg-muted/30">
                        <div class="flex items-center gap-2">
                            <i data-lucide="receipt"
                            class="size-5 text-success-dark"></i>

                            <span class="text-sm text-secondary">
                                Invoices
                            </span>
                        </div>

                        <span class="font-bold text-foreground">
                            {{ $purchaseRequest->invoices->count() }}
                        </span>
                    </div>

                    <!-- Age -->
                    <div class="flex items-center justify-between p-3 rounded-xl bg-muted/30">
                        <div class="flex items-center gap-2">
                            <i data-lucide="calendar-clock"
                            class="size-5 text-warning-dark"></i>

                            <span class="text-sm text-secondary">
                                Age
                            </span>
                        </div>

                        <span class="font-bold text-foreground">
                            {{ $purchaseRequest->age }}
                        </span>
                    </div>

                    <!-- Activities -->
                    <div class="flex items-center justify-between p-3 rounded-xl bg-muted/30">
                        <div class="flex items-center gap-2">
                            <i data-lucide="clock"
                            class="size-5 text-warning-dark"></i>

                            <span class="text-sm text-secondary">
                                Activities
                            </span>
                        </div>

                        <span class="font-bold text-foreground">
                            {{ $purchaseRequest->activities->count() }}
                        </span>
                    </div>

                </div>
            </div>


            
            <!-- Upload Invoice -->
            <div class="bg-white rounded-3xl border border-border p-6">
                <h3 class="font-bold text-foreground mb-3">Upload Invoice</h3>
                <p class="text-sm text-secondary mb-4">Attach an invoice for this purchase request.</p>

                    <!-- Warning Card -->
                    @if(!$purchaseRequest->invoices()->exists())
                    <div class="mb-6 p-4 rounded-2xl bg-yellow-50 border border-yellow-200">
                        <div class="flex gap-3">
                            <i data-lucide="alert-triangle" class="size-5 text-yellow-600"></i>
                            <div>
                                <p class="text-sm text-yellow-700">
                                    Upload invoice before sending email
                                </p>

                            </div>
                        </div>
                    </div>

                    @endif
                    <!-- Upload Progress -->
                    <div id="uploadProgressContainer" class="hidden mt-4">
                        <div class="flex justify-between text-xs mb-1">
                            <span>Uploading Invoice...</span>
                            <span id="uploadPercent">0%</span>
                        </div>

                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div
                                id="uploadProgressBar"
                                class="bg-green-500 h-3 rounded-full"
                                style="width:0%"
                            ></div>
                        </div>
                    </div>
                <form id="invoiceForm" action="{{ route('invoices.store', $purchaseRequest) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="purchase_request_id" value="{{ $purchaseRequest->id }}">
                    <div class="flex items-center gap-3">
                        <label for="invoiceAttachment" class="flex items-center justify-center gap-2 px-4 py-2.5 ring-1 ring-border hover:ring-primary rounded-2xl text-foreground font-semibold transition-all duration-300 cursor-pointer hover:bg-muted">
                            <i data-lucide="upload" class="size-4"></i>
                            Choose File
                        </label>

                        <input type="file" name="file_path" class="hidden" id="invoiceAttachment">
                        <span id="selectedFileName" class="text-sm text-secondary">No file selected</span>
                    </div>
                    <button type="submit" class="mt-4 flex items-center justify-center gap-2 px-6 py-2.5 rounded-2xl bg-primary text-white font-semibold hover:bg-primary-hover transition-all duration-300 cursor-pointer shadow-lg hover:shadow-xl active:scale-95">
                        <i data-lucide="save" class="size-4"></i>
                        Upload Invoice
                    </button>
                </form>
            </div>

            <!-- Activity Timeline -->
            <div class="bg-white rounded-3xl border border-border p-6">
                <h3 class="font-bold text-foreground mb-4">
                    Activity Timeline
                </h3>

                <div class="space-y-5">

                    @forelse($purchaseRequest->activities as $activity)

                        <div class="flex gap-4">

                            <div class="flex flex-col items-center">
                                <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center">
                                    <i data-lucide="{{ $activity->icon }}"
                                    class="size-5 text-primary">
                                    </i>
                                </div>

                                @if(!$loop->last)
                                    <div class="w-px h-12 bg-border border-l mt-2"></div>
                                @endif
                            </div>

                            <div class="flex-1">

                                <p class="font-medium text-foreground">
                                    {{ $activity->description }}
                                </p>

                                <div class="flex items-center gap-2 text-sm text-secondary mt-1">

                                    <span>
                                        {{ $activity->actor?->name ?? 'System' }}
                                    </span>

                                    <span>•</span>

                                    <span>
                                        {{ $activity->created_at->diffForHumans() }}
                                    </span>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="text-center py-6 text-secondary">
                            No activities found.
                        </div>

                    @endforelse

                </div>
            </div>

            <!-- Email Status -->
            @if($purchaseRequest->email_sent_at)
                <div class="bg-white rounded-3xl border border-border p-6">
                    <h3 class="font-bold text-foreground mb-3">Email Status</h3>
                    <div class="flex items-center gap-2 p-3 rounded-lg bg-success-light/50">
                        <i data-lucide="check-circle" class="size-5 text-green-600"></i>
                        <div>
                            <p class="text-sm font-semibold text-green-600">Email Sent</p>
                            <p class="text-xs text-secondary">{{ $purchaseRequest->email_sent_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>

    <!-- Purchase Orders Section -->
    @if($purchaseRequest->purchaseOrders->count() > 0)
        <div class="mt-6 bg-white rounded-3xl border border-border overflow-hidden">
            <div class="p-6 border-b border-border">
                <h2 class="text-lg font-bold text-foreground">Purchase Orders</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-muted/50 border-b border-border">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-secondary uppercase">PO Number</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-secondary uppercase">Item</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-secondary uppercase">Quantity</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-secondary uppercase">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-secondary uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($purchaseRequest->purchaseOrders as $po)
                            <tr class="hover:bg-muted/30 transition-colors">
                                <td class="px-6 py-3">
                                    <a href="{{ route('purchase-orders.show', $po) }}"
                                       class="font-semibold text-primary hover:text-primary/80">
                                        {{ $po->po_number }}
                                    </a>
                                </td>
                                <td class="px-6 py-3">
                                    @if($po->file_path)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                            Uploaded
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                            Missing
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-right text-foreground">-</td>
                                <td class="px-6 py-3 text-right font-semibold text-foreground">
                                    Rp{{ number_format($po->total_amount ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold
                                        @if($po->status === 'draft')
                                            bg-muted text-foreground
                                        @elseif($po->status === 'sent')
                                            bg-info-light text-info-dark
                                        @elseif($po->status === 'completed')
                                            bg-success-light text-success-dark
                                        @else
                                            bg-warning-light text-warning-dark
                                        @endif">
                                        {{ ucfirst($po->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>


<!-- Modal send email -->
<div id="sendEmailModal" class="fixed inset-0 bg-black/50 hidden z-50">

    <div class="bg-white max-w-2xl mx-auto mt-20 rounded-3xl p-6">

        <h2 class="font-bold text-xl mb-4">
            Send PO Request
        </h2>

        <form action="{{ route('purchase-requests.send-email',$purchaseRequest) }}" method="POST">
            @csrf

            <div class="mb-4">
                <label>To </label>
                <input type="email" name="email" value="{{ config('po.purchasing_email') }}" class="w-full border border-border rounded-xl px-3 py-2">
            </div>

            <div class="mb-4">
                <label>Subject</label>
                <input type="text" value="PO Request - {{ $purchaseRequest->reference_no }}" readonly class="w-full border border-border rounded-xl px-3 py-2">
            </div>

            <div class="flex gap-2">
                <button type="button" onclick="closeSendEmailModal()" class="px-4 py-2 rounded-xl cursor-pointer hover:bg-gray-200 transition-all duration-300">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-primary text-white cursor-pointer hover:bg-primary-hover transition-all duration-300">
                    Send Email
                </button>
            </div>

        </form>

    </div>

</div>

<script>

function openSendEmailModal()
{
    document
        .getElementById(
            'sendEmailModal'
        )
        .classList
        .remove('hidden');
}

function closeSendEmailModal()
{
    document
        .getElementById(
            'sendEmailModal'
        )
        .classList
        .add('hidden');
}

</script>

@push('scripts')
<script>

const form = document.getElementById('invoiceForm');

form.addEventListener('submit', function(e){

    e.preventDefault();

    const formData = new FormData(form);

    const progressContainer =
        document.getElementById('uploadProgressContainer');

    const progressBar =
        document.getElementById('uploadProgressBar');

    const progressText =
        document.getElementById('uploadPercent');

    progressContainer.classList.remove('hidden');

    const xhr = new XMLHttpRequest();

    xhr.upload.addEventListener(
        'progress',
        function(e){

            if(e.lengthComputable){

                let percent =
                    Math.round(
                        (e.loaded / e.total) * 100
                    );

                progressBar.style.width =
                    percent + '%';

                progressText.innerText =
                    percent + '%';
            }
        }
    );

    xhr.onload = function(){

        if(xhr.status === 200){

            progressBar.classList.remove('bg-green-500');
            progressBar.classList.add('bg-emerald-600');

            progressText.innerText =
                'Upload Complete';

            location.reload();
        }
    };

    xhr.open(
        'POST',
        form.action
    );

    xhr.send(formData);

});

</script>
@endpush

@endsection
