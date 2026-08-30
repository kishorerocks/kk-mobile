<!-- Quick View Modal Component -->
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 pb-0 pe-4 pt-4">
                <span class="badge bg-success-subtle text-success fw-bold px-2 py-1 text-uppercase" id="qvCategory" style="font-size: 0.75rem;">Category</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 pt-2">
                <div class="row g-4 align-items-center">
                    <div class="col-12 col-md-5 text-center">
                        <div class="bg-light rounded-4 p-4 d-flex align-items-center justify-content-center position-relative" style="min-height: 240px;">
                            <span id="qvBadge" class="position-absolute top-0 start-0 m-3 badge bg-success fw-bold px-2 py-1 d-none">BESTSELLER</span>
                            <img id="qvImage" src="" alt="Product" class="img-fluid rounded-3" style="max-height: 200px; object-fit: contain;">
                        </div>
                    </div>
                    <div class="col-12 col-md-7">
                        <h3 class="h4 fw-black text-dark mb-1" id="qvName">Product Name</h3>
                        <div class="text-muted small fw-bold mb-3" id="qvUnit">500 ml</div>
                        
                        <div class="d-flex align-items-baseline gap-3 mb-3">
                            <span class="h3 fw-black text-dark mb-0" id="qvPrice">₹0</span>
                            <span class="text-muted text-decoration-line-through fs-5" id="qvOldPrice">₹0</span>
                            <span class="badge bg-danger-subtle text-danger fw-bold px-2 py-1" id="qvDiscount">10% OFF</span>
                        </div>

                        <p class="text-muted small mb-4" id="qvDescription" style="line-height: 1.6;">
                            Product description goes here...
                        </p>

                        <div class="bg-light rounded-3 p-3 mb-4">
                            <div class="d-flex align-items-center gap-2 text-dark small mb-1">
                                <span class="material-symbols-outlined text-success fs-5">electric_bolt</span>
                                <span>Delivering in <strong>10 minutes</strong></span>
                            </div>
                            <div class="d-flex align-items-center gap-2 text-dark small">
                                <span class="material-symbols-outlined text-success fs-5">verified</span>
                                <span>100% Quality & Freshness Guarantee</span>
                            </div>
                        </div>

                        <div class="d-flex gap-3 align-items-center">
                            <div class="flex-grow-1" id="qvActionArea">
                                <button type="button" class="btn btn-success w-100 py-2.5 fw-bold rounded-pill shadow-sm btn-add-item" id="qvAddBtn" data-id="0" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                                    ADD TO CART
                                </button>
                            </div>
                            <a href="#" id="qvFullDetailsBtn" class="btn btn-outline-dark py-2.5 px-4 fw-bold rounded-pill">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
