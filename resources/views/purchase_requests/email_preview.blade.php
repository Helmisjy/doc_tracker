Please kindly process the PO below:

Nama PIC BAP: {{ auth()->user()->name }}

Email PIC BAP: {{ auth()->user()->email }}

Nama Vendor : {{ $purchaseRequest->vendor->vendor_name }}

PIC Vendor : {{ $purchaseRequest->vendor->vendor_pic }}

Email PIC Vendor : {{ $purchaseRequest->vendor->vendor_email }}

No. Telp PIC Vendor : {{ $purchaseRequest->vendor->vendor_phone }}

TOP : {{ $purchaseRequest->top }}

Period : {{ $purchaseRequest->period }}

Location : {{ $purchaseRequest->location }}

Remarks : {{ $purchaseRequest->remarks }}

PO Upload Link:

{{ $uploadUrl }}
