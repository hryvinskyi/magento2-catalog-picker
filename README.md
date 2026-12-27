# Catalog picker for Magento 2

Two windows for the pages of the admin: one in which a person chooses products, one in which they choose categories. A page opens a window with the choice made before and gets the new one back, in the order the person put it in.

The package brings the windows, the endpoints they read the catalogue from, and nothing that stores a choice: that is the page's. It has no page and no menu item of its own.

## What the windows do

- Products are found by name and SKU, 40 on a page. Every word of the search must stand in the name or in the SKU. A large catalogue is never loaded whole.
- Categories are a tree that opens at the chosen ones. The search goes through all of it, whatever the case and the accents, and shows each category with the names above it.
- The picks stand beside the list in their order. They are moved by the handle, with the pointer or with the arrow keys, and removed one by one.
- With `single`, one can be picked, and picking another replaces it.
- Names, prices and states are those of the store view the page names. A disabled product, one that is not visible individually and a disabled category say so in words.
- A choice made before whose products are gone from the catalogue is shown without them, and the window says how many were left out.
- Whoever leaves the window by **Cancel**, Escape or the close button changes nothing.

## Requirements

- Magento Open Source 2.4.6 to 2.4.9, PHP 8.1 to 8.5.
- The platform's Backend, Catalog and Store modules.
- `hryvinskyi/magento2-admin-ui` 1.8 or later, for the look of the windows and the page they open on.
- `hryvinskyi/magento2-icons` 1.0 or later, for the icons.

## Installation

Run from the Magento root.

```bash
composer require hryvinskyi/magento2-catalog-picker
bin/magento module:enable Hryvinskyi_Icons Hryvinskyi_AdminUi Hryvinskyi_CatalogPicker
bin/magento setup:upgrade
bin/magento setup:di:compile  # production mode only
bin/magento setup:static-content:deploy -f  # production mode only
bin/magento cache:flush
```

Verify: `bin/magento module:status Hryvinskyi_CatalogPicker` prints `Hryvinskyi_CatalogPicker : Module is enabled`.

## Open a window on your page

The page is an island page of the admin UI kit: its import map names the kit and the UI library, which the windows share with it.

1. Link the stylesheet `Hryvinskyi\CatalogPicker\Api\PickerConfigInterface::STYLESHEET` after the kit's own.
2. Print what `PickerConfigInterface::get()` returns as JSON.
3. Import the module at the address printed as `module`, and open the window:

```js
const { mount, readConfig } = await import(printed.module);

const opened = mount(element, {
    ...readConfig(printed),
    window: 'products',
    title: 'Choose products',
    subtitle: 'They stand in the order you pick them.',
    note: 'Each becomes an item.',
    storeId: 0,
    chosen: [12, 7],
    onUse: (picked) => {
        keep(picked);
        opened.close();
    },
    onClose: () => opened.close(),
});
```

| Prop | Meaning |
|---|---|
| `window` | `'products'` or `'categories'`. |
| `title`, `subtitle`, `note` | The page's own words, translated: the head, the line under it, and what is said in the foot after the number of picks. Only the title is required. |
| `single` | One can be picked. The window has no list of picks then, and the foot names the one. |
| `storeId` | The store view whose names, prices and states are shown. 0 shows the default ones. |
| `chosen` | The IDs chosen before, in their order. |
| `onUse` | Given the picks in their order. |
| `onClose` | Told that the person leaves without using them. |
| `returnFocusId` | The ID of the element that gets the keyboard back. By default the one that had it. |

The page closes the window itself, with `close()`. Types are in `types/catalog-picker.d.ts`.

A store view limits what is offered: only products of its website, and only categories below its root. With 0, the categories of every root are offered, and when there are several roots each way down begins with the name of the root.

## Who may use it

The endpoints only read. Each window opens for an administrator who holds one of the access rules registered for it. The package registers `Magento_Catalog::products` and `Magento_Catalog::categories`. To let everybody who may use your page choose there, add the access rule of the page in the **global** `etc/di.xml` of your module. An area `di.xml` would replace the whole list in that area.

```xml
<type name="Hryvinskyi\CatalogPicker\Model\Admin\WindowAccess">
    <arguments>
        <argument name="products" xsi:type="array">
            <item name="vendor_module" xsi:type="string">Vendor_Module::edit</item>
        </argument>
        <argument name="categories" xsi:type="array">
            <item name="vendor_module" xsi:type="string">Vendor_Module::edit</item>
        </argument>
    </arguments>
</type>
```

Whoever holds a rule added to `products` can read the names, SKUs, prices and states of all products, disabled ones included. With a rule added to `categories` they can read the names and states of all categories. Add a rule only when everyone who holds it may know that.

## Read a choice in PHP

`Api\ProductsInterface::chosen($ids, $storeId)` and `Api\CategoriesInterface::chosen($ids, $storeId)` give what the windows show of the chosen ones, in the order of the IDs. What is gone is left out. `find()` and `tree()` give what the windows list.

A store view the shop does not have is an `Api\Exception\UnknownStoreViewException`.

## Development

The sources of the windows are in `frontend/catalog-picker`.

```bash
cd frontend/catalog-picker
npm ci
npm run check         # types
npm test
npm run build         # writes view/adminhtml/web/js/catalog-picker.js
npm run verify-build  # the committed file matches the sources
```

The tests of the windows read `Test/_contract/catalog-picker.json`. The PHP unit tests hold the printed configuration to the same file.

## License

MIT
