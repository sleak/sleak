(function($) {
    var active_item;

    jQuery(document).on('click', 'li[data-svg]', function() {
        var val = jQuery(this).attr('data-svg');
        active_item.find('input').val(val);
        var markup = jQuery(this).find('.acf-icon-picker__popup-svg').html();
        if (markup && markup.trim().length) {
            active_item.find('.acf-icon-picker__svg').html(markup);
        } else {
            active_item.find('.acf-icon-picker__svg').html('<span class="acf-icon-picker__svg--span">+</span>');
        }
        jQuery('.acf-icon-picker__popup-holder').trigger('close');
        jQuery('.acf-icon-picker__popup-holder').remove();
        jQuery('.acf-icon-picker__img input').trigger('change');

        active_item
            .parents('.acf-icon-picker')
            .find('.acf-icon-picker__remove')
            .addClass('acf-icon-picker__remove--active');
    });

    function initialize_field($el) {
        $el.find('.acf-icon-picker__img').on('click', function(e) {
            e.preventDefault();
            var is_open = true;
            active_item = $(this);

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

            jQuery('body').append(
                `<div class="acf-icon-picker__popup-holder">
                <div class="acf-icon-picker__popup" role="dialog" aria-modal="true">
                    <div class="acf-icon-picker__header">
                        <h4 class="acf-icon-picker__popup__title">Välj ikon</h4>
                        <button type="button" class="acf-icon-picker__popup__close" aria-label="Stäng">✕</button>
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

            var $popupHolder = jQuery('.acf-icon-picker__popup-holder').last();
            var $popup = $popupHolder.find('.acf-icon-picker__popup');
            var $scrollContainer = $popup.find('.acf-icon-picker__list-wrapper');
            var $list = $scrollContainer.find('#icons-list');

            $popupHolder.on('close', function() {
                is_open = false;
            });

            var baseIcons = iconGroups[activeGroupId] || [];

            function renderIcons() {
                $list.empty();

                if (!svgs.length) {
                    $list.append('<li class="acf-icon-picker__empty">' + iv.no_icons_msg + '</li>');
                    return;
                }

                svgs.forEach(function(svg) {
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
                    if (svg['svg']) {
                        $container.html(svg['svg']);
                    } else if (svg['icon']) {
                        $container.html(`<img src="${svg['icon']}" alt=""/>`);
                    } else {
                        $container.empty();
                    }

                    $list.append($el);
                });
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

            // Closing
            $popup.find('.acf-icon-picker__popup__close').on('click', function(e) {
                e.stopPropagation();
                is_open = false;
                $popupHolder.remove();
            });
        });

        // show the remove button if there is an icon selected
        const $input = $el.find('input')
        if ($input.length && $input.val().length != 0) {
            $el
                .find('.acf-icon-picker__remove')
                .addClass('acf-icon-picker__remove--active');
        }

        $el.find('.acf-icon-picker__remove').on('click', function(e) {
            e.preventDefault();
            var parent = $(this).parents('.acf-icon-picker');
            parent.find('input').val('');
            parent
                .find('.acf-icon-picker__svg')
                .html('<span class="acf-icon-picker__svg--span">+</span>');

            jQuery('.acf-icon-picker__img input').trigger('change');

            parent
                .find('.acf-icon-picker__remove')
                .removeClass('acf-icon-picker__remove--active');
        });
    }

    if (typeof acf.add_action !== 'undefined') {
        acf.add_action('ready append', function($el) {
            acf.get_fields({ type: 'icon_picker' }, $el).each(function() {
                initialize_field($(this));
            });
        });
    }
})(jQuery);
