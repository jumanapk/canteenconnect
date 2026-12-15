<?php
/**
 * CanteenConnect - Student & Teacher Registration Page
 *
 * Uses PDO prepared statements to populate departments from `departments`
 * and provides a self-contained POST form ready for backend auth handling.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

$pageTitle  = 'Register - CanteenConnect';
$basePath   = '../';
$errorMsg   = '';
$successMsg = '';

// Preserve submitted values safely on POST
$formData = [
    'name'          => trim((string) ($_POST['name'] ?? '')),
    'email'         => trim((string) ($_POST['email'] ?? '')),
    'phone'         => trim((string) ($_POST['phone'] ?? '')),
    'department_id' => (string) ($_POST['department_id'] ?? ''),
    'role'          => (string) ($_POST['role'] ?? 'student'),
];

// Only allow public signup for student or teacher roles
if (!in_array($formData['role'], ['student', 'teacher'], true)) {
    $formData['role'] = 'student';
}

// Placeholder for backend registration handler (placed before HTML output for clean redirects)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    // Member 2: Validate inputs, hash password, and insert into `users` here.
}

// Support optional session flash alerts from external auth handlers
if (!empty($_SESSION['flash_error'])) {
    $errorMsg = (string) $_SESSION['flash_error'];
    unset($_SESSION['flash_error']);
}
if (!empty($_SESSION['flash_success'])) {
    $successMsg = (string) $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}

// Fetch departments dynamically using a PDO prepared statement
$departments = [];
try {
    $deptStmt = $pdo->prepare('SELECT department_id, department_name FROM departments ORDER BY department_name ASC');
    $deptStmt->execute();
    $departments = $deptStmt->fetchAll();
} catch (PDOException $e) {
    error_log('CanteenConnect Register - Department fetch error: ' . $e->getMessage());
    if ($errorMsg === '') {
        $errorMsg = 'Unable to load department list right now. Please try again shortly.';
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-9 col-lg-7 col-xl-6">
                <div class="cc-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="cc-icon-box mx-auto mb-3">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>
                        <h1 class="h3 fw-bold mb-1">Create Your Account</h1>
                        <p class="cc-text-muted small mb-0">
                            Register as a Student or Teacher to order from CanteenConnect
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

                    <form id="registerForm" method="POST" action="" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                <input type="text"
                                       class="form-control"
                                       id="name"
                                       name="name"
                                       maxlength="100"
                                       placeholder="Enter your full name"
                                       value="<?php echo htmlspecialchars($formData['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                       required>
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-sm-6">
                                <label for="email" class="form-label fw-semibold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                    <input type="email"
                                           class="form-control"
                                           id="email"
                                           name="email"
                                           maxlength="150"
                                           placeholder="name@college.edu"
                                           value="<?php echo htmlspecialchars($formData['email'], ENT_QUOTES, 'UTF-8'); ?>"
                                           required>
                                    <div class="invalid-feedback">Please enter a valid email address.</div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="phone" class="form-label fw-semibold">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-telephone"></i></span>
                                    <input type="tel"
                                           class="form-control"
                                           id="phone"
                                           name="phone"
                                           maxlength="20"
                                           pattern="[0-9+\-\s]{7,20}"
                                           placeholder="e.g. 9876543210"
                                           value="<?php echo htmlspecialchars($formData['phone'], ENT_QUOTES, 'UTF-8'); ?>"
                                           required>
                                    <div class="invalid-feedback">Please enter a valid phone number (7-20 digits).</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-sm-7">
                                <label for="department_id" class="form-label fw-semibold">Department</label>
                                <select class="form-select"
                                        id="department_id"
                                        name="department_id"
                                        <?php echo !empty($departments) ? 'required' : ''; ?>>
                                    <?php if (empty($departments)): ?>
                                        <option value="">No departments added yet</option>
                                    <?php else: ?>
                                        <option value="" disabled <?php echo $formData['department_id'] === '' ? 'selected' : ''; ?>>
                                            Select your department
                                        </option>
                                        <?php foreach ($departments as $dept): ?>
                                            <?php
                                            $deptId   = (string) ($dept['department_id'] ?? '');
                                            $deptName = (string) ($dept['department_name'] ?? '');
                                            $selected = ($formData['department_id'] === $deptId) ? 'selected' : '';
                                            ?>
                                            <option value="<?php echo htmlspecialchars($deptId, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $selected; ?>>
                                                <?php echo htmlspecialchars($deptName, ENT_QUOTES, 'UTF-8'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <div class="invalid-feedback">Please choose your department.</div>
                            </div>

                            <div class="col-12 col-sm-5">
                                <label for="role" class="form-label fw-semibold">Role</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="student" <?php echo $formData['role'] === 'student' ? 'selected' : ''; ?>>Student</option>
                                    <option value="teacher" <?php echo $formData['role'] === 'teacher' ? 'selected' : ''; ?>>Teacher</option>
                                </select>
                                <div class="invalid-feedback">Please select your role.</div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-12 col-sm-6">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <div class="input-group">
                                    <input type="password"
                                           class="form-control"
                                           id="password"
                                           name="password"
                                           minlength="6"
                                           placeholder="Min. 6 characters"
                                           required>
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password" aria-label="Toggle password visibility">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <div class="invalid-feedback">Password must be at least 6 characters.</div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="confirm_password" class="form-label fw-semibold">Confirm Password</label>
                                <div class="input-group">
                                    <input type="password"
                                           class="form-control"
                                           id="confirm_password"
                                           name="confirm_password"
                                           minlength="6"
                                           placeholder="Re-enter password"
                                           required>
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="confirm_password" aria-label="Toggle confirm password visibility">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <div class="invalid-feedback" id="confirmPasswordFeedback">Passwords must match.</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-brown btn-lg">
                                <i class="bi bi-person-check me-2"></i>Register Account
                            </button>
                        </div>

                        <div class="text-center small cc-text-muted">
                            Already have an account?
                            <a href="login.php" class="fw-semibold text-decoration-none" style="color: var(--cc-brown-primary);">
                                Login here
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
    const form = document.getElementById('registerForm');
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('confirm_password');
    const confirmFeedback = document.getElementById('confirmPasswordFeedback');

    function validatePasswordMatch() {
        if (confirmInput.value === '') {
            confirmInput.setCustomValidity('Please confirm your password.');
            confirmFeedback.textContent = 'Please confirm your password.';
        } else if (passwordInput.value !== confirmInput.value) {
            confirmInput.setCustomValidity('Passwords do not match.');
            confirmFeedback.textContent = 'Passwords do not match.';
        } else {
            confirmInput.setCustomValidity('');
        }
    }

    passwordInput.addEventListener('input', validatePasswordMatch);
    confirmInput.addEventListener('input', validatePasswordMatch);

    document.querySelectorAll('.toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = document.getElementById(btn.getAttribute('data-target'));
            const icon = btn.querySelector('i');
            if (target.type === 'password') {
                target.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                target.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    });

    form.addEventListener('submit', function (event) {
        validatePasswordMatch();
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
