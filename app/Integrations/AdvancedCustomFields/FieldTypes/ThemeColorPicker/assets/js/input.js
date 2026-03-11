(function($) {
    /**
     * Theme Color Picker - ACF Field Type
     * 
     * Uses document-level event delegation so handlers are ALWAYS ready,
     * regardless of when ACF renders the fields (slideouts, blocks, etc.)
     */

    // Single document-level click handler - attached once, works for everything
    $(document).on('click.acf-theme-color-picker', '.acf-theme-color-picker__color-circle', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();

        var $circle = $(this);
        var $field = $circle.closest('.acf-theme-color-picker');
        
        if (!$field.length) {
            return;
        }

        var $acfField = $field.closest('.acf-field');
        var $input = $field.find('input[type="hidden"]');
        var $colorCircles = $field.find('.acf-theme-color-picker__color-circle');
        var allowNull = $field.attr('data-allow-null') === '1';
        var colorValue = $circle.attr('data-color-value');
        var isCurrentlySelected = $circle.hasClass('acf-theme-color-picker__color-circle--selected');

        // If clicking on already selected color and allow_null is enabled, clear selection
        if (isCurrentlySelected && allowNull) {
            // Clear the input value
            $input.val('');
            
            // Update ACF field value using ACF API
            if (typeof acf !== 'undefined' && $acfField.length) {
                var acfFieldObj = acf.getField($acfField);
                if (acfFieldObj) {
                    acfFieldObj.val('');
                }
            }
            
            // Trigger change events
            $input.trigger('change').trigger('input');
            
            // Update visual state
            $colorCircles.removeClass('acf-theme-color-picker__color-circle--selected');
            $colorCircles.find('.acf-theme-color-picker__checkmark').remove();
            
            // Update data attribute
            $field.attr('data-value', '');
            
            return;
        }

        // Update input value
        $input.val(colorValue);
        
        // Update ACF field value using ACF API
        if (typeof acf !== 'undefined' && $acfField.length) {
            var acfFieldObj = acf.getField($acfField);
            if (acfFieldObj) {
                acfFieldObj.val(colorValue);
            }
        }
        
        // Trigger change events
        $input.trigger('change').trigger('input');

        // Update selected state
        $colorCircles.removeClass('acf-theme-color-picker__color-circle--selected');
        $colorCircles.find('.acf-theme-color-picker__checkmark').remove();
        $circle.addClass('acf-theme-color-picker__color-circle--selected');
        
        // Only add checkmark if not already present
        if (!$circle.find('.acf-theme-color-picker__checkmark').length) {
            $circle.append('<span class="acf-theme-color-picker__checkmark" aria-hidden="true">✓</span>');
        }
        
        // Update data attribute
        $field.attr('data-value', colorValue);
    });

    /**
     * Initialize visual state for a field (selected checkmark)
     * This is only for visual state - click handling is done via document delegation
     */
    function initializeVisualState($acfField) {
        var $field = $acfField.find('.acf-theme-color-picker');
        
        if (!$field.length) {
            return;
        }

        var $input = $field.find('input[type="hidden"]');
        var $colorCircles = $field.find('.acf-theme-color-picker__color-circle');
        var currentValue = $field.attr('data-value') || $input.val();
        
        // Clear all selections first
        $colorCircles.removeClass('acf-theme-color-picker__color-circle--selected');
        $colorCircles.find('.acf-theme-color-picker__checkmark').remove();
        
        // Apply selection if value exists
        if (currentValue) {
            $colorCircles.each(function() {
                var $c = $(this);
                if ($c.attr('data-color-value') === currentValue) {
                    $c.addClass('acf-theme-color-picker__color-circle--selected');
                    if (!$c.find('.acf-theme-color-picker__checkmark').length) {
                        $c.append('<span class="acf-theme-color-picker__checkmark" aria-hidden="true">✓</span>');
                    }
                }
            });
        }
    }

    // ACF hooks - only needed for visual state initialization
    if (typeof acf !== 'undefined' && typeof acf.add_action !== 'undefined') {
        acf.add_action('ready', function($el) {
            acf.get_fields({ type: 'theme-color-picker' }, $el).each(function() {
                initializeVisualState($(this));
            });
        });

        acf.add_action('append', function($el) {
            acf.get_fields({ type: 'theme-color-picker' }, $el).each(function() {
                initializeVisualState($(this));
            });
        });

        acf.add_action('show_field', function($el) {
            if ($el.hasClass('acf-field-theme-color-picker')) {
                initializeVisualState($el);
            }
        });

        acf.add_action('ready_field/type=theme-color-picker', function($el) {
            initializeVisualState($el);
        });
    }
})(jQuery);
