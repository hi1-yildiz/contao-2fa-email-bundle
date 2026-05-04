<?php

declare(strict_types=1);

use Hi1\TwoFactorEmailBundle\Module\ModuleTwoFactorEmail;

$GLOBALS['BE_MOD']['accounts']['security']['callback'] = ModuleTwoFactorEmail::class;
