<?php
declare(strict_types=1);

use OpenEMR\Common\Acl\AclMain;
use OpenEMR\Common\Csrf\CsrfUtils;
use OpenEMR\Common\Session\SessionWrapperFactory;
use OpenEMR\Modules\OpiCalcReference\ReferenceService;
use OpiCalc\Client;
use OpiCalc\ApiException;

require_once dirname(__DIR__, 4) . '/globals.php';

if (!AclMain::aclCheckCore('admin', 'super')) {
    http_response_code(403);
    exit('Access denied.');
}
header('Cache-Control: no-store');
header('Content-Type: text/html; charset=utf-8');
$session = SessionWrapperFactory::getInstance()->getActiveSession();
$token = CsrfUtils::collectCsrfToken($session);
$result = null;
$error = null;
$key = getenv('OPICALC_API_KEY');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!CsrfUtils::verifyCsrfToken(is_string($_POST['csrf_token_form'] ?? null) ? $_POST['csrf_token_form'] : null, $session)) {
        CsrfUtils::csrfNotVerified();
        exit;
    }
    if (!$key) {
        $error = 'The server API key has not been configured.';
    } else {
        try {
            $result = (new ReferenceService(new Client($key)))->lookup($_POST);
        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();
        } catch (ApiException $e) {
            $error = 'OpiCalc request failed (HTTP ' . $e->status . ').';
        } catch (Throwable $e) {
            $error = 'Unable to reach OpiCalc. Check the server configuration.';
        }
    }
}
function h(string $value): string { return ReferenceService::escape($value); }
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>OpiCalc Drug Reference</title></head>
<body>
<main>
<h1>OpiCalc Drug Reference</h1>
<p>Search drug names or look up a pair. Do not enter patient information. Results require independent clinical review.</p>
<?php if (!$key): ?><p>Configure the server environment variable OPICALC_API_KEY to enable lookups.</p><?php endif; ?>
<?php if ($error !== null): ?><p role="alert"><?= h($error) ?></p><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token_form" value="<?= h($token) ?>">
<label>Drug name <input name="drug" required minlength="2" maxlength="80" autocomplete="off"></label>
<label>Second drug for interaction lookup <input name="second" maxlength="80" autocomplete="off"></label>
<button name="action" value="search" <?= !$key ? 'disabled' : '' ?>>Search</button>
<button name="action" value="interaction" <?= !$key ? 'disabled' : '' ?>>Check pair</button>
</form>
<?php if ($result !== null): ?>
<h2>Reference response</h2>
<pre><?= h(json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) ?: '{}') ?></pre>
<p>A missing interaction match does not establish safety.</p>
<?php endif; ?>
</main>
</body></html>
