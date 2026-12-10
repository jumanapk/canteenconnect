<?php
/**
 * CanteenConnect - Database Connection Test Page
 *
 * Verifies the PDO connection to `canteen_connect` on port 3307
 * using read-only prepared statements.
 */

declare(strict_types=1);

define('DB_THROW_ON_ERROR', true);

$isConnected = false;
$errorMessage = '';
$dbInfo = [
    'db_name'       => 'canteen_connect',
    'mysql_version' => 'Unavailable',
];
$tables = [];

try {
    require_once __DIR__ . '/config/db.php';

    // Prepared statement 1: verify active database and MySQL server version
    $infoStmt = $pdo->prepare('SELECT DATABASE() AS db_name, VERSION() AS mysql_version');
    $infoStmt->execute();
    $fetchedInfo = $infoStmt->fetch();
    if (is_array($fetchedInfo)) {
        $dbInfo = $fetchedInfo;
    }

    // Prepared statement 2: read-only check of existing tables in canteen_connect
    $tableStmt = $pdo->prepare(
        'SELECT TABLE_NAME, ENGINE, TABLE_ROWS
         FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = :db_name
         ORDER BY TABLE_NAME ASC'
    );
    $tableStmt->execute([':db_name' => DB_NAME]);
    $tables = $tableStmt->fetchAll();

    $isConnected = true;
} catch (PDOException $e) {
    $errorMessage = $e->getMessage();
}

function escapeHtml(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CanteenConnect | Database Connection Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --cc-bg-beige: #FAF6F0;
            --cc-surface-cream: #FFFDF9;
            --cc-soft-sand: #F2E8DC;
            --cc-border-tan: #DECBB7;
            --cc-brown-dark: #3E2723;
            --cc-brown-primary: #6F4E37;
            --cc-brown-muted: #8D6E63;
        }

        body {
            background-color: var(--cc-bg-beige);
            color: var(--cc-brown-dark);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .brand-header {
            background: linear-gradient(135deg, #4E342E 0%, #6F4E37 100%);
            color: #FFFDF9;
            border-bottom: 4px solid #C8A98B;
        }

        .cc-card {
            background-color: var(--cc-surface-cream);
            border: 1px solid var(--cc-border-tan);
            border-radius: 1rem;
            box-shadow: 0 10px 28px rgba(62, 39, 35, 0.08);
        }

        .cc-stat-box {
            background-color: var(--cc-soft-sand);
            border: 1px solid var(--cc-border-tan);
            border-radius: 0.75rem;
        }

        .cc-label {
            color: var(--cc-brown-muted);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }

        .table thead th {
            background-color: var(--cc-soft-sand);
            color: var(--cc-brown-dark);
            border-bottom: 2px solid var(--cc-border-tan);
        }

        .btn-brown {
            background-color: var(--cc-brown-primary);
            border-color: var(--cc-brown-primary);
            color: #FFFDF9;
        }

        .btn-brown:hover {
            background-color: #5A3E2B;
            border-color: #5A3E2B;
            color: #FFFDF9;
        }
    </style>
</head>
<body>
    <header class="brand-header py-4 mb-4">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                <div>
                    <h1 class="h3 mb-1 fw-bold">CanteenConnect</h1>
                    <p class="mb-0 opacity-75">AI-Powered College Canteen Food Ordering &amp; Management System</p>
                </div>
                <span class="badge rounded-pill text-bg-light px-3 py-2 align-self-start align-self-md-center">
                    PDO Database Diagnostics
                </span>
            </div>
        </div>
    </header>

    <main class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">
                <div class="cc-card p-4 p-md-5">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                        <div>
                            <h2 class="h4 mb-1 fw-semibold">Database Connection Status</h2>
                            <p class="text-muted mb-0">Verifying connection via <code>config/db.php</code> (PDO &amp; Prepared Statements)</p>
                        </div>
                        <?php if ($isConnected): ?>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fs-6">
                                Connected Successfully
                            </span>
                        <?php else: ?>
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 fs-6">
                                Connection Failed
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if ($isConnected): ?>
                        <div class="row g-3 mb-4">
                            <div class="col-12 col-sm-6 col-md-3">
                                <div class="cc-stat-box p-3 h-100">
                                    <div class="cc-label mb-1">Host</div>
                                    <div class="fw-semibold"><?php echo escapeHtml(DB_HOST); ?></div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-3">
                                <div class="cc-stat-box p-3 h-100">
                                    <div class="cc-label mb-1">Port</div>
                                    <div class="fw-semibold"><?php echo escapeHtml(DB_PORT); ?></div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-3">
                                <div class="cc-stat-box p-3 h-100">
                                    <div class="cc-label mb-1">Database</div>
                                    <div class="fw-semibold"><?php echo escapeHtml($dbInfo['db_name']); ?></div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-3">
                                <div class="cc-stat-box p-3 h-100">
                                    <div class="cc-label mb-1">MySQL Version</div>
                                    <div class="fw-semibold"><?php echo escapeHtml($dbInfo['mysql_version']); ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h3 class="h5 mb-0 fw-semibold">Existing Tables Found</h3>
                            <span class="badge rounded-pill text-bg-secondary">
                                <?php echo count($tables); ?> table(s)
                            </span>
                        </div>

                        <?php if (count($tables) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Table Name</th>
                                            <th scope="col">Engine</th>
                                            <th scope="col" class="text-end">Approx. Rows</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($tables as $index => $table): ?>
                                            <tr>
                                                <td><?php echo $index + 1; ?></td>
                                                <td class="fw-medium"><code><?php echo escapeHtml($table['TABLE_NAME']); ?></code></td>
                                                <td><?php echo escapeHtml($table['ENGINE'] ?? 'N/A'); ?></td>
                                                <td class="text-end"><?php echo escapeHtml((string) ($table['TABLE_ROWS'] ?? 0)); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning mb-0" role="alert">
                                Connected to <strong><?php echo escapeHtml(DB_NAME); ?></strong>, but no tables were found yet.
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-danger" role="alert">
                            <h3 class="h6 fw-bold mb-1">Unable to connect to MySQL</h3>
                            <p class="mb-0 small"><?php echo escapeHtml($errorMessage); ?></p>
                        </div>
                        <div class="cc-stat-box p-3">
                            <h4 class="h6 fw-semibold mb-2">Troubleshooting Checklist</h4>
                            <ul class="mb-0 small">
                                <li>Ensure Apache and MySQL are running in the XAMPP Control Panel.</li>
                                <li>Confirm MySQL is configured on port <strong>3307</strong>.</li>
                                <li>Verify that the database <code>canteen_connect</code> exists in phpMyAdmin.</li>
                                <li>Check credentials in <code>config/db.php</code> (Host: <code>127.0.0.1</code>, User: <code>root</code>, Password: blank).</li>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                        <a href="test_db.php" class="btn btn-brown px-4">Re-test Connection</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
