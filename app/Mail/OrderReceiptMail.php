<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    /**
     * Create a new message instance.
     */
    public function __construct($order)
    {
        $this->order = $order;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nota Pembelian #' . $this->order->id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order_receipt',
            with: [
                'order' => $this->order,
            ]
        );
    }

    public function attachments(): array
    {
        // Generate PDF
        $pdf = Pdf::loadView('pdf.order_receipt', [
            'order' => $this->order
        ])->output();

        return [
            \Illuminate\Mail\Mailables\Attachment::fromData(
                fn () => $pdf,
                "Nota-Order-{$this->order->id}.pdf"
            )->withMime('application/pdf')
        ];
    }
}
