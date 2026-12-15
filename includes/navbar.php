<?php
/**
 * CanteenConnect - Responsive Role-Aware Navigation Bar
 */

$basePath   = $basePath ?? '';
$isLoggedIn = !empty($_SESSION['user_id']);
$userName   = (string) ($_SESSION['name'] ?? 'Guest');
$userRole   = strtolower((string) ($_SESSION['role'] ?? ''));

// Calculate total item count in $_SESSION['cart']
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

$safeBasePath = htmlspecialchars((string) $basePath, ENT_QUOTES, 'UTF-8');
?>
<nav class="navbar navbar-expand-lg navbar-dark cc-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo $safeBasePath; ?>index.php">
            <span class="cc-brand-icon">
                <i class="bi bi-cup-hot-fill"></i>
            </span>
            <span>CanteenConnect</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#canteenNavbar"
                aria-controls="canteenNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="canteenNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $safeBasePath; ?>index.php">
                        <i class="bi bi-house-door me-1"></i>Home
                    </a>
                </li>

                <?php if (!$isLoggedIn): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $safeBasePath; ?>student/menu.php">
                            <i class="bi bi-journal-text me-1"></i>Menu
                        </a>
                    </li>
                <?php elseif (in_array($userRole, ['student', 'teacher'], true)): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $safeBasePath; ?>student/dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $safeBasePath; ?>student/menu.php">
                            <i class="bi bi-journal-text me-1"></i>Menu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-inline-flex align-items-center gap-1" href="<?php echo $safeBasePath; ?>student/cart.php">
                            <i class="bi bi-bag-check"></i>
                            <span>Cart</span>
                            <span class="badge rounded-pill cc-cart-badge">
                                <?php echo htmlspecialchars((string) $cartCount, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </a>
                    </li>
                <?php elseif ($userRole === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $safeBasePath; ?>admin/dashboard.php">
                            <i class="bi bi-shield-lock me-1"></i>Admin Panel
                        </a>
                    </li>
                <?php elseif ($userRole === 'staff'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $safeBasePath; ?>staff/dashboard.php">
                            <i class="bi bi-shop-window me-1"></i>Staff Counter
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                <?php if (!$isLoggedIn): ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm px-3" href="<?php echo $safeBasePath; ?>login.php">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-beige btn-sm px-3" href="<?php echo $safeBasePath; ?>register.php">
                            <i class="bi bi-person-plus me-1"></i>Register
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <span class="navbar-text text-light small me-lg-2">
                            <i class="bi bi-person-circle me-1"></i>
                            <?php echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?>
                            <?php if ($userRole !== ''): ?>
                                <span class="badge bg-light text-dark ms-1 text-capitalize">
                                    <?php echo htmlspecialchars($userRole, ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            <?php endif; ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-beige btn-sm px-3" href="<?php echo $safeBasePath; ?>logout.php">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
