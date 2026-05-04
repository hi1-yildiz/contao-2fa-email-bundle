<?php

declare(strict_types=1);

namespace Hi1\TwoFactorEmailBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class ContaoTwoFactorEmailBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
