<?php

namespace App\Contracts;

interface SmsProviderInterface
{
    /**
     * Send an SMS message to a mobile number.
     *
     * @param string $to
     * @param string $message
     * @return mixed
     */
    public function sendSms(string $to, string $message);
}
