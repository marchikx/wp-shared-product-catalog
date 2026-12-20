import fs from 'node:fs';
import path from 'node:path';
import { test, expect } from '@playwright/test';
import { MARKET, market, editCatalog, restoreCatalog, snapshot } from './helpers.js';

test.beforeEach(restoreCatalog);
test.afterEach(restoreCatalog);

test(`${MARKET}: grates 4 → 6 in the shared catalog reaches the page only where the site is connected`, async ({ page }) => {
  const before = await snapshot(page);
  expect(before.grates).toBe(market.expect.grates_before);

  editCatalog((p) => { p.specs.grates = 6; });
  const after = await snapshot(page);

  expect(after.grates).toBe(market.expect.grates_after);
  // Local data is the same before and after the catalog change.
  expect(after.name).toBe(before.name);
  expect(after.price).toBe(before.price);
  expect(after.description).toBe(before.description);
  // ...and it is the site's own data, not the catalog's.
  expect(after.name).toBe(market.product.name);
  expect(after.description).toBe(market.product.short_description);
  expect(after.price.replace(/\D/g, '')).toContain(market.product.price);

  // Evidence for the README: a screenshot of the real page; the grates row is outlined for the reader.
  await page.locator('[data-spec="grates"]').evaluate((el) => { el.style.outline = '3px solid #b4521f'; el.style.outlineOffset = '2px'; });
  fs.mkdirSync('screenshots', { recursive: true });
  await page.screenshot({ path: path.join('screenshots', `${MARKET}.png`) });

  fs.mkdirSync('results', { recursive: true });
  fs.writeFileSync(
    path.join('results', `${MARKET}.json`),
    JSON.stringify({ market: MARKET, connected: market.connected, grates: [before.grates, after.grates], price: after.price, name: after.name, lang: after.lang }, null, 2),
  );
});

test(`${MARKET}: a different price in the catalog does not replace the local price`, async ({ page }) => {
  const before = await snapshot(page);
  editCatalog((p) => { p.base_price_eur = 1; });
  const after = await snapshot(page);
  expect(after.price).toBe(before.price);
  expect(after.price).not.toMatch(/\b1\b/);
});

test(`${MARKET}: a different name in the catalog does not replace the local (translated) name`, async ({ page }) => {
  const before = await snapshot(page);
  editCatalog((p) => { p.names = { en: 'CATALOG NAME', fr: 'CATALOG NAME', sv: 'CATALOG NAME', ro: 'CATALOG NAME' }; });
  const after = await snapshot(page);
  expect(after.name).toBe(before.name);
  expect(after.name).not.toContain('CATALOG NAME');
});
