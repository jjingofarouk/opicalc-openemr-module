<?php
declare(strict_types=1);
namespace OpenEMR\Modules\OpiCalcReference;

use OpenEMR\Menu\MenuEvent;

final class Bootstrap
{
    public function addMenu(MenuEvent $event): void
    {
        $menu = $event->getMenu();
        $item = new \stdClass();
        $item->requirement = 0;
        $item->target = 'mod';
        $item->menu_id = 'opicalc_reference';
        $item->label = xlt('OpiCalc Drug Reference');
        $item->url = ($GLOBALS['webroot'] ?? '') . '/interface/modules/custom_modules/oe-module-opicalc/public/index.php';
        $item->children = [];
        $item->acl_req = ['admin', 'super'];
        $item->global_req = [];
        foreach ($menu as $parent) {
            if ($parent->menu_id === 'modimg') {
                $parent->children[] = $item;
                break;
            }
        }
        $event->setMenu($menu);
    }
}
