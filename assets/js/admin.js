/**
 * Category Grid Builder Admin JavaScript
 *
 * Handles the admin interface functionality including tabs,
 * color pickers, and meta key suggestions.
 */
(function($) {
    'use strict';

    /**
     * Initialize the admin interface
     */
    $(function() {
        initTabs();
        initColorPickers();
        initMetaKeySuggestions();
        initFieldCheckboxes();
        initFormValidation();
    });

    /**
     * Initialize tab functionality
     */
    function initTabs() {
        const $tabs = $('.zl-tab');
        const $panels = $('.zl-panel');

        if (!$tabs.length) return;

        /**
         * Activate a specific tab
         * @param {string} slug Tab identifier
         */
        function activateTab(slug) {
            $tabs.removeClass('active')
                 .filter('[data-tab="' + slug + '"]')
                 .addClass('active');

            $panels.removeClass('active')
                   .filter('[data-tab="' + slug + '"]')
                   .addClass('active');

            localStorage.setItem('zlTabsActive', slug);
        }

        // Set initial active tab
        const savedTab = localStorage.getItem('zlTabsActive');
        const initialTab = savedTab || $tabs.first().data('tab');
        activateTab(initialTab);

        // Handle tab clicks
        $tabs.on('click', function(e) {
            e.preventDefault();
            activateTab($(this).data('tab'));
        });
    }

    /**
     * Initialize WordPress color pickers
     */
    function initColorPickers() {
        if ($.fn.wpColorPicker) {
            $('.zl-color').wpColorPicker({
                change: function(event, ui) {
                    // Trigger change event for any listeners
                    $(this).trigger('colorchange', ui.color.toString());
                }
            });
        }
    }

    /**
     * Initialize field checkbox functionality
     */
    function initFieldCheckboxes() {
        // Handle field selection checkboxes
        $('.zl-checks input[type="checkbox"]').on('change', function() {
            const $checkbox = $(this);
            const isChecked = $checkbox.is(':checked');

            // Visual feedback
            $checkbox.closest('label').toggleClass('selected', isChecked);

            // Handle custom meta field checkboxes
            if ($checkbox.attr('name') === 'zl_catgrid_meta[custom_meta][]') {
                updateHiddenMetaInput('#zl-custom-keys-hidden', 'zl_catgrid_meta[custom_meta][]');
            }

            // Handle social meta field checkboxes
            if ($checkbox.attr('name') === 'zl_catgrid_meta[social_meta][]') {
                updateHiddenMetaInput('#zl-social-keys-hidden', 'zl_catgrid_meta[social_meta][]');
            }
        });

        // Initialize visual state for already checked items
        $('.zl-checks input[type="checkbox"]:checked').each(function() {
            $(this).closest('label').addClass('selected');
        });
    }

    /**
     * Update meta key input field
     */
    function updateMetaKeyInput($input, key, add) {
        const currentValue = $input.val();
        const currentKeys = currentValue ?
            currentValue.split(',').map(s => s.trim()).filter(Boolean) : [];

        if (add && !currentKeys.includes(key)) {
            currentKeys.push(key);
        } else if (!add) {
            const index = currentKeys.indexOf(key);
            if (index > -1) {
                currentKeys.splice(index, 1);
            }
        }

        $input.val(currentKeys.join(', '));
    }

    /**
     * Update hidden meta input based on checkbox selections
     */
    function updateHiddenMetaInput(hiddenInputSelector, checkboxName) {
        const selectedValues = [];
        $(`input[name="${checkboxName}"]:checked`).each(function() {
            selectedValues.push($(this).val());
        });
        $(hiddenInputSelector).val(selectedValues.join(','));
    }

    /**
     * Initialize meta key suggestion functionality
     */
    function initMetaKeySuggestions() {
        $('.zl-checks').on('click', '.zl-suggest', function(e) {
            e.preventDefault();

            const key = $(this).data('key');
            const $customKeysInput = $('input[name="zl_catgrid_meta[custom_keys]"]');
            const $socialKeysInput = $('input[name="zl_catgrid_meta[social_keys]"]');

            // Determine if this looks like a social key
            const isSocialKey = /(?:social|facebook|instagram|twitter|linkedin|youtube)/i.test(key);
            const $targetInput = isSocialKey ? $socialKeysInput : $customKeysInput;

            // Get current values
            const currentValue = $targetInput.val();
            const currentKeys = currentValue ?
                currentValue.split(',').map(s => s.trim()).filter(Boolean) : [];

            // Add key if not already present
            if (!currentKeys.includes(key)) {
                currentKeys.push(key);
                $targetInput.val(currentKeys.join(', '));

                // Visual feedback
                $(this).prop('checked', false)
                       .closest('label')
                       .addClass('zl-added')
                       .delay(1000)
                       .queue(function() {
                           $(this).removeClass('zl-added').dequeue();
                       });
            }
        });
    }

    /**
     * Initialize basic form validation
     */
    function initFormValidation() {
        $('form').on('submit', function() {
            let isValid = true;

            // Check required fields
            $('.zl-required').each(function() {
                if (!$(this).val().trim()) {
                    $(this).addClass('error');
                    isValid = false;
                } else {
                    $(this).removeClass('error');
                }
            });

            // Validate numeric fields
            $('input[type="number"]').each(function() {
                const val = parseInt($(this).val());
                const min = parseInt($(this).attr('min')) || 0;
                const max = parseInt($(this).attr('max')) || Infinity;

                if (isNaN(val) || val < min || val > max) {
                    $(this).addClass('error');
                    isValid = false;
                } else {
                    $(this).removeClass('error');
                }
            });

            if (!isValid) {
                alert(cgbAdmin.strings.error || 'Please check the form for errors.');
                return false;
            }
        });
    }

})(jQuery);
