<?php

declare(strict_types=1);

use Contao\CoreBundle\DataContainer\PaletteManipulator;

$GLOBALS['TL_DCA']['tl_settings']['fields']['enforceTwoFactor'] = [
    'inputType' => 'checkbox',
    'eval' => ['tl_class' => 'w50'],
];

PaletteManipulator::create()
    ->addLegend('two_factor_legend', 'security_legend', PaletteManipulator::POSITION_AFTER)
    ->addField('enforceTwoFactor', 'two_factor_legend', PaletteManipulator::POSITION_APPEND)
    ->applyToPalette('default', 'tl_settings');
