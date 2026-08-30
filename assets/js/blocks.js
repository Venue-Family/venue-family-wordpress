/**
 * Venue Family — Gutenberg Block Definitions
 */
(function (blocks, element, components, blockEditor, i18n) {
    'use strict';

    var el = element.createElement;
    var __ = i18n.__;
    var sprintf = i18n.sprintf;
    var InspectorControls = blockEditor.InspectorControls || blockEditor.BlockControls;
    var PanelBody = components.PanelBody;
    var TextControl = components.TextControl;
    var SelectControl = components.SelectControl;
    var RangeControl = components.RangeControl;
    var ToggleControl = components.ToggleControl;

    // Helper for generating block preview placeholder
    function blockPreview(title, description, icon) {
        return el('div', {
            className: 'vf-block-editor-preview',
            style: {
                padding: '24px',
                border: '2px dashed #3b82f6',
                borderRadius: '10px',
                background: '#f8fafc',
                textAlign: 'center',
                boxShadow: '0 1px 3px rgba(0,0,0,0.05)'
            }
        }, [
            el('div', { key: 'badge', style: { display: 'inline-block', padding: '4px 10px', background: '#eff6ff', color: '#1d4ed8', borderRadius: '20px', fontSize: '11px', fontWeight: 'bold', marginBottom: '8px', textTransform: 'uppercase' } }, 'Venue Family'),
            el('h4', { key: 'title', style: { margin: '0 0 6px 0', color: '#0f172a', fontSize: '16px' } }, title),
            el('p', { key: 'desc', style: { margin: 0, color: '#64748b', fontSize: '13px' } }, description)
        ]);
    }

    // 1. Events List / Grid Block
    blocks.registerBlockType('venue-family/event-list', {
        apiVersion: 2,
        title: __('Venue Family — Event Listings', 'venue-family'),
        icon: 'calendar-alt',
        category: 'venue-family',
        edit: function (props) {
            var attributes = props.attributes;
            var setAttributes = props.setAttributes;

            return [
                el(InspectorControls, { key: 'controls' },
                    el(PanelBody, { title: __('Event Settings', 'venue-family'), initialOpen: true }, [
                        el(SelectControl, {
                            key: 'filter',
                            label: __('Filter Preset', 'venue-family'),
                            value: attributes.filter || 'upcoming',
                            options: [
                                { label: __('Upcoming Events', 'venue-family'), value: 'upcoming' },
                                { label: __('Past Events (Archive)', 'venue-family'), value: 'past' },
                                { label: __('Recurring Series & Classes', 'venue-family'), value: 'recurring' },
                                { label: __('All Events', 'venue-family'), value: 'all' }
                            ],
                            onChange: function (val) { setAttributes({ filter: val }); }
                        }),
                        el(SelectControl, {
                            key: 'view',
                            label: __('Layout', 'venue-family'),
                            value: attributes.view || 'grid',
                            options: [
                                { label: __('Responsive Card Grid', 'venue-family'), value: 'grid' },
                                { label: __('Chronological List', 'venue-family'), value: 'list' }
                            ],
                            onChange: function (val) { setAttributes({ view: val }); }
                        }),
                        el(RangeControl, {
                            key: 'columns',
                            label: __('Grid Columns', 'venue-family'),
                            value: attributes.columns || 3,
                            min: 1,
                            max: 4,
                            onChange: function (val) { setAttributes({ columns: val }); }
                        }),
                        el(RangeControl, {
                            key: 'limit',
                            label: __('Event Count Limit', 'venue-family'),
                            value: attributes.limit || 12,
                            min: 1,
                            max: 50,
                            onChange: function (val) { setAttributes({ limit: val }); }
                        }),
                        el(TextControl, {
                            key: 'type',
                            label: __('Filter by Event Type (Optional)', 'venue-family'),
                            value: attributes.type || '',
                            placeholder: 'e.g. performance, class, workshop',
                            onChange: function (val) { setAttributes({ type: val }); }
                        }),
                        el(TextControl, {
                            key: 'location',
                            label: __('Filter by Location Stub (Optional)', 'venue-family'),
                            value: attributes.location || '',
                            placeholder: 'e.g. main-theater',
                            onChange: function (val) { setAttributes({ location: val }); }
                        })
                    ])
                ),
                el('div', { key: 'preview', className: props.className },
                    blockPreview(
                        __('Venue Family: Event Listings', 'venue-family'),
                        sprintf(__('Renders up to %d %s events in %s view.', 'venue-family'), attributes.limit || 12, attributes.filter || 'upcoming', attributes.view || 'grid')
                    )
                )
            ];
        },
        save: function () {
            return null;
        }
    });

    // 2. Calendar Embed Block
    blocks.registerBlockType('venue-family/calendar', {
        apiVersion: 2,
        title: __('Venue Family — Interactive Calendar', 'venue-family'),
        icon: 'calendar',
        category: 'venue-family',
        edit: function (props) {
            var attributes = props.attributes;
            var setAttributes = props.setAttributes;

            return [
                el(InspectorControls, { key: 'controls' },
                    el(PanelBody, { title: __('Calendar Settings', 'venue-family'), initialOpen: true }, [
                        el(RangeControl, {
                            key: 'height',
                            label: __('Initial Height (px)', 'venue-family'),
                            value: attributes.height || 700,
                            min: 400,
                            max: 1400,
                            step: 50,
                            onChange: function (val) { setAttributes({ height: val }); }
                        }),
                        el(TextControl, {
                            key: 'type',
                            label: __('Event Type Filter (Optional)', 'venue-family'),
                            value: attributes.type || '',
                            placeholder: 'e.g. show, class',
                            onChange: function (val) { setAttributes({ type: val }); }
                        })
                    ])
                ),
                el('div', { key: 'preview', className: props.className },
                    blockPreview(
                        __('Venue Family: Calendar Embed', 'venue-family'),
                        __('Interactive schedule with dynamic auto-height resizing.', 'venue-family')
                    )
                )
            ];
        },
        save: function () {
            return null;
        }
    });

    // 3. Ticket Checkout Block
    blocks.registerBlockType('venue-family/tickets', {
        apiVersion: 2,
        title: __('Venue Family — Ticket Checkout', 'venue-family'),
        icon: 'tickets-alt',
        category: 'venue-family',
        edit: function (props) {
            var attributes = props.attributes;
            var setAttributes = props.setAttributes;

            return [
                el(InspectorControls, { key: 'controls' },
                    el(PanelBody, { title: __('Checkout Settings', 'venue-family'), initialOpen: true }, [
                        el(TextControl, {
                            key: 'event',
                            label: __('Event Slug (Required)', 'venue-family'),
                            value: attributes.event || '',
                            placeholder: 'e.g. ecstatic-dance-friday',
                            onChange: function (val) { setAttributes({ event: val }); }
                        }),
                        el(RangeControl, {
                            key: 'height',
                            label: __('Initial Height (px)', 'venue-family'),
                            value: attributes.height || 850,
                            min: 500,
                            max: 1600,
                            step: 50,
                            onChange: function (val) { setAttributes({ height: val }); }
                        })
                    ])
                ),
                el('div', { key: 'preview', className: props.className },
                    blockPreview(
                        __('Venue Family: Ticket Checkout', 'venue-family'),
                        attributes.event ? sprintf(__('Embedded checkout for event: "%s"', 'venue-family'), attributes.event) : __('Please enter an event slug in block settings.', 'venue-family')
                    )
                )
            ];
        },
        save: function () {
            return null;
        }
    });

    // 4. Form Embed Block
    blocks.registerBlockType('venue-family/form', {
        apiVersion: 2,
        title: __('Venue Family — Dynamic Form & Waiver', 'venue-family'),
        icon: 'feedback',
        category: 'venue-family',
        edit: function (props) {
            var attributes = props.attributes;
            var setAttributes = props.setAttributes;

            return [
                el(InspectorControls, { key: 'controls' },
                    el(PanelBody, { title: __('Form Settings', 'venue-family'), initialOpen: true }, [
                        el(TextControl, {
                            key: 'slug',
                            label: __('Form Slug (Required)', 'venue-family'),
                            value: attributes.slug || '',
                            placeholder: 'e.g. rental-inquiry or liability-waiver',
                            onChange: function (val) { setAttributes({ slug: val }); }
                        }),
                        el(RangeControl, {
                            key: 'height',
                            label: __('Initial Height (px)', 'venue-family'),
                            value: attributes.height || 600,
                            min: 300,
                            max: 1200,
                            step: 50,
                            onChange: function (val) { setAttributes({ height: val }); }
                        })
                    ])
                ),
                el('div', { key: 'preview', className: props.className },
                    blockPreview(
                        __('Venue Family: Form Embed', 'venue-family'),
                        attributes.slug ? sprintf(__('Embedded form: "%s"', 'venue-family'), attributes.slug) : __('Please enter a form slug in block settings.', 'venue-family')
                    )
                )
            ];
        },
        save: function () {
            return null;
        }
    });

    // 5. Locations Directory Block
    blocks.registerBlockType('venue-family/locations', {
        apiVersion: 2,
        title: __('Venue Family — Spaces & Locations', 'venue-family'),
        icon: 'location-alt',
        category: 'venue-family',
        edit: function (props) {
            var attributes = props.attributes;
            var setAttributes = props.setAttributes;

            return [
                el(InspectorControls, { key: 'controls' },
                    el(PanelBody, { title: __('Locations Settings', 'venue-family'), initialOpen: true }, [
                        el(RangeControl, {
                            key: 'columns',
                            label: __('Grid Columns', 'venue-family'),
                            value: attributes.columns || 3,
                            min: 1,
                            max: 4,
                            onChange: function (val) { setAttributes({ columns: val }); }
                        }),
                        el(TextControl, {
                            key: 'inquiry_form_slug',
                            label: __('Rental Inquiry Form Slug', 'venue-family'),
                            value: attributes.inquiry_form_slug || 'rental-inquiry',
                            onChange: function (val) { setAttributes({ inquiry_form_slug: val }); }
                        })
                    ])
                ),
                el('div', { key: 'preview', className: props.className },
                    blockPreview(
                        __('Venue Family: Spaces & Locations', 'venue-family'),
                        __('Displays rental spaces, specs, capacities, and rental inquiry CTA.', 'venue-family')
                    )
                )
            ];
        },
        save: function () {
            return null;
        }
    });

    // 6. Compact Widget Block
    blocks.registerBlockType('venue-family/widget', {
        apiVersion: 2,
        title: __('Venue Family — Compact Events Widget', 'venue-family'),
        icon: 'list-view',
        category: 'venue-family',
        edit: function (props) {
            var attributes = props.attributes;
            var setAttributes = props.setAttributes;

            return [
                el(InspectorControls, { key: 'controls' },
                    el(PanelBody, { title: __('Widget Settings', 'venue-family'), initialOpen: true }, [
                        el(RangeControl, {
                            key: 'limit',
                            label: __('Number of Events', 'venue-family'),
                            value: attributes.limit || 5,
                            min: 1,
                            max: 15,
                            onChange: function (val) { setAttributes({ limit: val }); }
                        })
                    ])
                ),
                el('div', { key: 'preview', className: props.className },
                    blockPreview(
                        __('Venue Family: Compact Widget', 'venue-family'),
                        sprintf(__('Renders compact list of %d upcoming events.', 'venue-family'), attributes.limit || 5)
                    )
                )
            ];
        },
        save: function () {
            return null;
        }
    });

    // 7. Attendee Sign-In Kiosk
    blocks.registerBlockType('venue-family/signin', {
        apiVersion: 2,
        title: __('Venue Family — Attendee Sign-In Kiosk', 'venue-family'),
        icon: 'id-alt',
        category: 'venue-family',
        edit: function (props) {
            return [
                el('div', { key: 'preview', className: props.className },
                    blockPreview(
                        __('Venue Family: Sign-In Kiosk', 'venue-family'),
                        __('Lobby check-in kiosk for attendance and sign-in sheets.', 'venue-family')
                    )
                )
            ];
        },
        save: function () {
            return null;
        }
    });

    // 8. Orders Lookup
    blocks.registerBlockType('venue-family/orders', {
        apiVersion: 2,
        title: __('Venue Family — Customer Orders Lookup', 'venue-family'),
        icon: 'cart',
        category: 'venue-family',
        edit: function (props) {
            return [
                el('div', { key: 'preview', className: props.className },
                    blockPreview(
                        __('Venue Family: Customer Orders', 'venue-family'),
                        __('Ticket buyer order and ticket lookup sheet.', 'venue-family')
                    )
                )
            ];
        },
        save: function () {
            return null;
        }
    });

})(window.wp.blocks, window.wp.element, window.wp.components, window.wp.blockEditor || window.wp.editor, window.wp.i18n);
