<p>
    Dear All,<br>
    Please kindly to provide Purchase Order for:
</p>

<h3>
    #{{ $purchaseRequest->request_no }}
</h3>

<ul>
    <li>
        PIC Name :
        {{ $purchaseRequest->user->name }}
    </li>

    <li>
        PIC Email :
        {{ $purchaseRequest->user->email }}
    </li>

    <li>
        Vendor Name :
        {{ $purchaseRequest->vendor->name }}
    </li>

    <li>
        Vendor PIC Name :
        {{ $purchaseRequest->vendor->contact_name }}
    </li>

    <li>
        Vendor PIC Phone :
        {{ $purchaseRequest->vendor->phone }}
    </li>

    <li>
        Vendor PIC Email :
        {{ $purchaseRequest->vendor->contact_email }}
    </li>

    <li>
        Term Of Payment :
        {{ $purchaseRequest->top }}
    </li>

    <li>
        Period :
        {{ $purchaseRequest->period }}
    </li>

    <li>
        Amount :
        Rp {{ number_format($purchaseRequest->amount,0,',','.') }}
    </li>

    <li>
        Remarks :
        {{ $purchaseRequest->notes }}
    </li>
</ul>

<p>
    Attached:
    <strong>
    {{ $invoice?->original_filename }}
    </strong>
</p>

<p>
Upload PO:
</p>

<p>
    <a href="{{ $uploadUrl }}">
        {{ $uploadUrl }}
    </a>
</p>