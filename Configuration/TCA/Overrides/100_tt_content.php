<?php

defined('TYPO3') or die('Access denied.');

// Add content element group to selector list
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTcaSelectItemGroup(
    'tt_content',
    'CType',
    'fetuips_sitepackage',
    'Fetuips Sitepackage',
    'after:default'
);

$temporaryColumn = [
    'additional_css_classes' => [
        'exclude' => 0,
        'label' => 'Additional CSS Classes',
        'config' => [
            'type' => 'input',
            'default' => ''
        ],
    ],
];
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTCAcolumns('tt_content', $temporaryColumn);

// Add field to the 'Content Element Layout' palette in the 'Appearance' Tab.
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addFieldsToPalette(
    'tt_content',
    'frames',
    '--linebreak--, additional_css_classes'
);

