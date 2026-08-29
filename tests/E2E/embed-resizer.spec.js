// @ts-check
const { test, expect } = require('@playwright/test');

test.describe('Venue Family Embed Resizer & Analytics Bridge', () => {
  test('dynamic resize event updates iframe height', async ({ page }) => {
    // Load a mock parent test page with iframe and resizer script
    await page.setContent(`
      <!DOCTYPE html>
      <html>
        <head>
          <title>Venue Family Test</title>
          <script>
            window.venueFamilyConfig = {
              origin: 'https://venuefamily.com',
              ga4Tracking: true,
              gtmTracking: true,
              metaPixelTracking: true
            };
            window.dataLayer = [];
            window.gtagEvents = [];
            window.gtag = function(command, action, payload) {
              window.gtagEvents.push({ command, action, payload });
            };
          </script>
          <script src="/assets/js/embed-resizer.js"></script>
        </head>
        <body>
          <iframe id="vf-embed-test" class="vf-embed-frame" style="width:100%; min-height:400px; height:400px;"></iframe>
        </body>
      </html>
    `);

    // Simulate postMessage resize from Venue Family
    await page.evaluate(() => {
      window.postMessage({ type: 'resize', height: 850 }, '*');
    });

    // Verify iframe resized to 850px
    const iframe = page.locator('#vf-embed-test');
    await expect(iframe).toHaveCSS('height', '850px');
  });

  test('ticket-purchase-complete dispatches events to analytics pixels', async ({ page }) => {
    await page.setContent(`
      <!DOCTYPE html>
      <html>
        <head>
          <script>
            window.venueFamilyConfig = {
              origin: 'https://venuefamily.com',
              ga4Tracking: true,
              gtmTracking: true
            };
            window.dataLayer = [];
            window.gtagEvents = [];
            window.gtag = function(command, action, payload) {
              window.gtagEvents.push({ command, action, payload });
            };
          </script>
          <script src="/assets/js/embed-resizer.js"></script>
        </head>
        <body>
          <iframe class="vf-embed-frame"></iframe>
        </body>
      </html>
    `);

    // Simulate ticket purchase
    await page.evaluate(() => {
      window.postMessage({
        type: 'ticket-purchase-complete',
        orderNumber: 'ORD-9876',
        total: 4500, // $45.00
        currency: 'USD',
        eventName: 'Ecstatic Dance'
      }, '*');
    });

    // Check gtag call
    const gtagCalls = await page.evaluate(() => window.gtagEvents);
    expect(gtagCalls.length).toBe(1);
    expect(gtagCalls[0].action).toBe('purchase');
    expect(gtagCalls[0].payload.value).toBe(45);
    expect(gtagCalls[0].payload.transaction_id).toBe('ORD-9876');

    // Check dataLayer push
    const dataLayer = await page.evaluate(() => window.dataLayer);
    expect(dataLayer.length).toBe(1);
    expect(dataLayer[0].event).toBe('venue_family_purchase');
    expect(dataLayer[0].ecommerce.value).toBe(45);
  });
});
