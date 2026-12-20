# wp-shared-product-catalog

**FR 4→6, SE 4→6, RO 4 = 4; ціни й переклади ті самі** — тест у GitHub Actions на трьох окремих інсталяціях WordPress.

[![CI](https://github.com/marchikx/wp-shared-product-catalog/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/marchikx/wp-shared-product-catalog/actions/workflows/ci.yml)

| FR (підключений до каталогу) | SE (підключений) | RO (ще не підключений) |
|---|---|---|
| ![FR](docs/screenshots/fr.png) | ![SE](docs/screenshots/se.png) | ![RO](docs/screenshots/ro.png) |

Знімки зроблені Playwright на справжніх сторінках стенду в [запуску Actions](https://github.com/marchikx/wp-shared-product-catalog/actions/runs/50692184710) після зміни `grates` з 4 на 6 у `catalog/catalog.json`. Рядок «решітки» обведено в самому тесті, щоб його було видно (`tests/e2e/catalog.spec.js`). На RO лишилось 4.

## Що зроблено
Блок характеристик товару WooCommerce у спільній темі (`theme/shared-shop`) читає технічні дані зі спільного `catalog/catalog.json` на сайтах, які до нього підключені. Місцеві ціни, назви й описи (переклади) лишаються даними кожного сайту.
Зміна — один [pull request](https://github.com/marchikx/wp-shared-product-catalog/pull/1): `inc/resolve.php` (одне місце, де вирішується, звідки береться значення), `inc/catalog.php` (читання каталогу), виклик у `inc/spec-block.php`.

## Як перевірено
- Три окремі інсталяції (матриця `market: [fr, se, ro]`), кожна — чистий WordPress 7.2 + WooCommerce 11.4.1 + ACF 6.8.13.1 зі своєю базою MySQL; спільні лише тема з репозиторію й один `catalog.json`. Мови й валюти: fr_FR/EUR, sv_SE/SEK, ro_RO/RON. Версії закріплено в `.github/workflows/ci.yml`.
- `tests/e2e/catalog.spec.js` (Playwright, справжні сторінки товару по HTTP) — три тести на кожен ринок:
  1. каталог 4→6: на FR і SE на сторінці 6, на RO лишилось 4; назва, опис і ціна до й після ті самі та дорівнюють місцевим даним;
  2. каталог пропонує іншу ціну — на сторінці лишається місцева;
  3. каталог пропонує іншу назву — на сторінці лишається місцева (перекладена).
- Коміт «до» ([запуск](https://github.com/marchikx/wp-shared-product-catalog/actions/runs/50692070334)): FR і SE червоні на `expected 6, received 4`, RO зелений. Після PR: [усе зелене](https://github.com/marchikx/wp-shared-product-catalog/actions/runs/50692184710).
- Мутації (гілки `mutation/catalog-wins-over-local` — каталог перебиває місцеве; `mutation/ignore-catalog` — характеристики читаються з місцевого поля): тести червоні, посилання в PR.
- `phpcs` з WordPress Coding Standards по темі — частина того самого запуску.

## Запуск у 3 команди
Потрібні PHP 8.3, [WP-CLI](https://wp-cli.org/), MySQL або MariaDB, Node 22.

```bash
MARKET=fr DB_PORT=3306 DB_PASS=root bash stand/bin/provision.sh   # чиста інсталяція в .stand/fr
MARKET=fr bash stand/bin/serve.sh                                 # http://localhost:$PORT (8080 за замовчуванням), у фоні
npm ci && npx playwright install chromium && MARKET=fr npx playwright test
```

`serve.sh` запускає `wp server` у фоні й повертає керування, коли сторінка товару відповіла 200; сервер живе, доки живе ваша сесія оболонки. Той самий `PORT` задайте для `provision.sh`, `serve.sh` і тесту (сайт встановлюється з адресою `http://localhost:$PORT`).

Змінні: `DB_HOST` `DB_PORT` `DB_USER` `DB_PASS` (за замовчуванням 127.0.0.1:3306, root/root), `PORT` (8080), `STAND_DIR` (`.stand`); `PORT` і `STAND_DIR` читає й Playwright (якщо тести йдуть з іншого місця, `STAND_DIR` має вказувати на ту саму теку `.stand`, яку створив `provision.sh`). Інші ринки — `MARKET=se`, `MARKET=ro` (на іншому порту, якщо запускати разом).

Без локальної бази — у своєму форку: `gh repo fork marchikx/wp-shared-product-catalog && gh workflow run ci.yml`.

## Що зміниться на вашому коді
1. У вашому блоці читання `get_field('spec_…')` замінюється одним викликом `shared_shop_resolve_spec( $key, $product )` — це ≈30 рядків у PR.
2. Кожному сайту, який підключаємо, ставиться прапор (`shared_shop_catalog_connected`) і шлях до каталогу; решта сайтів працює як раніше. Підключення по одному ринку.
3. Зв'язок товару з каталогом тут іде за SKU; якщо у вас ключ інший, міняється один рядок у `inc/catalog.php`.

## Припущення (чесно)
- **Стан «до» — моє припущення**, не ваш код: блок читає поле ACF товару окремо на кожному сайті. Тема тут мінімальна й теж моя; ваші назви полів, шаблони й формат `catalog.json` я не знаю.
- **Окремі інсталяції, не multisite.** За публічними сторінками магазинів — окремі домени з однаковим шляхом теми й без WPML/Polylang, тому стенд — три інсталяції зі спільною темою. Multisite нічого б не змінив у правилі злиття.
- **Правило злиття.** Технічні дані (решітки, вантаж, габарити, напруга) — з каталогу на підключених сайтах; назва й ціна — місцеві, каталог лише запасний варіант, якщо місцевого немає; сайт, не підключений до каталогу, читає все по-старому.
- **Каталог за URL або на іншому сервері** — читання `catalog.json` по HTTP з кешем (transient з ключем від `version` у файлі). Тут не будував: файл лежить поруч, читається раз на запит.
- **Переклади.** У стенді місцеві дані — це окремий запис товару на кожному сайті й рядки теми. Під WPML чи Polylang правило те саме: спершу переклад запису, потім каталог.
- **Межі коду.** Запасна ціна з каталогу (лише якщо місцевої нема) — у EUR, без конвертації в валюту сайту. Якщо підключений сайт не знаходить товар у каталозі, характеристики показуються як «—» (старе поле ACF для нього не читається), тесту на цей випадок поки нема.
- Кеш сторінок (плагіни кешу, CDN) не моделював: після зміни каталогу їх треба скидати.

Зроблено в парі з Claude Code; результат перевіряють тести вище.
