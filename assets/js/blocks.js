/**
 * Venue Family — Gutenberg Block Definitions
 */
(function (blocks, element, components, blockEditor, i18n) {
    'use strict';

    var el = element.createElement;
    var __ = i18n.__;
    var InspectorControls = blockEditor.InspectorControls || blockEditor.BlockControls;
    var PanelBody = components.PanelBody;
    var TextControl = components.TextControl;
    var SelectControl = components.SelectControl;
    var RangeControl = components.RangeControl;

    // Helper for generating block preview placeholder
    function blockPreview(title, description, icon) {
        return el('div', {
            className: 'vf-block-editor-preview',
            style: {
                padding: '20px',
                border: '2px dashed #2563eb',
                borderRadius: '8px',
                background: '#f8fafc',
                textAlign: 'center'
            }
        }, [
            el('h4', { key: 'title', style: { margin: '0 0 8px 0', color: '#1e293b' } }, title),
            el('p', { key: 'desc', style: { margin: 0, color: '#64748b', fontSize: '13px' } }, description)
        ]);
    }

    // 1. Events List / Grid Block
    blocks.registerBlockType('venue-family/event-list', {
        apiVersion: 2,
        title: __('Venue Family — Event Listings', 'venue-family'),
        icon: 'calendar-alt',
        category: 'widgets',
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
                            key: 'organization',
                            label: __('Organization Slug Override', 'venue-family'),
                            value: attributes.organization || '',
                            placeholder: 'Leave blank to use default settings',
                            onChange: function (val) { setAttributes({ organization: val }); }
                        })
                    ])
                ),
                el('div', { key: 'preview', className: props.className },
                    blockPreview(
                        __('Venue Family: Event Listings', 'venue-family'),
                        sprintf(__('Renders %d %s events in %s view.', 'venue-family'), attributes.limit || 12, attributes.filter || 'upcoming', attributes.view || 'grid')
                    )
                )
            ];
        },
        save: function () {
            return null; // Rendered on server
        }
    });

    // 2. Calendar Embed Block
    blocks.registerBlockType('venue-family/calendar', {
        apiVersion: 2,
        title: __('Venue Family — Interactive Calendar', 'venue-family'),
        icon: 'calendar',
        category: 'widgets',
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
        category: 'widgets',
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
        category: 'widgets',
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

    // 5. Compact Widget Block
    blocks.registerBlockType('venue-family/widget', {
        apiVersion: 2,
        title: __('Venue Family — Compact Events Widget', 'venue-family'),
        icon: 'list-view',
        category: 'widgets',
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

})(window.wp.blocks, window.wp.element, window.wp.components, window.wp.blockEditor || window.wp.editor, window.wp.i18n);
