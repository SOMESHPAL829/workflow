<?php

declare(strict_types=1);

namespace Tests;

use App\Config;
use PHPUnit\Framework\TestCase;

final class ConfigTest extends TestCase
{
    public function testFromEnvReadsFileWithoutPutenv(): void
    {
        $path = sys_get_temp_dir() . '/workflow-env-' . uniqid('', true);
        file_put_contents($path, "MYSQL_HOST=db.example\nMYSQL_PORT=3307\nMYSQL_DATABASE=workflow\nMYSQL_USER=u\nMYSQL_PASSWORD=p\nAPP_BASE_PATH=/workflow\n");

        try {
            $config = Config::fromEnv($path);
            self::assertSame('db.example', $config->mysqlHost);
            self::assertSame(3307, $config->mysqlPort);
            self::assertSame('workflow', $config->mysqlDatabase);
            self::assertSame('u', $config->mysqlUser);
            self::assertSame('p', $config->mysqlPassword);
            self::assertSame('/workflow', $config->basePath);
        } finally {
            unlink($path);
        }
    }
}
