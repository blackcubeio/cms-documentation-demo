<?php
/**
 * breadcrumb.php
 *
 * PHP version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 *
 * @var $this yii\web\View
 * @var $nodes blackcube\core\models\Node[]
 */

use yii\helpers\Html;
use yii\helpers\Url;
?>
<!-- Breadcrumb -->
<nav class="text-sm text-gray-500 mb-6">
    <a href="/" class="hover:text-primary transition">Accueil</a>
    <span class="mx-2">/</span>
    <a href="/documentation" class="hover:text-primary transition">Documentation</a>
    <span class="mx-2">/</span>
    <span class="text-gray-900">Installation</span>
</nav>
