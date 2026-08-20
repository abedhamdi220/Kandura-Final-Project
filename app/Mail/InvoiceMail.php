<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(protected Order $order, protected $pdf)
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function build()
    {

        return subject('Invoice for Order #' . $this->order->order_number ?? $this->order->id)
            ->view('mail.invoice-mail')
            ->attachData($this->pdf->output(), 'invoice-' . $this->order->id . '.pdf', [
                'mime' => 'application/pdf',
            ]);
    }

    // public function envelope(): Envelope
    // {
    //     return new Envelope(
    //         subject: 'Invoice Mail',
    //     );
    // }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.invoice-mail',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
