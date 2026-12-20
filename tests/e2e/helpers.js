// Shared helpers for the market tests.
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');

export const MARKET = process.env.MARKET || 'fr';
export const PORT = process.env.PORT || '8080';
export const STAND_DIR = process.env.STAND_DIR || path.join(root, '.stand');
export const market = JSON.parse(fs.readFileSync(path.join(root, 'stand/markets', `${MARKET}.json`), 'utf8'));
export const catalogPath = path.join(STAND_DIR, 'shared', 'catalog.json');
export const productPath = fs.readFileSync(path.join(STAND_DIR, MARKET, 'product-path.txt'), 'utf8').trim();
export const SKU = market.product.sku;

const original = () => fs.readFileSync(path.join(root, 'catalog/catalog.json'), 'utf8');

/** Edits the catalog file the site reads (a copy of catalog/catalog.json). */
export function editCatalog(fn) {
  const c = JSON.parse(original());
  fn(c.products[SKU]);
  fs.writeFileSync(catalogPath, JSON.stringify(c, null, 2));
}

export function restoreCatalog() {
  fs.writeFileSync(catalogPath, original());
}

/** What the page shows right now. */
export async function snapshot(page) {
  await page.goto(`http://localhost:${PORT}${productPath}`);
  const text = (sel) => page.locator(sel).first().innerText().then((s) => s.replace(/\s+/g, ' ').trim());
  return {
    name: await text('[data-field="name"]'),
    price: await text('[data-field="price"]'),
    description: await text('.woocommerce-product-details__short-description'),
    grates: Number(await text('[data-spec="grates"] dd')),
    lang: await page.locator('html').getAttribute('lang'),
  };
}
