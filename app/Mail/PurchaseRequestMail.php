<?php

namespace App\Mail;

use App\Models\Invoice;
use App\Models\PurchaseRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PurchaseRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public PurchaseRequest $purchaseRequest, public string $uploadUrl, public ? Invoice $invoice = null)
    {
        //
    }

    /**
     * Send the message.
     */
    public function build()
    {
        return $this->subject('PO Request - ' . $this->purchaseRequest->reference_number)
            ->view('emails.purchase-request');
            // ->with([
            //     'purchaseRequest' => $this->purchaseRequest,
            //     'uploadUrl' => $this->uploadUrl,
            // ]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Purchase Request Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.purchase-request',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
