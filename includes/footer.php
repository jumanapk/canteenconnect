<?php
/**
 * CanteenConnect - Shared Page Footer
 */

$basePath     = $basePath ?? '';
$safeBasePath = htmlspecialchars((string) $basePath, ENT_QUOTES, 'UTF-8');
$currentYear  = htmlspecialchars(date('Y'), ENT_QUOTES, 'UTF-8');
?>
</main>

<footer class="cc-footer py-4 mt-5">
    <div class="container">
        <div class="row gy-3 align-items-center">
            <div class="col-12 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-cup-hot-fill text-warning"></i>
                    <span class="fw-bold fs-5">CanteenConnect</span>
                </div>
                <p class="mb-0 small opacity-75">
                    AI-Powered College Canteen Food Ordering &amp; Management System
                    <br>
                    Noble Women's College, Manjeri
                </p>
            </div>

            <div class="col-12 col-md-6 text-md-end">
                <div class="d-flex flex-wrap justify-content-md-end gap-3 small mb-2">
                    <a href="<?php echo $safeBasePath; ?>index.php">Home</a>
                    <a href="<?php echo $safeBasePath; ?>student/menu.php">Browse Menu</a>
                    <a href="<?php echo $safeBasePath; ?>login.php">Login</a>
                    <a href="<?php echo $safeBasePath; ?>register.php">Register</a>
                </div>
                <p class="mb-0 small opacity-75">
                    &copy; <?php echo $currentYear; ?> CanteenConnect &middot; Noble Women's College, Manjeri
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
