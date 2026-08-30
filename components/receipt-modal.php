<!-- Receipt Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom-0 pb-0">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="receiptModalLabel">Order Invoice / Receipt</h5>
                    <p class="text-muted small mb-0" id="receipt-order-number">Order #<?= htmlspecialchars($order['order_number'] ?? 'KK100201') ?></p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3">
                <div class="p-3 bg-light rounded-3 mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small text-muted">Order Date:</span>
                        <span class="small fw-bold text-dark"><?= date('d M Y, h:i A') ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small text-muted">Delivery Address:</span>
                        <span class="small fw-bold text-dark text-end" style="max-width: 60%;"><?= htmlspecialchars($order['delivery_address'] ?? 'Marathahalli, Bengaluru') ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="small text-muted">Payment:</span>
                        <span class="badge bg-success-subtle text-success fw-bold">PAID</span>
                    </div>
                </div>

                <h6 class="fw-bold small text-uppercase text-muted mb-2">Item Details</h6>
                <div class="border rounded-3 p-3 mb-3" id="receipt-items-container">
                    <?php if (!empty($order['items'])): ?>
                        <?php foreach ($order['items'] as $it): ?>
                        <div class="d-flex justify-content-between py-1 border-bottom last-border-0">
                            <div>
                                <div class="fw-bold small text-dark"><?= htmlspecialchars($it['product_name'] ?? 'Grocery Item') ?></div>
                                <div class="text-muted" style="font-size: 0.7rem;"><?= $it['quantity'] ?> × <?= format_currency($it['price']) ?></div>
                            </div>
                            <div class="fw-bold small text-dark"><?= format_currency($it['total_price']) ?></div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <div>
                                <div class="fw-bold small text-dark">Fresh Farm Veggies & Fruits</div>
                                <div class="text-muted" style="font-size: 0.7rem;">2 items</div>
                            </div>
                            <div class="fw-bold small text-dark">₹333.00</div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="p-3 bg-light rounded-3">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Item Total</span>
                        <span><?= format_currency($order['subtotal'] ?? 365) ?></span>
                    </div>
                    <div class="d-flex justify-content-between small text-success mb-1">
                        <span>Discount</span>
                        <span>-<?= format_currency($order['discount'] ?? 32) ?></span>
                    </div>
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Delivery Fee</span>
                        <span class="text-success fw-bold">FREE</span>
                    </div>
                    <div class="d-flex justify-content-between small text-muted mb-2">
                        <span>Delivery Tip</span>
                        <span><?= format_currency($order['delivery_tip'] ?? 20) ?></span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold text-dark pt-2 border-top">
                        <span>Total Paid</span>
                        <span class="text-success"><?= format_currency($order['total_amount'] ?? 353) ?></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-outline-secondary w-100 rounded-pill fw-bold" onclick="window.print()">
                    <span class="material-symbols-outlined align-middle fs-6 me-1">print</span> Print Receipt
                </button>
            </div>
        </div>
    </div>
</div>
