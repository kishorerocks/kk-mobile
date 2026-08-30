/**
 * KK Store - Main Application Script
 */

(function($) {
    'use strict';

    window.KK = window.KK || {};

    // Toast notification manager
    window.KK.toast = function(message, type = 'success') {
        let container = $('#toast-container');
        if (container.length === 0) {
            container = $('<div id="toast-container"></div>').appendTo('body');
        }

        const iconName = type === 'success' ? 'check_circle' : (type === 'error' ? 'error' : 'info');
        const toast = $(`
            <div class="toast-message ${type}">
                <span class="material-symbols-outlined" style="font-size: 18px;">${iconName}</span>
                <span>${message}</span>
            </div>
        `);

        container.append(toast);
        setTimeout(() => {
            toast.fadeOut(300, function() {
                $(this).remove();
            });
        }, 2800);
    };

    // Location selection from modal
    $(document).on('click', '.location-select-btn', function(e) {
        e.preventDefault();
        const newLoc = $(this).data('location');
        if (!newLoc) return;

        // Update active UI in modal
        $('.location-select-btn').removeClass('bg-success-subtle text-success');
        $('.location-select-btn .material-symbols-outlined').removeClass('text-success filled').addClass('text-secondary');
        $(this).addClass('bg-success-subtle text-success');
        $(this).find('.material-symbols-outlined').removeClass('text-secondary').addClass('text-success filled');

        // Update navbar & page text
        $('#current-location-text').text(newLoc);
        $('.location-name-display').text(newLoc);

        // Hide modal
        const modalEl = document.getElementById('locationModal');
        if (modalEl && window.bootstrap) {
            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) {
                modalInstance.hide();
            }
        }

        window.KK.toast(`Delivering location set to ${newLoc}`);

        // Save in PHP session via AJAX
        const baseUrl = window.KK_CONFIG ? window.KK_CONFIG.baseUrl : '';
        $.post(baseUrl + 'api.php?action=set_location', {
            location: newLoc
        });
    });

    // Location search filter inside modal
    $(document).on('input', '#location-filter-input', function() {
        const query = $(this).val().toLowerCase().trim();
        $('#locations-list-group .location-select-btn').each(function() {
            const locName = $(this).data('location').toLowerCase();
            const text = $(this).text().toLowerCase();
            if (locName.includes(query) || text.includes(query)) {
                $(this).removeClass('d-none');
            } else {
                $(this).addClass('d-none');
            }
        });
    });

    // Custom Tip Modal handling
    $(document).on('click', '.tip-btn', function() {
        const amount = $(this).data('amount');
        if (amount === 'custom') {
            const modalEl = document.getElementById('customTipModal');
            if (modalEl && window.bootstrap) {
                const tipModal = new bootstrap.Modal(modalEl);
                tipModal.show();
            }
            return;
        }

        $('.tip-btn').removeClass('active-tip');
        $(this).addClass('active-tip');
        applyTip(parseFloat(amount));
    });

    // Quick tip presets inside modal
    $(document).on('click', '.quick-tip-preset', function() {
        const val = $(this).data('val');
        $('#custom-tip-input').val(val);
        $('.quick-tip-preset').removeClass('btn-success text-white').addClass('btn-outline-secondary');
        $(this).removeClass('btn-outline-secondary').addClass('btn-success text-white');
    });

    // Apply custom tip from modal
    $(document).on('click', '#btn-apply-custom-tip', function() {
        const val = parseFloat($('#custom-tip-input').val());
        if (isNaN(val) || val < 0) {
            window.KK.toast('Please enter a valid tip amount', 'error');
            return;
        }

        // Close modal
        const modalEl = document.getElementById('customTipModal');
        if (modalEl && window.bootstrap) {
            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) {
                modalInstance.hide();
            }
        }

        $('.tip-btn').removeClass('active-tip');
        $('.tip-btn[data-amount="custom"]').addClass('active-tip').text(`₹${val} (Custom)`);
        applyTip(val);
    });

    function applyTip(amount) {
        $('#delivery-tip-display').text('₹' + amount.toFixed(0));
        $('#hidden-tip-input').val(amount);
        
        const baseUrl = window.KK_CONFIG ? window.KK_CONFIG.baseUrl : '';
        $.post(baseUrl + 'api.php?action=set_tip', { tip: amount }, function(res) {
            if (res.success && res.cart) {
                if ($('#grand-total-display').length) {
                    $('#grand-total-display').text(res.cart.grand_total_formatted);
                    $('.checkout-pay-btn-total').text(res.cart.grand_total_formatted);
                }
                if ($('#floating-cart-total-price').length) {
                    $('#floating-cart-total-price').text(res.cart.grand_total_formatted);
                }
                window.KK.toast(`Tip of ₹${amount} applied`);
            }
        }, 'json');
    }

    // Address Modal Form Submission
    $(document).on('submit', '#address-form', function(e) {
        e.preventDefault();
        const type = $('input[name="address_type"]:checked').val() || 'Home';
        const line = $('#addr-line').val().trim();
        const area = $('#addr-area').val().trim();
        const pincode = $('#addr-pincode').val().trim();
        const notes = $('#addr-notes').val().trim();

        const fullAddr = `${line}, ${area}, Bengaluru ${pincode}`;
        $('#current-address-text').text(fullAddr);
        $('#hidden-address-input').val(fullAddr);

        const modalEl = document.getElementById('addressModal');
        if (modalEl && window.bootstrap) {
            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) {
                modalInstance.hide();
            }
        }

        window.KK.toast('Delivery address updated!');
    });

    // Payment option radio card select
    $(document).on('click', '.payment-card', function() {
        $('.payment-card').removeClass('selected');
        $(this).addClass('selected');
        $(this).find('input[type="radio"]').prop('checked', true);
    });

})(jQuery);
