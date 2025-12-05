<?php

defined('TYPO3') or die('Access denied.');

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'LLL:EXT:fetuips_sitepackage/Resources/Private/Language/locallang_be.xlf:fetuipsCarouselTitle',
        'fetuips_carousel',
        'content-carousel-image',
        'fetuips_sitepackage'
    ]
);


// Configure the default backend fields for the content element
$GLOBALS['TCA']['tt_content']['types']['fetuips_carousel'] = [
    'showitem' => '
         --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:palette.general;general,
            --palette--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:palette.headers;headers,
            tx_fetuipssitepackage_carousel_item,
         --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
      '
];

$temporaryColumn = [
    'tx_fetuipssitepackage_carousel_item' => [
        'exclude' => 0,
        'label' => 'LLL:EXT:fetuips_sitepackage/Resources/Private/Language/locallang_be.xlf:tt_content.tx_fetuipssitepackage_carousel_item',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_fetuipssitepackage_carousel_item',
            'foreign_field' => 'tt_content',
            'appearance' => [
                'useSortable' => true,
                'showSynchronizationLink' => true,
                'showAllLocalizationLink' => true,
                'showPossibleLocalizationRecords' => true,
                'expandSingle' => true,
                'enabledControls' => [
                    'localize' => true,
                ]
            ],
            'behaviour' => [
                'mode' => 'select',
            ]
        ]
    ],
];
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTCAcolumns('tt_content', $temporaryColumn);