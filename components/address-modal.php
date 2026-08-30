<?php
$currentLoc = $_SESSION['delivery_location'] ?? DEFAULT_LOCATION;
?>
<!-- Address Modal -->
<div class="modal fade" id="addressModal" tabindex="-1" aria-labelledby="addressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="addressModalLabel">Delivery Address</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3">
                <form id="address-form">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Address Type</label>
                        <div class="d-flex gap-2">
                            <input type="radio" class="btn-check" name="address_type" id="addr-home" value="Home" checked>
                            <label class="btn btn-outline-secondary btn-sm px-3 rounded-pill" for="addr-home">Home</label>
                            
                            <input type="radio" class="btn-check" name="address_type" id="addr-work" value="Work">
                            <label class="btn btn-outline-secondary btn-sm px-3 rounded-pill" for="addr-work">Work</label>
                            
                            <input type="radio" class="btn-check" name="address_type" id="addr-other" value="Other">
                            <label class="btn btn-outline-secondary btn-sm px-3 rounded-pill" for="addr-other">Other</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">House / Flat / Block No. & Street</label>
                        <input type="text" class="form-control" id="addr-line" name="address_line" value="Flat 302, Sai Garden, <?= htmlspecialchars($currentLoc) ?>" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Locality / Area</label>
                            <input type="text" class="form-control" id="addr-area" name="area" value="<?= htmlspecialchars($currentLoc) ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Pincode</label>
                            <input type="text" class="form-control" id="addr-pincode" name="pincode" value="560037" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Delivery Instructions (Optional)</label>
                        <input type="text" class="form-control" id="addr-notes" name="notes" placeholder="e.g. Leave at security gate, ring bell">
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2.5 fw-bold rounded-pill" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                        Save & Use Address
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
