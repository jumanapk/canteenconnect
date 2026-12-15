<?php
/**
 * CanteenConnect - User Profile Page
 *
 * Fetches logged-in user details joined with `departments` via PDO prepared statements,
 * and provides Edit Profile and Change Password UI cards.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

$pageTitle = 'My Profile - CanteenConnect';
$basePath  = '../';

$userId     = (int) ($_SESSION['user_id'] ?? 0);
$isLoggedIn = $userId > 0;

$errorMsg   = '';
$successMsg = '';

// Placeholder for backend profile & password update handlers
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    // Member 2: Handle update_profile and change_password POST actions via PDO here.
}

if (!empty($_SESSION['flash_error'])) {
    $errorMsg = (string) $_SESSION['flash_error'];
    unset($_SESSION['flash_error']);
}
if (!empty($_SESSION['flash_success'])) {
    $successMsg = (string) $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}

$departments = [];
$userProfile = null;

try {
    // Fetch departments for the Edit Profile dropdown
    $deptStmt = $pdo->prepare('SELECT department_id, department_name FROM departments ORDER BY department_name ASC');
    $deptStmt->execute();
    $departments = $deptStmt->fetchAll();

    if ($isLoggedIn) {
        $userStmt = $pdo->prepare(
            'SELECT u.user_id, u.name, u.email, u.phone, u.department_id, u.role, u.created_at,
                    d.department_name
             FROM users u
             LEFT JOIN departments d ON u.department_id = d.department_id
             WHERE u.user_id = :user_id
             LIMIT 1'
        );
        $userStmt->execute([':user_id' => $userId]);
        $fetchedUser = $userStmt->fetch();
        if (is_array($fetchedUser)) {
            $userProfile = $fetchedUser;
        }
    }
} catch (PDOException $e) {
    error_log('CanteenConnect Profile DB Error: ' . $e->getMessage());
    if ($errorMsg === '') {
        $errorMsg = 'Unable to load profile details right now. Please try again shortly.';
    }
}

// Fallback display values for Guest Preview Mode or missing record
$displayName       = (string) ($userProfile['name'] ?? $_SESSION['name'] ?? 'Guest Preview User');
$displayEmail      = (string) ($userProfile['email'] ?? 'student@college.edu');
$displayPhone      = (string) ($userProfile['phone'] ?? 'Not added');
$displayRole       = strtolower((string) ($userProfile['role'] ?? $_SESSION['role'] ?? 'student'));
$displayDeptId     = (string) ($userProfile['department_id'] ?? '');
$displayDeptName   = (string) ($userProfile['department_name'] ?? 'Not assigned');
$displayCreatedAt  = !empty($userProfile['created_at'])
    ? date('d M Y', strtotime((string) $userProfile['created_at']))
    : 'Preview Mode';

// Preserve POST edits if submitted
$editName   = trim((string) ($_POST['name'] ?? ($userProfile['name'] ?? '')));
$editPhone  = trim((string) ($_POST['phone'] ?? ($userProfile['phone'] ?? '')));
$editDeptId = (string) ($_POST['department_id'] ?? $displayDeptId);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="py-4 py-md-5">
    <div class="container">

        <?php if (!$isLoggedIn): ?>
            <div class="cc-card p-4 mb-4 border-2">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div>
                        <span class="badge rounded-pill text-bg-warning text-dark mb-2">
                            <i class="bi bi-eye me-1"></i>Guest Preview Mode
                        </span>
                        <h1 class="h4 fw-bold mb-1">Sign in to view and manage your profile</h1>
                        <p class="cc-text-muted small mb-0">
                            You are currently viewing a frontend preview of the profile page. Please log in to load your account details.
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

        <?php if ($errorMsg !== ''): ?>
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div><?php echo htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8'); ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($successMsg !== ''): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <div><?php echo htmlspecialchars($successMsg, ENT_QUOTES, 'UTF-8'); ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4 align-items-start">
            <!-- Left Column: Profile Summary -->
            <div class="col-12 col-lg-4">
                <div class="cc-card p-4 text-center">
                    <div class="cc-icon-box mx-auto mb-3" style="width: 76px; height: 76px; font-size: 2.2rem;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h2 class="h4 fw-bold mb-1">
                        <?php echo htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8'); ?>
                    </h2>
                    <span class="badge rounded-pill text-capitalize px-3 py-2 mb-3" style="background-color: var(--cc-beige-soft); color: var(--cc-brown-dark); border: 1px solid var(--cc-border-tan);">
                        <?php echo htmlspecialchars($displayRole, ENT_QUOTES, 'UTF-8'); ?>
                    </span>

                    <div class="text-start mt-3 pt-3 border-top small">
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="cc-text-muted">Email</span>
                            <span class="fw-medium text-break ms-2"><?php echo htmlspecialchars($displayEmail, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="cc-text-muted">Phone</span>
                            <span class="fw-medium"><?php echo htmlspecialchars($displayPhone !== '' ? $displayPhone : 'Not added', ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="cc-text-muted">Department</span>
                            <span class="fw-medium"><?php echo htmlspecialchars($displayDeptName, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <div class="d-flex justify-content-between pt-2">
                            <span class="cc-text-muted">Member Since</span>
                            <span class="fw-medium"><?php echo htmlspecialchars($displayCreatedAt, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Edit Profile & Change Password -->
            <div class="col-12 col-lg-8">
                <!-- Edit Profile Card -->
                <div class="cc-card p-4 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <i class="bi bi-pencil-square fs-5" style="color: var(--cc-brown-primary);"></i>
                        <h2 class="h5 fw-bold mb-0">Edit Profile</h2>
                    </div>

                    <form id="editProfileForm" method="POST" action="" class="needs-validation" novalidate>
                        <input type="hidden" name="action" value="update_profile">

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label for="profile_name" class="form-label fw-semibold">Full Name</label>
                                <input type="text"
                                       class="form-control"
                                       id="profile_name"
                                       name="name"
                                       maxlength="100"
                                       placeholder="Enter full name"
                                       value="<?php echo htmlspecialchars($editName, ENT_QUOTES, 'UTF-8'); ?>"
                                       <?php echo $isLoggedIn ? '' : 'disabled'; ?>
                                       required>
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="profile_phone" class="form-label fw-semibold">Phone Number</label>
                                <input type="tel"
                                       class="form-control"
                                       id="profile_phone"
                                       name="phone"
                                       maxlength="20"
                                       pattern="[0-9+\-\s]{7,20}"
                                       placeholder="e.g. 9876543210"
                                       value="<?php echo htmlspecialchars($editPhone, ENT_QUOTES, 'UTF-8'); ?>"
                                       <?php echo $isLoggedIn ? '' : 'disabled'; ?>
                                       required>
                                <div class="invalid-feedback">Please enter a valid phone number.</div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-12 col-md-6">
                                <label for="profile_email" class="form-label fw-semibold">Email Address</label>
                                <input type="email"
                                       class="form-control"
                                       id="profile_email"
                                       value="<?php echo htmlspecialchars($displayEmail, ENT_QUOTES, 'UTF-8'); ?>"
                                       readonly
                                       disabled>
                                <div class="form-text">Registered email cannot be changed directly.</div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="profile_department" class="form-label fw-semibold">Department</label>
                                <select class="form-select"
                                        id="profile_department"
                                        name="department_id"
                                        <?php echo $isLoggedIn ? '' : 'disabled'; ?>
                                        <?php echo ($isLoggedIn && !empty($departments)) ? 'required' : ''; ?>>
                                    <?php if (empty($departments)): ?>
                                        <option value="">No departments added yet</option>
                                    <?php else: ?>
                                        <option value="" disabled <?php echo $editDeptId === '' ? 'selected' : ''; ?>>
                                            Select your department
                                        </option>
                                        <?php foreach ($departments as $dept): ?>
                                            <?php
                                            $deptId   = (string) ($dept['department_id'] ?? '');
                                            $deptName = (string) ($dept['department_name'] ?? '');
                                            $selected = ($editDeptId === $deptId) ? 'selected' : '';
                                            ?>
                                            <option value="<?php echo htmlspecialchars($deptId, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $selected; ?>>
                                                <?php echo htmlspecialchars($deptName, ENT_QUOTES, 'UTF-8'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <div class="invalid-feedback">Please choose your department.</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-brown px-4" <?php echo $isLoggedIn ? '' : 'disabled'; ?>>
                                <i class="bi bi-check2-circle me-1"></i>Save Profile Changes
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Change Password Card -->
                <div class="cc-card p-4">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <i class="bi bi-shield-lock fs-5" style="color: var(--cc-brown-primary);"></i>
                        <h2 class="h5 fw-bold mb-0">Change Password</h2>
                    </div>

                    <form id="changePasswordForm" method="POST" action="" class="needs-validation" novalidate>
                        <input type="hidden" name="action" value="change_password">

                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-semibold">Current Password</label>
                            <div class="input-group">
                                <input type="password"
                                       class="form-control"
                                       id="current_password"
                                       name="current_password"
                                       placeholder="Enter current password"
                                       <?php echo $isLoggedIn ? '' : 'disabled'; ?>
                                       required>
                                <button class="btn btn-outline-secondary toggle-pwd" type="button" data-target="current_password" aria-label="Toggle current password">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <div class="invalid-feedback">Please enter your current password.</div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-12 col-md-6">
                                <label for="new_password" class="form-label fw-semibold">New Password</label>
                                <div class="input-group">
                                    <input type="password"
                                           class="form-control"
                                           id="new_password"
                                           name="new_password"
                                           minlength="6"
                                           placeholder="Min. 6 characters"
                                           <?php echo $isLoggedIn ? '' : 'disabled'; ?>
                                           required>
                                    <button class="btn btn-outline-secondary toggle-pwd" type="button" data-target="new_password" aria-label="Toggle new password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <div class="invalid-feedback">New password must be at least 6 characters.</div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="confirm_new_password" class="form-label fw-semibold">Confirm New Password</label>
                                <div class="input-group">
                                    <input type="password"
                                           class="form-control"
                                           id="confirm_new_password"
                                           name="confirm_new_password"
                                           minlength="6"
                                           placeholder="Re-enter new password"
                                           <?php echo $isLoggedIn ? '' : 'disabled'; ?>
                                           required>
                                    <button class="btn btn-outline-secondary toggle-pwd" type="button" data-target="confirm_new_password" aria-label="Toggle confirm new password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <div class="invalid-feedback" id="confirmNewPwdFeedback">Passwords must match.</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-outline-brown px-4" <?php echo $isLoggedIn ? '' : 'disabled'; ?>>
                                <i class="bi bi-key me-1"></i>Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editProfileForm = document.getElementById('editProfileForm');
    const changePwdForm = document.getElementById('changePasswordForm');
    const newPwd = document.getElementById('new_password');
    const confirmNewPwd = document.getElementById('confirm_new_password');
    const confirmFeedback = document.getElementById('confirmNewPwdFeedback');

    function checkNewPasswordMatch() {
        if (!newPwd || !confirmNewPwd) {
            return;
        }
        if (confirmNewPwd.value === '') {
            confirmNewPwd.setCustomValidity('Please confirm your new password.');
            confirmFeedback.textContent = 'Please confirm your new password.';
        } else if (newPwd.value !== confirmNewPwd.value) {
            confirmNewPwd.setCustomValidity('Passwords do not match.');
            confirmFeedback.textContent = 'Passwords do not match.';
        } else {
            confirmNewPwd.setCustomValidity('');
        }
    }

    if (newPwd && confirmNewPwd) {
        newPwd.addEventListener('input', checkNewPasswordMatch);
        confirmNewPwd.addEventListener('input', checkNewPasswordMatch);
    }

    document.querySelectorAll('.toggle-pwd').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = document.getElementById(btn.getAttribute('data-target'));
            const icon = btn.querySelector('i');
            if (target && target.type === 'password') {
                target.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else if (target) {
                target.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    });

    if (editProfileForm) {
        editProfileForm.addEventListener('submit', function (event) {
            if (!editProfileForm.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            editProfileForm.classList.add('was-validated');
        });
    }

    if (changePwdForm) {
        changePwdForm.addEventListener('submit', function (event) {
            checkNewPasswordMatch();
            if (!changePwdForm.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            changePwdForm.classList.add('was-validated');
        });
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
