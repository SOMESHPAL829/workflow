<?php

declare(strict_types=1);

namespace App;

interface DatabasePing
{
    public function ping(): bool;
}
