<?php

declare(strict_types=1);

namespace App\Http;

final readonly class JsonResponse
{
    public function __construct(
        public int $status,
        public string $body,
        public string $contentType = 'application/json; charset=utf-8',
    ) {
    }

    public static function from(array $data, int $status = 200): self
    {
        $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

        return new self($status, $json);
    }

    public function send(): void
    {
        http_response_code($this->status);
        header('Content-Type: ' . $this->contentType);
        echo $this->body;
    }
}
