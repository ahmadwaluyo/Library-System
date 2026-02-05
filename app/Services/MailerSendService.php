<?php

namespace App\Services;

use MailerSend\MailerSend;
use MailerSend\Helpers\Builder\Recipient;
use MailerSend\Helpers\Builder\EmailParams;

class MailerSendService
{
    protected $mailersend;

    public function __construct()
    {
        $this->mailersend = new MailerSend(['api_key' => config('services.mailersend.api_key')]);
    }

    public function sendEmail(string $toEmail, string $toName, string $subject, string $htmlContent, string $textContent = null)
    {
        $recipients = [
            new Recipient($toEmail, $toName),
        ];

        $emailParams = (new EmailParams())
            ->setFrom(config('services.mailersend.from_email'))
            ->setFromName(config('services.mailersend.from_name'))
            ->setRecipients($recipients)
            ->setSubject($subject)
            ->setHtml($htmlContent);

        if ($textContent) {
            $emailParams->setText($textContent);
        }

        return $this->mailersend->email->send($emailParams);
    }
}
