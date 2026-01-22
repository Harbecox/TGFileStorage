<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TelegramService
{
    protected string $token;
    protected string $channelId;

    public function __construct()
    {
        $this->token = config('services.telegram.token');
        $this->channelId = config('services.telegram.channel_id');
    }

    public function sendDocument(string $path, string $name): array
    {
        $response = Http::attach(
            'document',
            file_get_contents($path),
            $name
        )->post("https://api.telegram.org/bot{$this->token}/sendDocument", [
            'chat_id' => $this->channelId,
        ]);

        return $response->json();
    }

    public function getFileLink(string $fileId): string
    {
        $res = Http::get("https://api.telegram.org/bot{$this->token}/getFile", [
            'file_id' => $fileId,
        ])->json();

        return "https://api.telegram.org/file/bot{$this->token}/" .
            $res['result']['file_path'];
    }
}
