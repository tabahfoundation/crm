<?php
namespace App\Services\WhatsApp;
class WhatsAppSendResult { public function __construct(public bool $success, public ?string $providerMessageId, public string $status, public ?string $errorMessage=null, public ?array $rawResponse=null){} }
