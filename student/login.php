<?php
/**
 * CanteenConnect - Login Page
 *
 * Self-contained Bootstrap 5 login form using PDO config and shared theme,
 * ready for backend authentication logic.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

$pageTitle  = 'Login - CanteenConnect';
$basePath   = '../';
$errorMsg   = '';
$successMsg = '';

$emailValue = trim((string) ($_POST['email'] ?? ''));

// Placeholder for backend login handler (placed before HTML output for clean redirects)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    // Member 2: Verify user credentials via PDO prepared statement and redirect by role.
}

// Support optional session flash alerts or query notifications
if (!empty($_SESSION['flash_error'])) {
    $errorMsg = (string) $_SESSION['flash_error'];
    unset($_SESSION['flash_error']);
}
if (!empty($_SESSION['flash_success'])) {
    $successMsg = (string) $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
} elseif (isset($_GET['registered']) && $_GET['registered'] === '1') {
    $successMsg = 'Registration successful. Please log in with your email and password.';
} elseif (isset($_GET['logout']) && $_GET['logout'] === '1') {
    $successMsg = 'You have been logged out successfully.';
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5">
                <div class="cc-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="cc-icon-box mx-auto mb-3">
                            <i class="bi bi-cup-hot-fill"></i>
                        </div>
                        <h1 class="h3 fw-bold mb-1">Welcome Back</h1>
                        <p class="cc-text-muted small mb-0">
                            Sign in to your CanteenConnect account
                        </p>
                    </div>

                    <!-- Server Feedback Alert Area -->
                    <?php if ($errorMsg !== ''): ?>
                        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <div><?php echo htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8'); ?></div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($successMsg !== ''): ?>
                        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <div><?php echo htmlspecialchars($successMsg, ENT_QUOTES, 'UTF-8'); ?></div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form id="loginForm" method="POST" action="" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                <input type="email"
                                       class="form-control"
                                       id="email"
                                       name="email"
                                       maxlength="150"
                                       placeholder="Enter your email"
                                       value="<?php echo htmlspecialchars($emailValue, ENT_QUOTES, 'UTF-8'); ?>"
                                       required>
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                <input type="password"
                                       class="form-control"
                                       id="password"
                                       name="password"
                                       placeholder="Enter your password"
                                       required>
                                <button class="btn btn-outline-secondary"
                                        type="button"
                                        id="togglePassword"
                                        aria-label="Show or hide password">
                                    <i class="bi bi-eye" id="togglePasswordIcon"></i>
                                </button>
                                <div class="invalid-feedback">Please enter your password.</div>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-brown btn-lg">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login
                            </button>
                        </div>

                        <div class="text-center small cc-text-muted">
                            New to CanteenConnect?
                            <a href="register.php" class="fw-semibold text-decoration-none" style="color: var(--cc-brown-primary);">
                                Create an account
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const loginForm = document.getElementById('loginForm');
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.getElementById('togglePassword');
    const toggleIcon = document.getElementById('togglePasswordIcon');

    toggleBtn.addEventListener('click', function () {
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });

    loginForm.addEventListener('submit', function (event) {
        if (!loginForm.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        loginForm.classList.add('was-validated');
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
