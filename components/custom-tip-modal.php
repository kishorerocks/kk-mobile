<!-- Custom Tip Modal -->
<div class="modal fade" id="customTipModal" tabindex="-1" aria-labelledby="customTipModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom-0 pb-0">
                <h6 class="modal-title fw-bold text-dark" id="customTipModalLabel">Enter Custom Tip</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3">
                <p class="text-muted small mb-3">100% of your tip goes directly to your delivery partner.</p>
                <div class="input-group mb-3">
                    <span class="input-group-text bg-light fw-bold">₹</span>
                    <input type="number" id="custom-tip-input" class="form-control form-control-lg fw-bold text-dark" placeholder="30" min="0" max="500" step="5" value="30">
                </div>
                <div class="d-flex gap-2 mb-3">
                    <button type="button" class="btn btn-outline-secondary btn-sm flex-fill quick-tip-preset" data-val="25">₹25</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm flex-fill quick-tip-preset" data-val="35">₹35</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm flex-fill quick-tip-preset" data-val="75">₹75</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm flex-fill quick-tip-preset" data-val="100">₹100</button>
                </div>
                <button type="button" id="btn-apply-custom-tip" class="btn btn-success w-100 py-2 fw-bold rounded-pill" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                    Add Tip
                </button>
            </div>
        </div>
    </div>
</div>
