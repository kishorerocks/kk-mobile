/**
 * KK Store - Cart Operations
 */

(function($) {
    'use strict';

    const baseUrl = window.KK_CONFIG ? window.KK_CONFIG.baseUrl : '';

    // Render Stepper HTML
    function getStepperHtml(productId, qty) {
        return `
            <div class="stepper-control" data-id="${productId}">
                <button type="button" class="stepper-btn btn-decrease" data-id="${productId}" title="Decrease quantity">
                    <span class="material-symbols-outlined" style="font-size: 15px;">remove</span>
                </button>
                <span class="stepper-count">${qty}</span>
                <button type="button" class="stepper-btn btn-increase" data-id="${productId}" title="Increase quantity">
                    <span class="material-symbols-outlined" style="font-size: 15px;">add</span>
                </button>
            </div>
        `;
    }

    // Render ADD Button HTML
    function getAddButtonHtml(productId) {
        return `<button type="button" class="btn-add-item" data-id="${productId}">ADD</button>`;
    }

    // Update global cart badges and floating bar
    function syncCartUI(cartData) {
        if (!cartData) return;

        const count = cartData.count || 0;
        const total = cartData.grand_total_formatted || '₹0';

        // Update header & mobile badges
        $('.cart-badge-count').text(count);
        if (count > 0) {
            $('.cart-badge-count').removeClass('d-none');
        } else {
            $('.cart-badge-count').addClass('d-none');
        }

        // Update Floating Cart Bar
        const $floatingBar = $('#floating-cart-bar');
        if ($floatingBar.length) {
            $('#floating-cart-items-count').text(`${count} item${count !== 1 ? 's' : ''} in cart`);
            $('#floating-cart-total-price').text(total);

            // Check if on cart or checkout page
            const pathname = window.location.pathname;
            const isCartOrCheckout = pathname.includes('cart.php') || pathname.includes('checkout.php') || pathname.includes('track-order.php');

            if (count > 0 && !isCartOrCheckout) {
                $floatingBar.removeClass('d-none');
            } else {
                $floatingBar.addClass('d-none');
            }
        }

        // If on cart.php, update totals
        if ($('#cart-page-container').length) {
            if (count === 0) {
                location.reload();
            } else {
                $('#cart-total-count-display').text(`${count} items`);
                $('#bill-item-total').text(cartData.item_total_formatted || `₹${cartData.item_total}`);
                $('#bill-delivery-fee').text(cartData.delivery_fee === 0 ? 'FREE' : `₹${cartData.delivery_fee}`);
                $('#grand-total-display').text(total);
            }
        }
    }

    // Add item click
    $(document).on('click', '.btn-add-item', function(e) {
        e.preventDefault();
        const $btn = $(this);
        const productId = $btn.data('id');
        if (!productId) return;

        // Optimistic UI replace with stepper
        const $parent = $btn.parent();
        $parent.html(getStepperHtml(productId, 1));

        $.ajax({
            url: baseUrl + 'api.php?action=add_to_cart',
            type: 'POST',
            data: { product_id: productId, quantity: 1 },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    syncCartUI(res.cart);
                    if (window.KK && window.KK.toast) {
                        window.KK.toast('Item added to cart');
                    }
                } else {
                    $parent.html(getAddButtonHtml(productId));
                    if (window.KK && window.KK.toast) {
                        window.KK.toast(res.message || 'Error adding item', 'error');
                    }
                }
            },
            error: function() {
                $parent.html(getAddButtonHtml(productId));
            }
        });
    });

    // Increase qty
    $(document).on('click', '.btn-increase', function(e) {
        e.preventDefault();
        const $btn = $(this);
        const productId = $btn.data('id');
        const $stepper = $(`.stepper-control[data-id="${productId}"]`);
        const $count = $stepper.find('.stepper-count');
        let currentVal = parseInt($count.first().text(), 10) || 1;
        currentVal += 1;
        $count.text(currentVal);

        $.ajax({
            url: baseUrl + 'api.php?action=update_cart',
            type: 'POST',
            data: { product_id: productId, quantity: currentVal },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    syncCartUI(res.cart);
                }
            }
        });
    });

    // Decrease qty
    $(document).on('click', '.btn-decrease', function(e) {
        e.preventDefault();
        const $btn = $(this);
        const productId = $btn.data('id');
        const $stepper = $(`.stepper-control[data-id="${productId}"]`);
        const $count = $stepper.find('.stepper-count');
        let currentVal = parseInt($count.first().text(), 10) || 1;
        currentVal -= 1;

        if (currentVal <= 0) {
            // Revert all cards with this product to ADD button
            $stepper.each(function() {
                const $parent = $(this).parent();
                if ($parent.hasClass('cart-item-row')) {
                    // On cart page, remove row
                    $(this).closest('.cart-item-row').slideUp(200, function() {
                        $(this).remove();
                    });
                } else {
                    $parent.html(getAddButtonHtml(productId));
                }
            });

            $.ajax({
                url: baseUrl + 'api.php?action=remove_from_cart',
                type: 'POST',
                data: { product_id: productId },
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        syncCartUI(res.cart);
                        if (window.KK && window.KK.toast) {
                            window.KK.toast('Item removed from cart');
                        }
                    }
                }
            });
        } else {
            $count.text(currentVal);
            $.ajax({
                url: baseUrl + 'api.php?action=update_cart',
                type: 'POST',
                data: { product_id: productId, quantity: currentVal },
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        syncCartUI(res.cart);
                    }
                }
            });
        }
    });

    // Direct remove button on cart page
    $(document).on('click', '.btn-remove-item', function(e) {
        e.preventDefault();
        const productId = $(this).data('id');
        const $row = $(this).closest('.cart-item-row');
        $row.slideUp(200, function() {
            $(this).remove();
        });

        $.ajax({
            url: baseUrl + 'api.php?action=remove_from_cart',
            type: 'POST',
            data: { product_id: productId },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    syncCartUI(res.cart);
                    if (window.KK && window.KK.toast) {
                        window.KK.toast('Item removed from cart');
                    }
                }
            }
        });
    });

})(jQuery);
