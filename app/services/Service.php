<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use SendinBlue\Client\{ApiException, Configuration};
use SendinBlue\Client\Api\TransactionalEmailsApi;
use SendinBlue\Client\Model\SendSmtpEmail;

class BrevoMailService
{
    protected $apiInstance;

    public function __construct()
    {
        $config = Configuration::getDefaultConfiguration()->setApiKey('api-key', env('SENDINBLUE_API_KEY'));
        $this->apiInstance = new TransactionalEmailsApi(
            new \GuzzleHttp\Client(),
            $config
        );
    }

    public function send($toEmail, $toName, $templateId, $params = [])
    {
        $sendSmtpEmail = new SendSmtpEmail([
            'to' => [['email' => $toEmail, 'name' => $toName]],
            'templateId' => $templateId,
            'params' => $params
        ]);

        try {
            $this->apiInstance->sendTransacEmail($sendSmtpEmail);
        } catch (ApiException $e) {
            Log::error('Brevo API Exception: ' . $e->getMessage());
        }
    }
}