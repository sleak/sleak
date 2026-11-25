(function($) {
    /**
     * SVG Icon Picker - ACF Field Type
     * 
     * Uses document-level event delegation so handlers are ALWAYS ready,
     * regardless of when ACF renders the fields (slideouts, blocks, etc.)
     */

    var active_item = null;

    // Document-level handler for icon selection from popup (already global)
    $(document).on('click.acf-icon-picker-select', 'li[data-svg]', function() {
        if (!active_item || !active_item.length) {
            return;
        }
        
        var val = $(this).attr('data-svg');
        var $clickedItem = $(this);
        var markup = $clickedItem.find('.acf-icon-picker__popup-svg').html();
        
        // If SVG markup is not loaded yet, fetch it first
        if (!markup || !markup.trim().length || (markup.indexOf('acf-icon-picker__loading') !== -1)) {
            // Load SVG for this icon
            $.ajax({
                url: iv.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'get_icon_svg',
                    nonce: iv.nonce,
                    identifier: val
                },
                success: function(response) {
                    if (response.success && response.data && response.data.svg) {
                        markup = response.data.svg;
                        active_item.find('input').val(val);
                        active_item.find('.acf-icon-picker__svg').html(markup);
                        
                        $('.acf-icon-picker__popup-holder').trigger('close');
                        $('.acf-icon-picker__popup-holder').remove();
                        $('.acf-icon-picker__img input').trigger('change');

                        active_item
                            .parents('.acf-icon-picker')
                            .find('.acf-icon-picker__remove')
                            .addClass('acf-icon-picker__remove--active');
                    } else {
                        active_item.find('.acf-icon-picker__svg').html('<span class="acf-icon-picker__svg--span">+</span>');
                    }
                },
                error: function() {
                    active_item.find('.acf-icon-picker__svg').html('<span class="acf-icon-picker__svg--span">+</span>');
                }
            });
            return;
        }
        
        // SVG markup is already available
        active_item.find('input').val(val);
        active_item.find('.acf-icon-picker__svg').html(markup);
        
        $('.acf-icon-picker__popup-holder').trigger('close');
        $('.acf-icon-picker__popup-holder').remove();
        $('.acf-icon-picker__img input').trigger('change');

        active_item
            .parents('.acf-icon-picker')
            .find('.acf-icon-picker__remove')
            .addClass('acf-icon-picker__remove--active');
    });

    // Document-level handler for opening the icon picker popup
    $(document).on('click.acf-icon-picker-open', '.acf-icon-picker__img', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        
        var $img = $(this);
        var is_open = true;
        active_item = $img;

        var groups = Array.isArray(iv.groups) ? iv.groups.filter(function(group) {
            return group && Array.isArray(group.icons);
        }) : [];

        var fallbackIcons = Array.isArray(iv.svgs) ? iv.svgs : [];

        if (!groups.length && fallbackIcons.length) {
            groups = [
                {
                    id: 'all',
                    label: iv.all_icons_label || 'All Icons',
                    icons: fallbackIcons
                }
            ];
        }

        var iconGroups = {};
        groups.forEach(function(group) {
            iconGroups[group.id] = group.icons || [];
        });

        var defaultGroupId = iv.default_group && iconGroups[iv.default_group]
            ? iv.default_group
            : (groups[0] ? groups[0].id : null);

        var activeGroupId = defaultGroupId;
        var svgs = iconGroups[activeGroupId] || [];
        var iconsFilter;

        var tabsMarkup = '';
        if (groups.length > 1) {
            tabsMarkup = '<div class="acf-icon-picker__tabs" role="tablist">';
            groups.forEach(function(group) {
                var isActive = group.id === activeGroupId;
                tabsMarkup += '<button type="button" role="tab" class="acf-icon-picker__tab' + (isActive ? ' acf-icon-picker__tab--active' : '') + '" data-group="' + group.id + '" aria-selected="' + (isActive ? 'true' : 'false') + '">' + (group.label || group.id) + '</button>';
            });
            tabsMarkup += '</div>';
        }

        var list = `<ul id="icons-list"></ul>`;

        $('body').append(
            `<div class="acf-icon-picker__popup-holder">
            <div class="acf-icon-picker__popup" role="dialog" aria-modal="true">
                <div class="acf-icon-picker__header">
                    <h4 class="acf-icon-picker__popup__title">${window.wp && wp.i18n ? wp.i18n.__('Choose icon', 'sleak') : 'Choose icon'}</h4>
                    <button type="button" class="acf-icon-picker__popup__close" aria-label="${window.wp && wp.i18n ? wp.i18n.__('Close', 'sleak') : 'Close'}">✕</button>
                </div>
                ${tabsMarkup ? `<div class="acf-icon-picker__tabs-wrapper">${tabsMarkup}</div>` : ''}
                <div class="acf-icon-picker__filter-wrapper">
                    <svg class="acf-icon-picker__filter-icon" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M10.5 3a7.5 7.5 0 105.196 13.043l3.63 3.631a1.125 1.125 0 001.59-1.59l-3.63-3.63A7.5 7.5 0 0010.5 3zm0 2.25a5.25 5.25 0 110 10.5 5.25 5.25 0 010-10.5z" />
                    </svg>
                    <input class="acf-icon-picker__filter" type="text" id="filterIcons" placeholder="Börja skriva för att filtrera ikoner" />
                </div>
                <div class="acf-icon-picker__list-wrapper">
                    ${list}
                </div>
            </div>
        </div>`
        );

        var $popupHolder = $('.acf-icon-picker__popup-holder').last();
        var $popup = $popupHolder.find('.acf-icon-picker__popup');
        var $scrollContainer = $popup.find('.acf-icon-picker__list-wrapper');
        var $list = $scrollContainer.find('#icons-list');

        $popupHolder.on('close', function() {
            is_open = false;
        });

        var baseIcons = iconGroups[activeGroupId] || [];

        // Pagination settings
        var iconsPerPage = 50;
        var currentPage = 0;
        var isLoadingMore = false;
        var allIconsLoaded = false;

        // Cache for loaded SVG markup
        var svgCache = {};

        // Load SVG markup for icons via AJAX
        function loadIconsSvg(identifiers, callback) {
            if (!identifiers || identifiers.length === 0) {
                if (callback) callback({});
                return;
            }

            // Filter out already cached icons
            var uncachedIdentifiers = identifiers.filter(function(id) {
                return !svgCache.hasOwnProperty(id);
            });

            if (uncachedIdentifiers.length === 0) {
                // All icons are cached, return immediately
                var cached = {};
                identifiers.forEach(function(id) {
                    cached[id] = svgCache[id];
                });
                if (callback) callback(cached);
                return;
            }

            // Batch load SVGs (max 100 at a time)
            var batches = [];
            for (var i = 0; i < uncachedIdentifiers.length; i += 100) {
                batches.push(uncachedIdentifiers.slice(i, i + 100));
            }

            var loadedCount = 0;
            var allSvgs = {};

            batches.forEach(function(batch) {
                $.ajax({
                    url: iv.ajaxUrl,
                    type: 'POST',
                    data: {
                        action: 'get_icons_svg',
                        nonce: iv.nonce,
                        identifiers: batch
                    },
                    success: function(response) {
                        if (response.success && response.data && response.data.svgs) {
                            // Cache the loaded SVGs
                            Object.keys(response.data.svgs).forEach(function(id) {
                                svgCache[id] = response.data.svgs[id];
                                allSvgs[id] = response.data.svgs[id];
                            });
                        }

                        loadedCount++;
                        if (loadedCount === batches.length) {
                            // Add cached SVGs for identifiers that were already cached
                            identifiers.forEach(function(id) {
                                if (svgCache.hasOwnProperty(id) && !allSvgs.hasOwnProperty(id)) {
                                    allSvgs[id] = svgCache[id];
                                }
                            });

                            if (callback) callback(allSvgs);
                        }
                    },
                    error: function() {
                        loadedCount++;
                        if (loadedCount === batches.length) {
                            // Add cached SVGs even if some requests failed
                            identifiers.forEach(function(id) {
                                if (svgCache.hasOwnProperty(id) && !allSvgs.hasOwnProperty(id)) {
                                    allSvgs[id] = svgCache[id];
                                }
                            });

                            if (callback) callback(allSvgs);
                        }
                    }
                });
            });
        }

        function renderIcons(append) {
            if (!append) {
                $list.empty();
                currentPage = 0;
                allIconsLoaded = false;
            }

            if (!svgs.length) {
                if (!append) {
                    $list.append('<li class="acf-icon-picker__empty">' + iv.no_icons_msg + '</li>');
                }
                return;
            }

            // Calculate which icons to render
            var startIndex = currentPage * iconsPerPage;
            var endIndex = Math.min(startIndex + iconsPerPage, svgs.length);
            var iconsToRender = svgs.slice(startIndex, endIndex);

            if (iconsToRender.length === 0) {
                allIconsLoaded = true;
                return;
            }

            // Render icons without SVG markup
            iconsToRender.forEach(function(svg) {
                var $el = $(`<li>
                    <div class="acf-icon-picker__popup-svg"></div>
                    <span class="icons-list__name"></span>
                </li>`);

                $el.attr({
                    'data-svg': svg.name
                });

                var displayName = svg['label'] || svg['name'].replace(/[._-]/g, ' ');
                $el.find('.icons-list__name').text(displayName);
                var $container = $el.find('.acf-icon-picker__popup-svg');
                
                // Show placeholder or existing SVG if available
                if (svg['svg']) {
                    $container.html(svg['svg']);
                    svgCache[svg.name] = svg['svg'];
                } else if (svg['icon']) {
                    $container.html(`<img src="${svg['icon']}" alt=""/>`);
                } else {
                    // Show loading placeholder
                    $container.html('<div class="acf-icon-picker__loading" style="margin: 0 auto;"></div>');
                }

                $list.append($el);
            });

            // Load SVG markup lazily for rendered icons
            var iconIdentifiers = iconsToRender.map(function(svg) {
                return svg.name;
            });

            loadIconsSvg(iconIdentifiers, function(svgMarkup) {
                // Update icons with loaded SVG markup
                iconsToRender.forEach(function(svg) {
                    if (svgMarkup[svg.name]) {
                        var $el = $list.find('li[data-svg="' + svg.name + '"]');
                        var $container = $el.find('.acf-icon-picker__popup-svg');
                        $container.html(svgMarkup[svg.name]);
                    }
                });
            });

            // Update current page
            currentPage++;
            allIconsLoaded = endIndex >= svgs.length;

            // Remove existing load more button if present
            $list.find('.acf-icon-picker__load-more').remove();

            // Add "Load More" button if there are more icons to load
            if (!allIconsLoaded) {
                var $loadMore = $('<li class="acf-icon-picker__load-more"><button type="button" class="acf-icon-picker__load-more-btn">Ladda fler ikoner</button></li>');
                $list.append($loadMore);
            }
        }

        function loadMoreIcons() {
            if (isLoadingMore || allIconsLoaded) {
                return;
            }

            isLoadingMore = true;
            var $loadMoreBtn = $list.find('.acf-icon-picker__load-more-btn');
            if ($loadMoreBtn.length) {
                $loadMoreBtn.prop('disabled', true).text('Laddar...');
            }

            // Render next batch
            renderIcons(true);

            isLoadingMore = false;
        }

        renderIcons();

        iconsFilter = $popup.find('#filterIcons').get(0);

        function escapeRegExp(string) {
            return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        function setActiveGroup(groupId) {
            if (!iconGroups[groupId]) {
                groupId = groups[0] ? groups[0].id : null;
            }

            activeGroupId = groupId;
            baseIcons = iconGroups[activeGroupId] || [];
            currentPage = 0;
            allIconsLoaded = false;
            applyFilter();
        }

        function filterIcons(wordToMatch, source) {
            if (!wordToMatch.length) {
                return source;
            }

            var regex = new RegExp(escapeRegExp(wordToMatch), 'gi');

            return source.filter(function(icon) {
                var label = icon.label || icon.name.replace(/[-_]/g, ' ');
                return label.match(regex);
            });
        }

        function applyFilter() {
            var value = iconsFilter ? iconsFilter.value.trim() : '';
            svgs = filterIcons(value, baseIcons);
            currentPage = 0;
            allIconsLoaded = false;
            renderIcons();
        }

        if (iconsFilter) {
            iconsFilter.focus();
            iconsFilter.addEventListener('keyup', function() {
                applyFilter();
            });
        }

        if (groups.length > 1) {
            $popup.find('.acf-icon-picker__tab').on('click', function() {
                var $button = $(this);
                var groupId = $button.data('group');

                if (groupId === activeGroupId) {
                    return;
                }

                $popup.find('.acf-icon-picker__tab')
                    .removeClass('acf-icon-picker__tab--active')
                    .attr('aria-selected', 'false');

                $button
                    .addClass('acf-icon-picker__tab--active')
                    .attr('aria-selected', 'true');

                setActiveGroup(groupId);
            });
        }

        setActiveGroup(activeGroupId);

        // Infinite scroll: load more when scrolling near bottom
        var scrollTimeout;
        $scrollContainer.on('scroll', function() {
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(function() {
                var scrollTop = $scrollContainer.scrollTop();
                var scrollHeight = $scrollContainer[0].scrollHeight;
                var clientHeight = $scrollContainer[0].clientHeight;
                
                // Load more when within 200px of bottom
                if (scrollHeight - scrollTop - clientHeight < 200 && !allIconsLoaded && !isLoadingMore) {
                    loadMoreIcons();
                }
            }, 100);
        });

        // Click handler for "Load More" button
        $list.on('click', '.acf-icon-picker__load-more-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            loadMoreIcons();
        });

        // Closing handlers
        $popup.find('.acf-icon-picker__popup__close').on('click', function(e) {
            e.stopPropagation();
            is_open = false;
            $popupHolder.remove();
        });

        // Close on backdrop click
        $popupHolder.on('click', function(e) {
            if (e.target === this) {
                is_open = false;
                $popupHolder.remove();
            }
        });

        // Close on Escape key
        $(document).on('keydown.acf-icon-picker', function(e) {
            if (e.key === 'Escape' && is_open) {
                is_open = false;
                $popupHolder.remove();
                $(document).off('keydown.acf-icon-picker');
            }
        });
    });

    // Document-level handler for remove button
    $(document).on('click.acf-icon-picker-remove', '.acf-icon-picker__remove', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        var $remove = $(this);
        var $parent = $remove.parents('.acf-icon-picker');
        
        $parent.find('input').val('');
        $parent.find('.acf-icon-picker__svg').html('<span class="acf-icon-picker__svg--span">+</span>');
        $('.acf-icon-picker__img input').trigger('change');
        $parent.find('.acf-icon-picker__remove').removeClass('acf-icon-picker__remove--active');
    });

    /**
     * Initialize visual state for a field (show/hide remove button based on value)
     * This is only for visual state - click handling is done via document delegation
     */
    function initializeVisualState($acfField) {
        var $field = $acfField.find('.acf-icon-picker');
        
        if (!$field.length) {
            return;
        }

        var $input = $acfField.find('input');
        var $remove = $acfField.find('.acf-icon-picker__remove');
        
        // Show remove button if there's a value
        if ($input.length && $input.val() && $input.val().length !== 0) {
            $remove.addClass('acf-icon-picker__remove--active');
        } else {
            $remove.removeClass('acf-icon-picker__remove--active');
        }
    }

    /**
     * Initialize all icon picker fields in a container
     */
    function initializeAllFields($container) {
        $container = $container || $(document);
        $container.find('.acf-field-icon-picker').each(function() {
            initializeVisualState($(this));
        });
    }

    // Initialize immediately when script loads
    $(function() {
        initializeAllFields($(document));
    });

    // Also run after a short delay to catch late-rendered fields
    $(function() {
        setTimeout(function() {
            initializeAllFields($(document));
        }, 100);
        setTimeout(function() {
            initializeAllFields($(document));
        }, 500);
    });

    // ACF hooks - only needed for visual state initialization
    if (typeof acf !== 'undefined' && typeof acf.add_action !== 'undefined') {
        acf.add_action('ready', function($el) {
            acf.get_fields({ type: 'icon_picker' }, $el).each(function() {
                initializeVisualState($(this));
            });
        });

        acf.add_action('append', function($el) {
            acf.get_fields({ type: 'icon_picker' }, $el).each(function() {
                initializeVisualState($(this));
            });
        });

        acf.add_action('show_field', function($el) {
            if ($el.hasClass('acf-field-icon-picker')) {
                initializeVisualState($el);
            }
        });

        acf.add_action('ready_field/type=icon-picker', function($el) {
            initializeVisualState($el);
        });

        // Handle block slideouts opening
        acf.add_action('show', function($el) {
            initializeAllFields($el);
        });

        // Handle load action which fires when block panel is loaded
        acf.add_action('load', function($el) {
            initializeAllFields($el);
        });

        // Handle render_block_preview which fires when block preview is rendered
        acf.add_action('render_block_preview', function($el) {
            setTimeout(function() {
                initializeAllFields($el);
            }, 50);
        });
    }

    // Also listen for clicks on block edit buttons which trigger slideouts
    $(document).on('click', '.acf-block-component, .acf-block-panel, [data-name="edit"], .components-button', function() {
        // Multiple delays to catch different render timings
        setTimeout(function() {
            initializeAllFields($(document));
        }, 50);
        setTimeout(function() {
            initializeAllFields($(document));
        }, 150);
        setTimeout(function() {
            initializeAllFields($(document));
        }, 300);
    });

    // Use MutationObserver to catch when slideouts become visible
    if (typeof MutationObserver !== 'undefined') {
        var initTimeout = null;
        
        var observer = new MutationObserver(function(mutations) {
            var shouldInit = false;
            
            mutations.forEach(function(mutation) {
                // Check for added nodes that might contain our fields
                if (mutation.addedNodes.length) {
                    $(mutation.addedNodes).each(function() {
                        var $node = $(this);
                        if ($node.is && ($node.is('.acf-field-icon-picker') || 
                            ($node.find && $node.find('.acf-field-icon-picker').length))) {
                            shouldInit = true;
                        }
                    });
                }
                // Check for class changes on ACF-related elements
                if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                    var $target = $(mutation.target);
                    if ($target.closest('.acf-block-component, .acf-fields, .acf-block-panel').length) {
                        shouldInit = true;
                    }
                }
            });
            
            // Debounce initialization to avoid running too many times
            if (shouldInit) {
                if (initTimeout) {
                    clearTimeout(initTimeout);
                }
                initTimeout = setTimeout(function() {
                    initializeAllFields($(document));
                }, 10);
            }
        });

        // Start observing the document body
        observer.observe(document.body, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['class']
        });
    }
})(jQuery);
