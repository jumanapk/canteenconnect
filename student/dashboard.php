<?php
/**
 * CanteenConnect - Student / Teacher Dashboard
 *
 * Displays welcome banner, quick-action cards, latest 5 orders,
 * and latest 5 notifications using PDO prepared statements.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Dashboard - CanteenConnect';
$basePath  = '../';

$userId     = (int) ($_SESSION['user_id'] ?? 0);
$isLoggedIn = $userId > 0;
$userName   = trim((string) ($_SESSION['name'] ?? 'Guest Preview'));
$userRole   = strtolower(trim((string) ($_SESSION['role'] ?? 'student')));

// Compute cart item count safely
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $cartItem) {
        if (is_array($cartItem)) {
            $cartCount += (int) ($cartItem['quantity'] ?? $cartItem['qty'] ?? 1);
        } elseif (is_numeric($cartItem)) {
            $cartCount += (int) $cartItem;
        } else {
            $cartCount += 1;
        }
    }
}

$recentOrders        = [];
$latestNotifications = [];
$dbErrorMsg          = '';

if ($isLoggedIn) {
    try {
        // Fetch latest 5 orders for the logged-in user
        $orderStmt = $pdo->prepare(
            'SELECT order_id, order_type, order_token, total_amount, order_status, container_id, pickup_time, created_at
             FROM orders
             WHERE user_id = :user_id
             ORDER BY created_at DESC, order_id DESC
             LIMIT 5'
        );
        $orderStmt->execute([':user_id' => $userId]);
        $recentOrders = $orderStmt->fetchAll();

        // Fetch latest 5 notifications for the logged-in user
        $notifStmt = $pdo->prepare(
            'SELECT notification_id, message, is_read, created_at
             FROM notifications
             WHERE user_id = :user_id
             ORDER BY created_at DESC, notification_id DESC
             LIMIT 5'
        );
        $notifStmt->execute([':user_id' => $userId]);
        $latestNotifications = $notifStmt->fetchAll();
    } catch (PDOException $e) {
        error_log('CanteenConnect Dashboard DB Error: ' . $e->getMessage());
        $dbErrorMsg = 'Unable to load dashboard activity right now. Please try again shortly.';
    }
}

/**
 * Maps an order_status value to a Bootstrap badge class.
 */
if (!function_exists('getOrderStatusBadgeClass')) {
    function getOrderStatusBadgeClass(string $status): string
    {
        return match (strtolower($status)) {
            'confirmed' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
            'preparing' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            'ready'     => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle',
            'collected' => 'bg-success-subtle text-success-emphasis border border-success-subtle',
            'cancelled' => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
            default     => 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle',
        };
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="py-4 py-md-5">
    <div class="container">

        <!-- Welcome / Guest Preview Banner -->
        <?php if ($isLoggedIn): ?>
            <div class="cc-hero rounded-4 p-4 p-md-5 mb-4">
                <div class="position-relative" style="z-index: 1;">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                        <div>
                            <span class="badge rounded-pill cc-hero-badge px-3 py-2 mb-2 text-capitalize">
                                <i class="bi bi-person-badge me-1"></i><?php echo htmlspecialchars($userRole, ENT_QUOTES, 'UTF-8'); ?> Account
                            </span>
                            <h1 class="h2 fw-bold mb-1">
                                Welcome back, <?php echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?>!
                            </h1>
                            <p class="mb-0 opacity-75">
                                Order fresh campus meals, manage your cart, and keep track of your canteen tokens.
                            </p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="menu.php" class="btn btn-beige px-4">
                                <i class="bi bi-journal-text me-1"></i>Browse Menu
                            </a>
                            <a href="cart.php" class="btn btn-outline-light px-4">
                                <i class="bi bi-bag-check me-1"></i>Cart (<?php echo htmlspecialchars((string) $cartCount, ENT_QUOTES, 'UTF-8'); ?>)
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="cc-card p-4 p-md-5 mb-4 border-2">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div>
                        <span class="badge rounded-pill text-bg-warning text-dark mb-2">
                            <i class="bi bi-eye me-1"></i>Guest Preview Mode
                        </span>
                        <h1 class="h3 fw-bold mb-1">Student &amp; Teacher Dashboard</h1>
                        <p class="cc-text-muted mb-0">
                            You are currently viewing a frontend preview. Sign in to see your personal orders, tokens, and live notifications.
                        </p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="login.php" class="btn btn-brown px-4">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                        <a href="register.php" class="btn btn-outline-brown px-4">
                            <i class="bi bi-person-plus me-1"></i>Register
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($dbErrorMsg !== ''): ?>
            <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div><?php echo htmlspecialchars($dbErrorMsg, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
        <?php endif; ?>

        <!-- 4 Quick-Action Cards -->
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 mb-5">
            <div class="col">
                <div class="cc-feature-card p-4 h-100 d-flex flex-column">
                    <div class="cc-icon-box mb-3">
                        <i class="bi bi-journal-richtext"></i>
                    </div>
                    <h2 class="h5 fw-bold mb-1">Browse Menu</h2>
                    <p class="cc-text-muted small mb-3 flex-grow-1">
                        Explore today's snacks, beverages, and campus meal specials.
                    </p>
                    <a href="menu.php" class="btn btn-brown btn-sm w-100">
                        Open Menu <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="col">
                <div class="cc-feature-card p-4 h-100 d-flex flex-column">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="cc-icon-box">
                            <i class="bi bi-bag-check-fill"></i>
                        </div>
                        <span class="badge rounded-pill cc-cart-badge px-2 py-1">
                            <?php echo htmlspecialchars((string) $cartCount, ENT_QUOTES, 'UTF-8'); ?> items
                        </span>
                    </div>
                    <h2 class="h5 fw-bold mb-1">View Cart</h2>
                    <p class="cc-text-muted small mb-3 flex-grow-1">
                        Review selected items, choose pickup time, and complete checkout.
                    </p>
                    <a href="cart.php" class="btn btn-outline-brown btn-sm w-100">
                        Go to Cart <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="col">
                <div class="cc-feature-card p-4 h-100 d-flex flex-column">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="cc-icon-box">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <span class="badge rounded-pill text-bg-light border">Soon</span>
                    </div>
                    <h2 class="h5 fw-bold mb-1">Bulk Event Order</h2>
                    <p class="cc-text-muted small mb-3 flex-grow-1">
                        Request group catering and refreshments for college department events.
                    </p>
                    <a href="#" class="btn btn-beige btn-sm w-100" aria-disabled="true">
                        Bulk Order <i class="bi bi-calendar-event ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="col">
                <div class="cc-feature-card p-4 h-100 d-flex flex-column">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="cc-icon-box">
                            <i class="bi bi-receipt-cutoff"></i>
                        </div>
                        <span class="badge rounded-pill text-bg-light border">Soon</span>
                    </div>
                    <h2 class="h5 fw-bold mb-1">Track Orders</h2>
                    <p class="cc-text-muted small mb-3 flex-grow-1">
                        Check live token preparation progress and department container status.
                    </p>
                    <a href="#" class="btn btn-beige btn-sm w-100" aria-disabled="true">
                        Track Tokens <i class="bi bi-clock-history ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Orders & Latest Notifications -->
        <div class="row g-4">
            <!-- Recent Orders -->
            <div class="col-12 col-lg-7">
                <div class="cc-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h2 class="h5 fw-bold mb-0">
                                <i class="bi bi-bag-heart me-2" style="color: var(--cc-brown-primary);"></i>Recent Orders
                            </h2>
                            <p class="cc-text-muted small mb-0">Your latest 5 canteen orders</p>
                        </div>
                        <span class="badge rounded-pill text-bg-secondary">
                            <?php echo count($recentOrders); ?>
                        </span>
                    </div>

                    <?php if (empty($recentOrders)): ?>
                        <div class="text-center py-5 px-3 rounded-3" style="background-color: var(--cc-beige-soft); border: 1px dashed var(--cc-border-tan);">
                            <i class="bi bi-bag-x fs-1 d-block mb-2 cc-text-muted"></i>
                            <h3 class="h6 fw-bold mb-1">No orders found yet</h3>
                            <p class="cc-text-muted small mb-3">
                                <?php if ($isLoggedIn): ?>
                                    You haven't placed any canteen orders yet. Explore the menu to get started!
                                <?php else: ?>
                                    Log in to view your recent orders and active pickup tokens.
                                <?php endif; ?>
                            </p>
                            <a href="<?php echo $isLoggedIn ? 'menu.php' : 'login.php'; ?>" class="btn btn-brown btn-sm px-3">
                                <?php echo $isLoggedIn ? 'Browse Menu' : 'Login to View Orders'; ?>
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Token</th>
                                        <th scope="col">Type</th>
                                        <th scope="col">Amount</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentOrders as $order): ?>
                                        <?php
                                        $token   = (string) ($order['order_token'] ?? '');
                                        $type    = (string) ($order['order_type'] ?? '');
                                        $amount  = number_format((float) ($order['total_amount'] ?? 0), 2);
                                        $status  = (string) ($order['order_status'] ?? 'pending');
                                        $created = !empty($order['created_at']) ? date('d M Y, h:i A', strtotime((string) $order['created_at'])) : 'N/A';
                                        ?>
                                        <tr>
                                            <td class="fw-semibold">
                                                <code><?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?></code>
                                            </td>
                                            <td class="text-capitalize"><?php echo htmlspecialchars($type, ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="fw-semibold">&#8377;<?php echo htmlspecialchars($amount, ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td>
                                                <span class="badge text-capitalize <?php echo htmlspecialchars(getOrderStatusBadgeClass($status), ENT_QUOTES, 'UTF-8'); ?>">
                                                    <?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>
                                                </span>
                                            </td>
                                            <td class="small cc-text-muted"><?php echo htmlspecialchars($created, ENT_QUOTES, 'UTF-8'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Latest Notifications -->
            <div class="col-12 col-lg-5">
                <div class="cc-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h2 class="h5 fw-bold mb-0">
                                <i class="bi bi-bell me-2" style="color: var(--cc-brown-primary);"></i>Latest Notifications
                            </h2>
                            <p class="cc-text-muted small mb-0">Order &amp; canteen updates</p>
                        </div>
                        <span class="badge rounded-pill text-bg-secondary">
                            <?php echo count($latestNotifications); ?>
                        </span>
                    </div>

                    <?php if (empty($latestNotifications)): ?>
                        <div class="text-center py-5 px-3 rounded-3" style="background-color: var(--cc-beige-soft); border: 1px dashed var(--cc-border-tan);">
                            <i class="bi bi-bell-slash fs-1 d-block mb-2 cc-text-muted"></i>
                            <h3 class="h6 fw-bold mb-1">No notifications yet</h3>
                            <p class="cc-text-muted small mb-0">
                                <?php if ($isLoggedIn): ?>
                                    Order readiness alerts and canteen announcements will appear here.
                                <?php else: ?>
                                    Sign in to receive real-time alerts when your food is ready.
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($latestNotifications as $notif): ?>
                                <?php
                                $isRead  = (int) ($notif['is_read'] ?? 0) === 1;
                                $msg     = (string) ($notif['message'] ?? '');
                                $timeStr = !empty($notif['created_at']) ? date('d M Y, h:i A', strtotime((string) $notif['created_at'])) : '';
                                ?>
                                <div class="list-group-item px-0 py-3 border-bottom" style="background-color: transparent;">
                                    <div class="d-flex align-items-start justify-content-between gap-2">
                                        <div class="small <?php echo $isRead ? 'cc-text-muted' : 'fw-semibold'; ?>">
                                            <?php if (!$isRead): ?>
                                                <span class="badge rounded-pill bg-warning text-dark me-1">New</span>
                                            <?php endif; ?>
                                            <?php echo htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                    </div>
                                    <?php if ($timeStr !== ''): ?>
                                        <div class="small cc-text-muted mt-1">
                                            <i class="bi bi-clock me-1"></i><?php echo htmlspecialchars($timeStr, ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
