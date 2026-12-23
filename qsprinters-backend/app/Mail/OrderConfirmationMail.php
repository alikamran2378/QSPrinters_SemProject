<?php
namespace App\Mail;

use App\Models\CustomOrder;
use Illuminate\Bus\Queueable; //Email ko queue mein bhejne ke liye
use Illuminate\Mail\Mailable; //Base class email ke liye object banati
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct(CustomOrder $order)
    {
        $this->order = $order;
    }

    //Email ka subject aur view set karna
    public function build()
    {
        return $this->subject('Your Custom Order Confirmation')
                    ->view('emails.order-confirmation');
    }
}
