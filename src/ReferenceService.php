<?php
declare(strict_types=1);
namespace OpenEMR\Modules\OpiCalcReference;

use OpiCalc\Client;

final class ReferenceService
{
    public function __construct(private Client $client) {}

    private function drugName(mixed $value): string
    {
        if (!is_string($value)) throw new \InvalidArgumentException('Enter a drug name.');
        $value = trim($value);
        if (!preg_match('/^[a-zA-Z][a-zA-Z .-]{1,79}$/D', $value)) {
            throw new \InvalidArgumentException('Enter a drug name using letters, spaces, periods or hyphens.');
        }
        return $value;
    }

    public function lookup(array $input): array
    {
        $action = $input['action'] ?? '';
        if ($action === 'search') {
            return $this->client->searchDrugs($this->drugName($input['drug'] ?? null), 10);
        }
        if ($action === 'interaction') {
            return $this->client->interaction(
                $this->drugName($input['drug'] ?? null),
                $this->drugName($input['second'] ?? null)
            );
        }
        throw new \InvalidArgumentException('Unknown lookup type.');
    }

    public static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
