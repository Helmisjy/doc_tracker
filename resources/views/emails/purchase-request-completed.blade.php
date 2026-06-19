<h2>Purchase Request Completed</h2>

<p>
    Dear {{ $purchaseRequest->user->name }},
</p>

<p>
    Purchase Request berikut telah selesai diproses:
</p>

<table>
    <tr>
        <td><strong>Request Code</strong></td>
        <td>{{ $purchaseRequest->request_code }}</td>
    </tr>

    <tr>
        <td><strong>Vendor</strong></td>
        <td>{{ $purchaseRequest->vendor->vendor_name }}</td>
    </tr>

    <tr>
        <td><strong>Period</strong></td>
        <td>{{ $purchaseRequest->period_formatted }}</td>
    </tr>

    <tr>
        <td><strong>Status</strong></td>
        <td>Completed</td>
    </tr>
</table>

<br>

<p>
    Purchase Order telah diterima dan proses procurement telah selesai.
</p>

<p>
    Regards,<br>
    Procurement Team
</p>