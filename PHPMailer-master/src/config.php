<?php
/**
 * Site-wide tracking IDs used by header.php / seo_check.php.
 * Leave '' to disable a tracker. If you already had your own config.php
 * with real IDs, keep yours and do NOT overwrite it with this one.
 */
if (!defined('GTM_ID'))        define('GTM_ID', '');        // e.g. GTM-XXXXXXX
if (!defined('GA4_ID'))        define('GA4_ID', '');        // e.g. G-XXXXXXXXXX
if (!defined('GADS_ID'))       define('GADS_ID', '');       // e.g. AW-XXXXXXXXX
if (!defined('META_PIXEL_ID')) define('META_PIXEL_ID', ''); // Meta pixel ID
if (!defined('CLARITY_ID'))    define('CLARITY_ID', '');    // Microsoft Clarity ID
if (!defined('PSI_API_KEY'))   define('PSI_API_KEY', '');   // Google PageSpeed API key
