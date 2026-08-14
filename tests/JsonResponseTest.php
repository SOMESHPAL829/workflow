<?php

declare(strict_types=1);

namespace Tests;

use App\Http\JsonResponse;
use PHPUnit\Framework\TestCase;

final class JsonResponseTest extends TestCase
{
    public function testEncodesBodyAndStatus(): void
    {
        $response = JsonResponse::from(['hello' => 'world'], 201);

        self::assertSame(201, $response->status);
        self::assertSame('{"hello":"world"}', $response->body);
        self::assertSame('application/json; charset=utf-8', $response->contentType);
    }
}
