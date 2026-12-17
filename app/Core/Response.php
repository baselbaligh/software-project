<?php
declare(strict_types=1);

namespace App\Core;

class Response
{
    public mixed $data;
    public int $status;

    public function __construct(mixed $data, int $status = 200)
    {
        $this->data   = $data;
        $this->status = $status;
    }

    public static function json(mixed $data, int $status = 200): self
    {
        return new self($data, $status);
    }

    public function send(): void
    {
        http_response_code($this->status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($this->data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
