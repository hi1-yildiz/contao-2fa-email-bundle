<?php

declare(strict_types=1);

namespace Hi1\TwoFactorEmailBundle\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use Hi1\TwoFactorEmailBundle\ContaoTwoFactorEmailBundle;
use Scheb\TwoFactorBundle\SchebTwoFactorBundle;

class Plugin implements BundlePluginInterface
{
    public function getBundles(ParserInterface $parser): array
    {
        return [
            BundleConfig::create(ContaoTwoFactorEmailBundle::class)
                ->setLoadAfter([
                    ContaoCoreBundle::class,
                    SchebTwoFactorBundle::class,
                ]),
        ];
    }
}
