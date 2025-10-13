<?php
/**
 * header.php
 *
 * PHP version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 *
 * @var $this yii\web\View
 * @var $homeRoute string
 * @var $route string
 * @var $language string
 * @var $altRoute string
 * @var $altLanguage string
 * @var $menu blackcube\core\models\Menu|null
 */

use yii\helpers\Html;
use yii\helpers\Url;
?>
<!-- Header -->
<header class="border-b border-gray-200 bg-white sticky top-0 z-50">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" mobile-menu="">
        <div class="flex justify-between items-center h-16">
            <div class="flex-shrink-0">
                <?php echo Html::beginTag('a', [
                        'class' => 'text-2xl font-bold text-accent',
                        'href' => Url::to([$homeRoute])
                ]); ?>

                <svg class="block h-12 w-12 text-gray-900 hover:text-gray-600 hover:scale-110 transition" xmlns="http://www.w3.org/2000/svg" viewBox="0 -5 180 203.9253574150115">
                    <g
                            transform="matrix(3.6,0,0,3.6,-25.2,-37.4)"
                            fill="currentColor">
                        <g xmlns="http://www.w3.org/2000/svg">
                            <path d="M56,9H8c-0.552,0-1,0.448-1,1v44c0,0.553,0.448,1,1,1h48c0.553,0,1-0.447,1-1V10C57,9.448,56.553,9,56,9z M30.707,32.707 l-10,10C20.512,42.902,20.256,43,20,43s-0.512-0.098-0.707-0.293c-0.391-0.391-0.391-1.023,0-1.414L28.586,32l-9.293-9.293 c-0.391-0.391-0.391-1.023,0-1.414s1.023-0.391,1.414,0l10,10C31.098,31.684,31.098,32.316,30.707,32.707z M44,43H34 c-0.553,0-1-0.447-1-1s0.447-1,1-1h10c0.553,0,1,0.447,1,1S44.553,43,44,43z"></path>
                        </g>
                    </g>
                    <g
                            transform="matrix(0.4116355664619576,0,0,0.4116355664619576,-1.811196727972374,182.18002244571787)"
                            fill="currentColor">
                        <path d="M8.72 14.559999999999999 l0 9.12 q1.24 -0.72 2.8 -1 q1.16 -0.2 2.88 -0.2 l5.12 0 q2.08 0 3.26 -1.04 t1.18 -3.08 q0 -3.8 -4.44 -3.8 l-10.8 0 z M8.72 28.119999999999997 l0 7.52 l11.24 0 q1.32 0 2.52 -0.48 q1.32 -0.48 2.08 -1.4 q0.88 -1.08 0.88 -2.48 q0 -2.4 -1.88 -3.48 q-1.48 -0.88 -4.04 -0.88 l-5.12 0 q-3.44 0 -5.68 1.2 z M29.76 31.84 q0 2.8 -1.56 4.76 q-1.36 1.72 -3.84 2.6 q-2.2 0.8 -4.84 0.8 l-15.12 0 l0 -29.84 l15.12 0 q2.56 0 4.54 0.96 t3.1 2.76 q1.16 1.88 1.16 4.44 q0 1.96 -0.7 3.5 t-1.98 2.38 q1.72 0.8 2.84 2.64 q1.28 2.12 1.28 5 z M77.6 40 l-20.92 0 l0 -29.84 l4.36 0 l0 25.48 l16.56 0 l0 4.36 z M111.84 13.32 l-1.64 -3.68 l4.8 0 l14.36 30.36 l-4.88 0 l-1.96 -4.36 l-9.08 0 q-2.56 0 -4.6 0.48 q-1.8 0.44 -3 1.16 q-1.08 0.64 -1.44 1.32 l-0.76 1.4 l-4.72 0 z M115.04 31.240000000000002 l5.52 0 l-6.52 -12.6 l-6.6 14.28 q0.88 -0.76 2.68 -1.2 q2.04 -0.48 4.92 -0.48 z M180.24 14 l-2.8 3.28 q-1.64 -1.68 -3.92 -2.64 t-4.8 -0.96 q-3.28 0 -5.98 1.48 t-4.22 4.04 q-1.56 2.68 -1.56 5.96 q0 3.12 1.68 5.76 q1.6 2.48 4.3 3.94 t5.82 1.46 q2.88 0 5.36 -1.24 t4.12 -3.44 l2.68 3.64 q-2.28 2.56 -5.46 3.98 t-6.74 1.42 q-4.44 0 -8.16 -2.16 q-3.64 -2.08 -5.72 -5.72 q-2.16 -3.72 -2.16 -8.16 q0 -4.28 2.28 -7.88 q2.16 -3.44 5.86 -5.46 t7.94 -2.02 q3.32 0 6.32 1.28 q2.92 1.2 5.16 3.44 z M219.44 28.04 l-8.04 11.96 l-4.36 0 l0 -29.84 l4.36 0 l0 22.28 l15.16 -22.28 l5.24 0 l-9.8 14.04 l5.36 8.04 q1.28 1.92 2.52 2.72 q1 0.64 2.12 0.64 l1.24 -0.04 l0 4.44 l-0.8 0 q-2 0.04 -2.92 -0.16 q-1.48 -0.24 -2.72 -1.2 q-1.4 -1.12 -2.84 -3.36 z M285.32 14 l-2.8 3.28 q-1.64 -1.68 -3.92 -2.64 t-4.8 -0.96 q-3.28 0 -5.98 1.48 t-4.22 4.04 q-1.56 2.68 -1.56 5.96 q0 3.12 1.68 5.76 q1.6 2.48 4.3 3.94 t5.82 1.46 q2.88 0 5.36 -1.24 t4.12 -3.44 l2.68 3.64 q-2.28 2.56 -5.46 3.98 t-6.74 1.42 q-4.44 0 -8.16 -2.16 q-3.64 -2.08 -5.72 -5.72 q-2.16 -3.72 -2.16 -8.16 q0 -4.28 2.28 -7.88 q2.16 -3.44 5.86 -5.46 t7.94 -2.02 q3.32 0 6.32 1.28 q2.92 1.2 5.16 3.44 z M325.11999999999995 40.68 q-4.2 0 -7.22 -1.46 t-4.6 -4.22 t-1.58 -6.6 l0 -18.24 l4.32 0 l0 18.24 q0 3.84 2.36 5.88 t6.72 2.04 t6.72 -2.04 t2.36 -5.88 l0 -18.24 l4.32 0 l0 18.24 q0 3.84 -1.58 6.6 t-4.6 4.22 t-7.22 1.46 z M370.96 14.559999999999999 l0 9.12 q1.24 -0.72 2.8 -1 q1.16 -0.2 2.88 -0.2 l5.12 0 q2.08 0 3.26 -1.04 t1.18 -3.08 q0 -3.8 -4.44 -3.8 l-10.8 0 z M370.96 28.119999999999997 l0 7.52 l11.24 0 q1.32 0 2.52 -0.48 q1.32 -0.48 2.08 -1.4 q0.88 -1.08 0.88 -2.48 q0 -2.4 -1.88 -3.48 q-1.48 -0.88 -4.04 -0.88 l-5.12 0 q-3.44 0 -5.68 1.2 z M391.99999999999994 31.84 q0 2.8 -1.56 4.76 q-1.36 1.72 -3.84 2.6 q-2.2 0.8 -4.84 0.8 l-15.12 0 l0 -29.84 l15.12 0 q2.56 0 4.54 0.96 t3.1 2.76 q1.16 1.88 1.16 4.44 q0 1.96 -0.7 3.5 t-1.98 2.38 q1.72 0.8 2.84 2.64 q1.28 2.12 1.28 5 z M423.28 28.04 l0 7.6 l18.4 0 l0 4.36 l-22.76 0 l0 -29.84 l21 0 l0 4.4 l-16.64 0 l0 9.04 q1.24 -0.72 2.76 -0.96 q1.12 -0.2 2.88 -0.2 l6.52 0 l0 4.44 l-6.52 0 q-1.64 0 -2.88 0.2 q-1.52 0.28 -2.76 0.96 z"></path>
                    </g>
                </svg>
                <?php echo Html::endTag('a'); ?>
            </div>
            <div class="hidden md:flex items-center space-x-8">
                <?php foreach ($menu->getChildren()->each() as $menuItem): ?>
                    <?php echo Html::a(Html::encode($menuItem->name), Url::to([$menuItem->route]), [
                            'class' => 'text-gray-700 hover:text-primary transition',
                            'target' => preg_match('/redirect/', $menuItem->route) ? '_blank' : null,
                            ]); ?>
                <?php endforeach; ?>
                <div class="flex items-center space-x-2 border-l border-gray-300 pl-6">
                    <?php echo Html::a('FR', [
                            ($language === 'fr')?$route:$altRoute
                    ], [
                            'class' => ($language === 'fr') ? 'text-primary font-medium' : 'text-gray-500 hover:text-primary transition'
                    ]); ?>
                    <span class="text-gray-400">|</span>
                    <?php echo Html::a('EN', [
                            ($language === 'en')?$route:$altRoute
                    ], [
                            'class' => ($language === 'en') ? 'text-primary font-medium' : 'text-gray-500 hover:text-primary transition'
                    ]); ?>
                </div>
            </div>
            <button class="md:hidden p-2 cursor-pointer" data-menu="hamburger">
                <svg data-menu="open-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg data-menu="close-icon" class="w-6 h-6 hidden"  fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div class="hidden md:hidden pb-4" data-menu="panel">
            <div class="flex flex-col space-y-4">
                <?php foreach ($menu->getChildren()->each() as $menuItem): ?>
                    <?php echo Html::a(Html::encode($menuItem->name), Url::to([$menuItem->route]), [
                            'class' => 'text-gray-700 hover:text-primary transition',
                            'target' => preg_match('/redirect/', $menuItem->route) ? '_blank' : null,
                    ]); ?>
                <?php endforeach; ?>
                <div class="flex items-center space-x-2 px-4 py-2 border-t border-gray-300 pt-4">
                    <?php echo Html::a('FR', [
                            ($language === 'fr')?$route:$altRoute
                    ], [
                            'class' => ($language === 'fr') ? 'text-primary font-medium' : 'text-gray-500 hover:text-primary transition'
                    ]); ?>
                    <span class="text-gray-400">|</span>
                    <?php echo Html::a('EN', [
                            ($language === 'en')?$route:$altRoute
                    ], [
                            'class' => ($language === 'en') ? 'text-primary font-medium' : 'text-gray-500 hover:text-primary transition'
                    ]); ?>
                </div>
            </div>
        </div>
    </nav>
</header>
