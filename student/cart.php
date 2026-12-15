<?php
/**
 * CanteenConnect - Shopping Cart & Checkout Preview Page
 *
 * Reads items from $_SESSION['cart'], enriches details from `food_items` via PDO,
 * and provides an order summary form for `online` or `preorder` checkout.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

$pageTitle = 'My Cart - CanteenConnect';
$basePath  = '../';

$flashSuccess = '';
$flashError   = '';

// Placeholder for backend cart update/remove & checkout handlers
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    // Member 2 / Member 3: Handle update_cart, remove_from_cart, and checkout POST actions here.
}

if (!empty($_SESSION['flash_success'])) {
    $flashSuccess = (string) $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}
if (!empty($_SESSION['flash_error'])) {
    $flashError = (string) $_SESSION['flash_error'];
    unset($_SESSION['flash_error']);
}

// Normalize $_SESSION['cart'] entries (supports [food_id => qty] or [food_id => ['quantity' => qty, ...]])
$rawCart    = (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) ? $_SESSION['cart'] : [];
$cartQtyMap = [];
foreach ($rawCart as $key => $entry) {
    if (is_array($entry)) {
        $fid = (int) ($entry['food_id'] ?? $key);
        $qty = (int) ($entry['quantity'] ?? $entry['qty'] ?? 1);
    } else {
        $fid = (int) $key;
        $qty = (int) $entry;
    }
    if ($fid > 0 && $qty > 0) {
        $cartQtyMap[$fid] = $qty;
    }
}

$cartItems   = [];
$subtotal    = 0.0;
$totalUnits  = 0;
$dbErrorMsg  = '';

if (!empty($cartQtyMap)) {
    $foodIds      = array_keys($cartQtyMap);
    $placeholders = implode(',', array_fill(0, count($foodIds), '?'));
    $dbFoodsById  = [];

    try {
        $stmt = $pdo->prepare(
            "SELECT food_id, food_name, price, image, availability, quantity
             FROM food_items
             WHERE food_id IN ($placeholders)"
        );
        $stmt->execute($foodIds);
        foreach ($stmt->fetchAll() as $row) {
            $dbFoodsById[(int) $row['food_id']] = $row;
        }
    } catch (PDOException $e) {
        error_log('CanteenConnect Cart DB Error: ' . $e->getMessage());
        $dbErrorMsg = 'Unable to refresh item prices from database right now.';
    }

    foreach ($cartQtyMap as $fid => $qty) {
        $dbRow      = $dbFoodsById[$fid] ?? null;
        $rawEntry   = is_array($rawCart[$fid] ?? null) ? $rawCart[$fid] : [];
        $foodName   = (string) ($dbRow['food_name'] ?? $rawEntry['food_name'] ?? ('Item #' . $fid));
        $unitPrice  = (float) ($dbRow['price'] ?? $rawEntry['price'] ?? 0);
        $image      = trim((string) ($dbRow['image'] ?? $rawEntry['image'] ?? ''));
        $stockQty   = $dbRow !== null ? (int) ($dbRow['quantity'] ?? 0) : 20;
        $isAvail    = $dbRow !== null ? (((int) ($dbRow['availability'] ?? 0) === 1) && $stockQty > 0) : true;
        $lineTotal  = $unitPrice * $qty;

        $subtotal   += $lineTotal;
        $totalUnits += $qty;

        $cartItems[] = [
            'food_id'      => $fid,
            'food_name'    => $foodName,
            'price'        => $unitPrice,
            'quantity'     => $qty,
            'line_total'   => $lineTotal,
            'image'        => $image,
            'stock_qty'    => $stockQty,
            'is_available' => $isAvail,
        ];
    }
}

if (!function_exists('resolveCartImageSrc')) {
    function resolveCartImageSrc(?string $imagePath): string
    {
        $imagePath = trim((string) $imagePath);
        if ($imagePath === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $imagePath) === 1 || str_starts_with($imagePath, '../') || str_starts_with($imagePath, '/')) {
            return $imagePath;
        }
        if (str_starts_with($imagePath, 'assets/')) {
            return '../' . $imagePath;
        }
        return '../assets/images/' . $imagePath;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="py-4 py-md-5">
    <div class="container">

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="h2 fw-bold mb-1">
                    <i class="bi bi-bag-check me-2" style="color: var(--cc-brown-primary);"></i>Your Food Cart
                </h1>
                <p class="cc-text-muted mb-0">
                    Review your selected canteen items, adjust quantities, and choose your order type.
                </p>
            </div>
            <a href="menu.php" class="btn btn-outline-brown">
                <i class="bi bi-arrow-left me-1"></i>Continue Browsing
            </a>
        </div>

        <?php if ($dbErrorMsg !== ''): ?>
            <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div><?php echo htmlspecialchars($dbErrorMsg, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
        <?php endif; ?>

        <?php if ($flashSuccess !== ''): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <div><?php echo htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8'); ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($flashError !== ''): ?>
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div><?php echo htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8'); ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (empty($cartItems)): ?>
            <!-- Empty Cart State -->
            <div class="cc-card p-5 text-center">
                <div class="cc-icon-box mx-auto mb-3" style="width: 72px; height: 72px; font-size: 2rem;">
                    <i class="bi bi-cart-x"></i>
                </div>
                <h2 class="h4 fw-bold mb-2">Your cart is currently empty</h2>
                <p class="cc-text-muted mb-4 mx-auto" style="max-width: 460px;">
                    Looks like you haven't added any snacks or meals yet. Browse today's canteen menu to start your order.
                </p>
                <a href="menu.php" class="btn btn-brown btn-lg px-4">
                    <i class="bi bi-journal-text me-2"></i>Browse Menu
                </a>
            </div>
        <?php else: ?>
            <div class="row g-4 align-items-start">
                <!-- Left Column: Cart Items -->
                <div class="col-12 col-lg-8">
                    <div class="cc-card p-3 p-md-4">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <h2 class="h5 fw-bold mb-0">Selected Items</h2>
                            <span class="badge rounded-pill cc-cart-badge px-3 py-2">
                                <?php echo htmlspecialchars((string) $totalUnits, ENT_QUOTES, 'UTF-8'); ?> unit(s)
                            </span>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Item</th>
                                        <th scope="col">Unit Price</th>
                                        <th scope="col" style="min-width: 175px;">Quantity</th>
                                        <th scope="col" class="text-end">Subtotal</th>
                                        <th scope="col" class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cartItems as $item): ?>
                                        <?php
                                        $fid      = (int) $item['food_id'];
                                        $imgSrc   = resolveCartImageSrc($item['image']);
                                        $maxStock = $item['stock_qty'] > 0 ? min($item['stock_qty'], 20) : 20;
                                        ?>
                                        <tr data-cart-row data-unit-price="<?php echo htmlspecialchars(number_format($item['price'], 2, '.', ''), ENT_QUOTES, 'UTF-8'); ?>">
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="rounded-3 overflow-hidden flex-shrink-0 d-flex align-items-center justify-content-center"
                                                         style="width: 56px; height: 56px; background-color: var(--cc-beige-soft); border: 1px solid var(--cc-border-tan);">
                                                        <?php if ($imgSrc !== ''): ?>
                                                            <img src="<?php echo htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8'); ?>"
                                                                 alt="<?php echo htmlspecialchars($item['food_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                                                 class="w-100 h-100 object-fit-cover"
                                                                 onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                                                            <i class="bi bi-cup-hot d-none cc-text-muted fs-5"></i>
                                                        <?php else: ?>
                                                            <i class="bi bi-cup-hot cc-text-muted fs-5"></i>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold">
                                                            <?php echo htmlspecialchars($item['food_name'], ENT_QUOTES, 'UTF-8'); ?>
                                                        </div>
                                                        <?php if (!$item['is_available']): ?>
                                                            <span class="badge bg-danger-subtle text-danger small">Currently Unavailable</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                &#8377;<?php echo htmlspecialchars(number_format($item['price'], 2), ENT_QUOTES, 'UTF-8'); ?>
                                            </td>
                                            <td>
                                                <form method="POST" action="" class="d-flex align-items-center gap-1">
                                                    <input type="hidden" name="action" value="update_cart">
                                                    <input type="hidden" name="food_id" value="<?php echo htmlspecialchars((string) $fid, ENT_QUOTES, 'UTF-8'); ?>">
                                                    <div class="input-group input-group-sm" style="max-width: 135px;">
                                                        <button class="btn btn-outline-secondary qty-dec" type="button" aria-label="Decrease quantity">&minus;</button>
                                                        <input type="number"
                                                               class="form-control text-center cart-qty-input"
                                                               name="quantity"
                                                               value="<?php echo htmlspecialchars((string) $item['quantity'], ENT_QUOTES, 'UTF-8'); ?>"
                                                               min="1"
                                                               max="<?php echo htmlspecialchars((string) $maxStock, ENT_QUOTES, 'UTF-8'); ?>"
                                                               aria-label="Item quantity">
                                                        <button class="btn btn-outline-secondary qty-inc" type="button" aria-label="Increase quantity">+</button>
                                                    </div>
                                                    <button type="submit" class="btn btn-beige btn-sm" title="Update quantity">
                                                        <i class="bi bi-arrow-repeat"></i>
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="text-end fw-semibold">
                                                &#8377;<span class="line-subtotal"><?php echo htmlspecialchars(number_format($item['line_total'], 2), ENT_QUOTES, 'UTF-8'); ?></span>
                                            </td>
                                            <td class="text-end">
                                                <form method="POST" action="" class="d-inline">
                                                    <input type="hidden" name="action" value="remove_from_cart">
                                                    <input type="hidden" name="food_id" value="<?php echo htmlspecialchars((string) $fid, ENT_QUOTES, 'UTF-8'); ?>">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Remove item">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Order Summary -->
                <div class="col-12 col-lg-4">
                    <div class="cc-card p-4">
                        <h2 class="h5 fw-bold mb-3 pb-2 border-bottom">Order Summary</h2>

                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="cc-text-muted">Items Subtotal</span>
                            <span class="fw-semibold">&#8377;<span id="summarySubtotal"><?php echo htmlspecialchars(number_format($subtotal, 2), ENT_QUOTES, 'UTF-8'); ?></span></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 small">
                            <span class="cc-text-muted">Canteen Service Fee</span>
                            <span class="text-success fw-semibold">Free</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-3 mb-3 border-top border-bottom">
                            <span class="fw-bold fs-5">Total Amount</span>
                            <span class="fw-bold fs-4" style="color: var(--cc-brown-primary);">
                                &#8377;<span id="summaryTotal"><?php echo htmlspecialchars(number_format($subtotal, 2), ENT_QUOTES, 'UTF-8'); ?></span>
                            </span>
                        </div>

                        <form id="checkoutForm" method="POST" action="" class="needs-validation" novalidate>
                            <input type="hidden" name="action" value="checkout">

                            <div class="mb-3">
                                <label for="order_type" class="form-label fw-semibold">Order Type</label>
                                <select class="form-select" id="order_type" name="order_type" required>
                                    <option value="online" selected>Order Now (Online)</option>
                                    <option value="preorder">Advance Preorder</option>
                                </select>
                            </div>

                            <div class="mb-4 d-none" id="pickupTimeWrapper">
                                <label for="pickup_time" class="form-label fw-semibold">
                                    Preferred Pickup Date &amp; Time
                                </label>
                                <input type="datetime-local"
                                       class="form-control"
                                       id="pickup_time"
                                       name="pickup_time">
                                <div class="form-text">Choose when you will collect your preorder.</div>
                                <div class="invalid-feedback">Please select a pickup date and time for preorders.</div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-brown btn-lg">
                                    <i class="bi bi-qr-code-scan me-2"></i>Proceed to Checkout
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const orderTypeSelect = document.getElementById('order_type');
    const pickupWrapper = document.getElementById('pickupTimeWrapper');
    const pickupInput = document.getElementById('pickup_time');
    const checkoutForm = document.getElementById('checkoutForm');

    function syncPickupVisibility() {
        if (!orderTypeSelect || !pickupWrapper || !pickupInput) {
            return;
        }
        if (orderTypeSelect.value === 'preorder') {
            pickupWrapper.classList.remove('d-none');
            pickupInput.required = true;
        } else {
            pickupWrapper.classList.add('d-none');
            pickupInput.required = false;
            pickupInput.value = '';
        }
    }

    if (orderTypeSelect) {
        orderTypeSelect.addEventListener('change', syncPickupVisibility);
        syncPickupVisibility();
    }

    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function (event) {
            syncPickupVisibility();
            if (!checkoutForm.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            checkoutForm.classList.add('was-validated');
        });
    }

    function recalculateSummary() {
        let total = 0;
        document.querySelectorAll('[data-cart-row]').forEach(function (row) {
            const price = parseFloat(row.getAttribute('data-unit-price')) || 0;
            const qtyInput = row.querySelector('.cart-qty-input');
            const qty = Math.max(1, parseInt(qtyInput.value, 10) || 1);
            const lineTotal = price * qty;
            total += lineTotal;
            const subEl = row.querySelector('.line-subtotal');
            if (subEl) {
                subEl.textContent = lineTotal.toFixed(2);
            }
        });
        const subTotalEl = document.getElementById('summarySubtotal');
        const totalEl = document.getElementById('summaryTotal');
        if (subTotalEl) {
            subTotalEl.textContent = total.toFixed(2);
        }
        if (totalEl) {
            totalEl.textContent = total.toFixed(2);
        }
    }

    document.querySelectorAll('[data-cart-row]').forEach(function (row) {
        const qtyInput = row.querySelector('.cart-qty-input');
        const decBtn = row.querySelector('.qty-dec');
        const incBtn = row.querySelector('.qty-inc');
        const maxQty = parseInt(qtyInput.getAttribute('max'), 10) || 20;

        decBtn.addEventListener('click', function () {
            const current = parseInt(qtyInput.value, 10) || 1;
            if (current > 1) {
                qtyInput.value = current - 1;
                recalculateSummary();
            }
        });

        incBtn.addEventListener('click', function () {
            const current = parseInt(qtyInput.value, 10) || 1;
            if (current < maxQty) {
                qtyInput.value = current + 1;
                recalculateSummary();
            }
        });

        qtyInput.addEventListener('input', recalculateSummary);
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
