<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class OrderConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */


     public $orderInfo;

     public function __construct($orderInfo)
     {
         $this->orderInfo = $orderInfo;
     }

     public function build()
    {
        // Log::info('Order Confirmation Email Sent for Order: ' . $this->orderInfo->order_no);
        return $this->subject('Order Confirmation - Order #' . $this->orderInfo->order_no)
            ->view('website.layouts.email.order_confirmation')
            ->with([
                'order' => $this->orderInfo,
                // dd($this->orderInfo->order_no)

            ]);
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'Order Confirmation',
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
            view: 'website.layouts.email.order_confirmation',
            with : ['order' => $this->orderInfo],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }


}
