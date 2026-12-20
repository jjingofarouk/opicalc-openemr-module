<?php
declare(strict_types=1);

$classLoader->registerNamespaceIfNotExists('OpenEMR\\Modules\\OpiCalcReference\\', __DIR__ . '/src');
$eventDispatcher->addListener(
    \OpenEMR\Menu\MenuEvent::MENU_UPDATE,
    [new \OpenEMR\Modules\OpiCalcReference\Bootstrap(), 'addMenu']
);
