<?php

declare(strict_types=1);

$GLOBALS['TL_DCA']['tl_user']['fields']['useEmailTwoFactor'] = [
    'eval' => ['isBoolean' => true, 'doNotCopy' => true, 'doNotShow' => true],
    'sql' => ['type' => 'boolean', 'default' => false],
];

$GLOBALS['TL_DCA']['tl_user']['fields']['emailTwoFactorCode'] = [
    'eval' => ['doNotCopy' => true, 'doNotShow' => true],
    'sql' => ['type' => 'string', 'length' => 6, 'default' => ''],
];

$GLOBALS['TL_DCA']['tl_user']['fields']['emailTwoFactorCodeCreatedAt'] = [
    'eval' => ['doNotCopy' => true, 'doNotShow' => true],
    'sql' => ['type' => 'integer', 'unsigned' => true, 'default' => 0],
];

$GLOBALS['TL_DCA']['tl_user']['fields']['emailTwoFactorFailedAttempts'] = [
    'eval' => ['doNotCopy' => true, 'doNotShow' => true],
    'sql' => ['type' => 'integer', 'unsigned' => true, 'default' => 0],
];
