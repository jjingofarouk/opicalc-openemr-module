<?php
declare(strict_types=1);

namespace OpiCalc {
    final class Client {
        public array $calls = [];
        public function searchDrugs(string $name, int $limit): array {
            $this->calls[] = ['search', $name, $limit];
            return ['data' => [['name' => $name]]];
        }
        public function interaction(string $first, string $second): array {
            $this->calls[] = ['interaction', $first, $second];
            return ['has_interaction' => true];
        }
    }
}
namespace OpenEMR\Menu {
    final class MenuEvent {
        public const MENU_UPDATE = 'menu.update';
        public function __construct(private array $menu) {}
        public function getMenu(): array { return $this->menu; }
        public function setMenu(array $menu): void { $this->menu = $menu; }
    }
}
namespace {
    function xlt(string $s): string { return $s; }
    require __DIR__ . '/../src/ReferenceService.php';
    require __DIR__ . '/../src/Bootstrap.php';
    function check(bool $ok, string $message): void {
        if (!$ok) throw new \RuntimeException($message);
    }
    $client = new \OpiCalc\Client();
    $service = new \OpenEMR\Modules\OpiCalcReference\ReferenceService($client);
    $service->lookup(['action' => 'search', 'drug' => 'amoxicillin']);
    check($client->calls[0] === ['search', 'amoxicillin', 10], 'search');
    $service->lookup(['action' => 'interaction', 'drug' => 'warfarin', 'second' => 'aspirin']);
    check($client->calls[1] === ['interaction', 'warfarin', 'aspirin'], 'interaction');
    foreach ([['action' => 'search', 'drug' => '<script>'], ['action' => 'interaction', 'drug' => 'aspirin'], ['action' => 'unknown']] as $input) {
        try { $service->lookup($input); throw new \RuntimeException('Invalid input accepted'); }
        catch (\InvalidArgumentException $expected) {}
    }
    check(count($client->calls) === 2, 'invalid inputs must not call API');
    check(\OpenEMR\Modules\OpiCalcReference\ReferenceService::escape('<x>') === '&lt;x&gt;', 'escaping');
    $parent = (object)['menu_id' => 'modimg', 'children' => []];
    $event = new \OpenEMR\Menu\MenuEvent([$parent]);
    (new \OpenEMR\Modules\OpiCalcReference\Bootstrap())->addMenu($event);
    $item = $event->getMenu()[0]->children[0];
    check($item->acl_req === ['admin', 'super'] && str_ends_with($item->url, '/oe-module-opicalc/public/index.php'), 'menu');
    echo "OpenEMR module unit tests passed\n";
}
