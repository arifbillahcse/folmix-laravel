<?php

namespace Webkul\Admin\Mail\Admin;

use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Webkul\Admin\Mail\Mailable;
use Webkul\User\Contracts\Admin;

class LoginAlertNotification extends Mailable
{
    /**
     * Create a new mailable instance.
     *
     * @param  Admin  $recipient  The admin this alert is being sent to.
     * @param  Admin  $actor  The admin who just logged in.
     */
    public function __construct(
        public Admin $recipient,
        public Admin $actor,
        public string $ipAddress,
        public string $loggedInAt
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            to: [
                new Address($this->recipient->email),
            ],
            subject: trans('admin::app.account.emails.login-alert.subject'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'admin::emails.admin.login-alert',
        );
    }
}
