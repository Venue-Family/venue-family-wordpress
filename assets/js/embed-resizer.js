/**
 * Venue Family — Client-Side Embed Resizer & Analytics Bridge
 */
(function () {
    'use strict';

    var config = window.venueFamilyConfig || {};
    var allowedOrigin = config.origin || 'https://venuefamily.com';

    window.addEventListener('message', function (event) {
        // 1. Origin verification
        if (allowedOrigin && !event.origin.startsWith(allowedOrigin) && event.origin !== window.location.origin) {
            // Also allow test environments if configured
            var allowedHost = allowedOrigin.replace(/^https?:\/\//, '').split(':')[0];
            var incomingHost = event.origin.replace(/^https?:\/\//, '').split(':')[0];
            if (allowedHost !== incomingHost && incomingHost !== 'venuefamily.com' && incomingHost !== 'venue-family.test') {
                return;
            }
        }

        var data = event.data;
        if (!data || typeof data !== 'object') {
            return;
        }

        // Find the iframe that sent this message (or target all VF embeds)
        var iframes = document.querySelectorAll('iframe.vf-embed-frame, iframe[id^="vf-embed-"]');

        switch (data.type) {
            // Dynamic Height Resizing
            case 'resize':
                if (typeof data.height === 'number' && data.height > 0) {
                    for (var i = 0; i < iframes.length; i++) {
                        var frame = iframes[i];
                        if (frame.contentWindow === event.source || iframes.length === 1) {
                            frame.style.height = data.height + 'px';
                            frame.style.minHeight = data.height + 'px';
                        }
                    }
                }
                break;

            // Scroll Modal Into View
            case 'scroll-into-view':
                if (typeof data.top === 'number') {
                    for (var j = 0; j < iframes.length; j++) {
                        var targetFrame = iframes[j];
                        if (targetFrame.contentWindow === event.source || iframes.length === 1) {
                            var frameRect = targetFrame.getBoundingClientRect();
                            var scrollTarget = frameRect.top + window.scrollY + data.top - 24;
                            window.scrollTo({
                                top: Math.max(0, scrollTarget),
                                behavior: 'smooth'
                            });
                            break;
                        }
                    }
                }
                break;

            // Ticket Purchase Complete
            case 'ticket-purchase-complete':
                // Dispatch native custom DOM event
                document.dispatchEvent(new CustomEvent('venue_family:ticket_purchased', { detail: data }));

                var purchaseTotal = (data.total || 0) / 100;
                var orderId = data.orderNumber || data.orderId || ('VF-' + Date.now());
                var currency = data.currency || 'USD';
                var eventName = data.eventName || 'Event Ticket';

                // Google Analytics 4 (gtag)
                if (config.ga4Tracking && typeof window.gtag === 'function') {
                    window.gtag('event', 'purchase', {
                        transaction_id: orderId,
                        value: purchaseTotal,
                        currency: currency,
                        items: [{
                            item_name: eventName,
                            quantity: data.quantity || 1,
                            price: purchaseTotal
                        }]
                    });
                }

                // Google Tag Manager (dataLayer)
                if (config.gtmTracking && Array.isArray(window.dataLayer)) {
                    window.dataLayer.push({
                        event: 'venue_family_purchase',
                        ecommerce: {
                            transaction_id: orderId,
                            value: purchaseTotal,
                            currency: currency,
                            items: [{
                                item_name: eventName,
                                quantity: data.quantity || 1
                            }]
                        }
                    });
                }

                // Meta Pixel (fbq)
                if (config.metaPixelTracking && typeof window.fbq === 'function') {
                    window.fbq('track', 'Purchase', {
                        value: purchaseTotal,
                        currency: currency,
                        content_name: eventName,
                        content_type: 'product'
                    });
                }
                break;

            // Form Submitted
            case 'form-submitted':
                document.dispatchEvent(new CustomEvent('venue_family:form_submitted', { detail: data }));

                if (config.ga4Tracking && typeof window.gtag === 'function') {
                    window.gtag('event', 'generate_lead', {
                        form_id: data.slug || data.formId || 'venue_family_form'
                    });
                }
                break;

            // Sign-in Kiosk Check-In Success
            case 'signin_success':
                document.dispatchEvent(new CustomEvent('venue_family:signin_success', { detail: data }));
                break;
        }
    });
})();
