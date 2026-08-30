<?php
$currentLoc = $_SESSION['delivery_location'] ?? DEFAULT_LOCATION;
$popularLocations = [
    ['name' => 'Marathahalli', 'desc' => 'Outer Ring Road, Bridge & Multiplex', 'time' => '8-10 mins'],
    ['name' => 'Whitefield', 'desc' => 'ITPL, Hope Farm & ECC Road', 'time' => '10-12 mins'],
    ['name' => 'Indiranagar', 'desc' => '100ft Road, CMH Road & Defence Colony', 'time' => '10-12 mins'],
    ['name' => 'HSR Layout', 'desc' => 'Sector 1 to 7 & 27th Main', 'time' => '8-10 mins'],
    ['name' => 'Koramangala', 'desc' => '5th Block, Sony World & 80ft Road', 'time' => '8-10 mins'],
    ['name' => 'Bellandur', 'desc' => 'Ecospace, Green Glen Layout', 'time' => '10-12 mins'],
    ['name' => 'Electronic City', 'desc' => 'Phase 1 & Phase 2, Wipro Gate', 'time' => '12-15 mins']
];
?>
<!-- Location Selector Bootstrap Modal -->
<div class="modal fade" id="locationModal" tabindex="-1" aria-labelledby="locationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom-0 pb-0">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="locationModalLabel">Choose Delivery Location</h5>
                    <p class="text-muted small mb-0">Select your area in Bengaluru for instant 10-minute grocery delivery</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3">
                <!-- Search input -->
                <div class="input-group mb-3">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <span class="material-symbols-outlined fs-5">search</span>
                    </span>
                    <input type="text" id="location-filter-input" class="form-control bg-light border-start-0 shadow-none ps-0" placeholder="Search area, landmark or apartment...">
                </div>

                <!-- Locations List -->
                <label class="form-label fw-bold small text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 0.05em;">Popular Areas</label>
                <div class="list-group list-group-flush border rounded-3 overflow-hidden mb-3" id="locations-list-group">
                    <?php foreach ($popularLocations as $loc): 
                        $isSelected = (strcasecmp($currentLoc, $loc['name']) === 0);
                    ?>
                    <button type="button" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-2.5 location-select-btn <?= $isSelected ? 'bg-success-subtle text-success' : '' ?>" data-location="<?= htmlspecialchars($loc['name']) ?>">
                        <div class="d-flex align-items-center gap-3">
                            <span class="material-symbols-outlined <?= $isSelected ? 'text-success filled' : 'text-secondary' ?>">location_on</span>
                            <div class="text-start">
                                <div class="fw-bold fs-6 text-dark"><?= htmlspecialchars($loc['name']) ?></div>
                                <div class="text-muted" style="font-size: 0.725rem;"><?= htmlspecialchars($loc['desc']) ?></div>
                            </div>
                        </div>
                        <span class="badge bg-light text-dark border px-2 py-1 fw-bold" style="font-size: 0.65rem;"><?= $loc['time'] ?></span>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
