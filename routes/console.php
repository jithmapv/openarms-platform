<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Mailtrap\Helper\ResponseHelper;
use Mailtrap\MailtrapClient;
use Mailtrap\Mime\MailtrapEmail;
use Symfony\Component\Mime\Address;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('send-mail', function () {
    $this->info('Sending test email via Mailtrap...');

    $email = (new MailtrapEmail())
        ->from(new Address('hello@demomailtrap.com', 'Mailtrap Test'))
        ->to(new Address('jithma.hpv@gmail.com'))
        ->subject('You are awesome!')
        ->category('Integration Test')
        ->text('Congrats for sending test email with Mailtrap!')
    ;

    $response = MailtrapClient::initSendingEmails(
        apiKey: config('services.mailtrap.api_key', 'bae159c1901eca49ff1817be1d245de5')
    )->send($email);

    $this->info('Email sent successfully!');
    $this->line(json_encode(ResponseHelper::toArray($response), JSON_PRETTY_PRINT));
})->purpose('Send test email via Mailtrap');
