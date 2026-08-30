/**
 * KK Store - Search & Auto-suggest
 */

(function($) {
    'use strict';

    const baseUrl = window.KK_CONFIG ? window.KK_CONFIG.baseUrl : '';
    let debounceTimer = null;

    const $input = $('#global-search-input');
    const $clearBtn = $('#global-search-clear');
    const $dropdown = $('#search-autocomplete-dropdown');

    if (!$input.length) return;

    $input.on('input', function() {
        const val = $(this).val().trim();

        if (val.length > 0) {
            $clearBtn.show();
        } else {
            $clearBtn.hide();
            $dropdown.hide().empty();
            return;
        }

        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            if (val.length >= 2) {
                fetchSuggestions(val);
            }
        }, 220);
    });

    $clearBtn.on('click', function() {
        $input.val('').focus();
        $clearBtn.hide();
        $dropdown.hide().empty();
    });

    // Close dropdown on click outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#global-search-container').length) {
            $dropdown.hide();
        }
    });

    function fetchSuggestions(query) {
        $.ajax({
            url: baseUrl + 'api.php?action=search_products',
            type: 'GET',
            data: { q: query },
            dataType: 'json',
            success: function(res) {
                if (res.success && res.products && res.products.length > 0) {
                    renderDropdown(res.products, query);
                } else {
                    $dropdown.html(`
                        <div class="p-3 text-center text-muted small">
                            No groceries found for "<strong>${escapeHtml(query)}</strong>"
                        </div>
                    `).show();
                }
            }
        });
    }

    function renderDropdown(products, query) {
        let html = '';
        products.slice(0, 6).forEach(p => {
            html += `
                <div class="kk-search-dropdown-item d-flex align-items-center justify-content-between">
                    <a href="${baseUrl}product.php?id=${p.id}" class="d-flex align-items-center gap-2 text-decoration-none text-dark flex-grow-1 min-w-0 me-2">
                        <img src="${p.image_url}" alt="${escapeHtml(p.name)}" class="kk-search-item-img flex-shrink-0" />
                        <div class="min-w-0">
                            <div class="fw-bold small text-truncate text-dark">${highlightMatch(p.name, query)}</div>
                            <div class="text-muted" style="font-size: 0.7rem;">${p.unit} &bull; <strong class="text-success">${p.price_formatted}</strong></div>
                        </div>
                    </a>
                    <button type="button" class="btn btn-outline-success btn-sm btn-add-item py-1 px-2 fw-bold" data-id="${p.id}" style="font-size: 0.7rem;">
                        ADD
                    </button>
                </div>
            `;
        });

        html += `
            <a href="${baseUrl}search.php?q=${encodeURIComponent(query)}" class="d-block text-center py-2 text-success fw-bold small text-decoration-none border-top bg-light">
                See all results for "${escapeHtml(query)}" &rarr;
            </a>
        `;

        $dropdown.html(html).show();
    }

    function highlightMatch(text, query) {
        const regex = new RegExp(`(${query})`, 'gi');
        return escapeHtml(text).replace(regex, '<span class="text-success fw-bold">$1</span>');
    }

    function escapeHtml(string) {
        return String(string).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

})(jQuery);
