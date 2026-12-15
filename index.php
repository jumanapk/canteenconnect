<?php
/**
 * CanteenConnect - Homepage
 */

$pageTitle = 'CanteenConnect | Noble Women\'s College, Manjeri';
$basePath  = '';

require __DIR__ . '/includes/header.php';

$isLoggedIn = !empty($_SESSION['user_id']);
$userRole   = strtolower((string) ($_SESSION['role'] ?? ''));

$dashboardPath = 'login.php';
$dashboardText = 'Login';
$dashboardIcon = 'bi-box-arrow-in-right';

if ($isLoggedIn) {
    $dashboardIcon = 'bi-speedometer2';
    if ($userRole === 'admin') {
        $dashboardPath = 'admin/dashboard.php';
        $dashboardText = 'Admin Panel';
    } elseif ($userRole === 'staff') {
        $dashboardPath = 'staff/dashboard.php';
        $dashboardText = 'Staff Counter';
    } else {
        $dashboardPath = 'student/dashboard.php';
        $dashboardText = 'My Dashboard';
    }
}
?>

<!-- Hero Banner -->
<section class="cc-hero py-5">
    <div class="container py-lg-4 position-relative" style="z-index: 1;">
        <div class="row align-items-center g-4">
            <div class="col-12 col-lg-7">
                <span class="badge rounded-pill cc-hero-badge px-3 py-2 mb-3">
                    <i class="bi bi-building me-1"></i>Noble Women's College, Manjeri
                </span>
                <h1 class="display-5 fw-bold mb-3">
                    Fresh Campus Meals, Ordered Smartly.
                </h1>
                <p class="lead opacity-90 mb-4">
                    Welcome to <strong>CanteenConnect</strong> &mdash; the AI-powered college canteen ordering and management system designed for faster queues, organized department pickups, and cashless convenience.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="student/menu.php" class="btn btn-beige btn-lg px-4">
                        <i class="bi bi-journal-text me-2"></i>Browse Menu
                    </a>
                    <a href="<?php echo htmlspecialchars($dashboardPath, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi <?php echo htmlspecialchars($dashboardIcon, ENT_QUOTES, 'UTF-8'); ?> me-2"></i><?php echo htmlspecialchars($dashboardText, ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="cc-hero-panel p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="fw-semibold text-uppercase small opacity-75">Campus Canteen Highlights</span>
                        <span class="badge bg-light text-dark">Live Tokens</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-light border-opacity-25 h-100">
                                <i class="bi bi-clock-history fs-4 mb-2 d-block text-warning"></i>
                                <div class="fw-semibold">Pre-Order</div>
                                <div class="small opacity-75">Skip peak break rush</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-light border-opacity-25 h-100">
                                <i class="bi bi-box-seam fs-4 mb-2 d-block text-warning"></i>
                                <div class="fw-semibold">Containers</div>
                                <div class="small opacity-75">Department-wise sorting</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-light border-opacity-25 h-100">
                                <i class="bi bi-qr-code-scan fs-4 mb-2 d-block text-warning"></i>
                                <div class="fw-semibold">QR Payments</div>
                                <div class="small opacity-75">Fast digital checkout</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-light border-opacity-25 h-100">
                                <i class="bi bi-robot fs-4 mb-2 d-block text-warning"></i>
                                <div class="fw-semibold">AI Assistant</div>
                                <div class="small opacity-75">Smart meal guidance</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Features Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-uppercase small fw-semibold cc-text-muted">Why CanteenConnect</span>
            <h2 class="h2 fw-bold mt-1">Built for Students, Staff &amp; Campus Events</h2>
            <p class="cc-text-muted mb-0 mx-auto" style="max-width: 620px;">
                Everything needed to browse daily canteen specials, place individual or bulk orders, and track order readiness effortlessly.
            </p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <div class="col">
                <div class="cc-feature-card p-4 h-100">
                    <div class="cc-icon-box mb-3">
                        <i class="bi bi-bag-check-fill"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-2">Online &amp; Preordering</h3>
                    <p class="cc-text-muted small mb-0">
                        Order meals online or schedule a pickup slot in advance with instant order tokens and live preparation status.
                    </p>
                </div>
            </div>

            <div class="col">
                <div class="cc-feature-card p-4 h-100">
                    <div class="cc-icon-box mb-3">
                        <i class="bi bi-boxes"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-2">Department Containers</h3>
                    <p class="cc-text-muted small mb-0">
                        Orders are neatly grouped into department-specific containers so students and teachers can collect meals quickly.
                    </p>
                </div>
            </div>

            <div class="col">
                <div class="cc-feature-card p-4 h-100">
                    <div class="cc-icon-box mb-3">
                        <i class="bi bi-qr-code"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-2">QR Code Payments</h3>
                    <p class="cc-text-muted small mb-0">
                        Pay smoothly using UPI/QR references with transparent payment status tracking and zero loose-change delays.
                    </p>
                </div>
            </div>

            <div class="col">
                <div class="cc-feature-card p-4 h-100">
                    <div class="cc-icon-box mb-3">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-2">AI Canteen Assistant</h3>
                    <p class="cc-text-muted small mb-0">
                        Get instant answers on menu availability, daily prices, and meal recommendations through the built-in AI assistant.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Role Access Strip -->
<section class="cc-section-soft py-4">
    <div class="container">
        <div class="cc-card p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h3 class="h5 fw-bold mb-1">Ready to order from the campus canteen?</h3>
                <p class="cc-text-muted small mb-0">
                    Sign in with your college account or register to start ordering and receiving live order notifications.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="register.php" class="btn btn-outline-brown px-4">
                    <i class="bi bi-person-plus me-1"></i>Register
                </a>
                <a href="login.php" class="btn btn-brown px-4">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Login Now
                </a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
