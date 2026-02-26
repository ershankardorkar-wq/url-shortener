<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Invitation;

class InvitationMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Invitation $invitation)
    {
    }

    public function build()
    {
        $link = url('/accept/' . $this->invitation->token);

        return $this->subject('You are invited')
                    ->view('emails.invitation')
                    ->with([
                        'link' => $link,
                        'email' => $this->invitation->email
                    ]);
    }
}