/**
 * Shared panel picker for block toolbars.
 * Searches published panel posts and shows dialog or drawer.
 */
import {
    ToolbarButton,
    Popover,
    SearchControl,
    Spinner,
} from '@wordpress/components';
import { useState, useRef } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';

const PANEL_POST_TYPE = 'panel';

function presentationLabel(record) {
    return record?.acf?.presentation === 'drawer'
        ? __('Drawer', 'sleak')
        : __('Dialog', 'sleak');
}

function recordTitle(record) {
    return record?.title?.rendered || record?.title || __('(no title)', 'sleak');
}

/**
 * Popover content: search and published panels.
 */
export function PanelPicker({ value, onChange, onClose }) {
    const [search, setSearch] = useState('');

    const { records, isResolving } = useSelect(
        (select) => {
            const query = {
                per_page: 20,
                status: 'publish',
                orderby: 'title',
                order: 'asc',
            };

            if (search.trim()) {
                query.search = search.trim();
            }

            const { getEntityRecords, isResolving: isResolvingEntities } = select(coreStore);

            return {
                records: getEntityRecords('postType', PANEL_POST_TYPE, query) || [],
                isResolving: isResolvingEntities('postType', PANEL_POST_TYPE, query),
            };
        },
        [search],
    );

    return (
        <div
            style={{
                padding: '16px',
                minWidth: '280px',
                maxWidth: '360px',
            }}
        >
            <div
                style={{
                    display: 'flex',
                    justifyContent: 'space-between',
                    alignItems: 'center',
                    marginBottom: '12px',
                }}
            >
                <h3
                    style={{
                        margin: 0,
                        fontSize: '14px',
                        fontWeight: 600,
                    }}
                >
                    {__('Select panel', 'sleak')}
                </h3>
                {value > 0 && (
                    <button
                        type="button"
                        className="components-button is-secondary"
                        style={{ margin: 0, padding: '4px 8px', fontSize: '12px' }}
                        onClick={() => {
                            onChange(0);
                            onClose?.();
                        }}
                    >
                        {__('Remove', 'sleak')}
                    </button>
                )}
            </div>

            <SearchControl
                value={search}
                onChange={setSearch}
                placeholder={__('Search panels…', 'sleak')}
            />

            {isResolving && (
                <div style={{ padding: '12px 0', textAlign: 'center' }}>
                    <Spinner />
                </div>
            )}

            {!isResolving && records?.length === 0 && (
                <p style={{ margin: '12px 0 0', fontSize: '13px', color: '#757575' }}>
                    {__('No panels found.', 'sleak')}
                </p>
            )}

            {!isResolving && records?.length > 0 && (
                <ul
                    style={{
                        listStyle: 'none',
                        margin: '12px 0 0',
                        padding: 0,
                        maxHeight: '240px',
                        overflowY: 'auto',
                    }}
                >
                    {records.map((record) => {
                        const isSelected = value === record.id;

                        return (
                            <li key={record.id}>
                                <button
                                    type="button"
                                    className={`components-button is-secondary${isSelected ? ' is-primary' : ''}`}
                                    style={{
                                        width: '100%',
                                        justifyContent: 'flex-start',
                                        marginBottom: '4px',
                                        textAlign: 'left',
                                    }}
                                    onClick={() => {
                                        onChange(record.id);
                                        onClose?.();
                                    }}
                                >
                                    <span>{recordTitle(record)}</span>
                                    <span
                                        style={{
                                            display: 'block',
                                            fontSize: '11px',
                                            opacity: 0.7,
                                            marginTop: '2px',
                                        }}
                                    >
                                        {presentationLabel(record)}
                                    </span>
                                </button>
                            </li>
                        );
                    })}
                </ul>
            )}
        </div>
    );
}

/**
 * Toolbar button and popover for choosing a panel.
 */
export function PanelPickerToolbarButton({
    value = 0,
    onChange,
    disabled = false,
}) {
    const [isOpen, setIsOpen] = useState(false);
    const buttonRef = useRef(null);
    const panelId = value > 0 ? value : 0;

    const selectedTitle = useSelect(
        (select) => {
            if (!panelId) {
                return null;
            }

            const record = select(coreStore).getEntityRecord(
                'postType',
                PANEL_POST_TYPE,
                panelId,
            );

            return record ? recordTitle(record) : null;
        },
        [panelId],
    );

    const label = panelId
        ? (selectedTitle
            ? `${__('Edit panel', 'sleak')}: ${selectedTitle}`
            : __('Edit panel', 'sleak'))
        : __('Open panel', 'sleak');

    return (
        <>
            <ToolbarButton
                ref={buttonRef}
                icon="welcome-widgets-menus"
                label={label}
                disabled={disabled}
                isPressed={isOpen || panelId > 0}
                onClick={() => {
                    if (!disabled) {
                        setIsOpen((prev) => !prev);
                    }
                }}
            />

            {isOpen && !disabled && (
                <Popover
                    anchor={buttonRef.current}
                    position="bottom center"
                    onClose={() => setIsOpen(false)}
                >
                    <PanelPicker
                        value={panelId}
                        onChange={onChange}
                        onClose={() => setIsOpen(false)}
                    />
                </Popover>
            )}
        </>
    );
}

export function panelIdFromLink(link) {
    const id = Number(link?.panel || 0);

    return Number.isFinite(id) && id > 0 ? id : 0;
}

export function linkForPanel(link, id) {
    return {
        ...link,
        href: '',
        url: '',
        panel: id > 0 ? id : 0,
    };
}

export function emptyLink(link = {}) {
    return {
        href: '',
        url: '',
        title: '',
        ariaLabel: link.ariaLabel ?? '',
        target: '',
        rel: '',
        download: '',
        panel: 0,
    };
}
