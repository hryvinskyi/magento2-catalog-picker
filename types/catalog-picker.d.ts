/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/**
 * What `Hryvinskyi_CatalogPicker/js/catalog-picker.js` exports, for a page that lets a person choose products or
 * categories of the shop.
 *
 * The page prints what `Hryvinskyi\CatalogPicker\Api\PickerConfigInterface::get()` returns, loads the module by the
 * address printed as `module`, and says what the window is opened for:
 *
 *     const { mount, readConfig } = await import(printed.module);
 *     const opened = mount(element, {
 *         ...readConfig(printed),
 *         window: 'products',
 *         title: 'Choose products',
 *         storeId: 0,
 *         chosen: [12, 7],
 *         onUse: (picked) => { keep(picked); opened.close(); },
 *         onClose: () => opened.close(),
 *     });
 *
 * The window keeps its picks to itself until the person uses them: whoever leaves it in any other way changes nothing.
 */

/** The part of the props the server prints. */
export interface CatalogPickerConfig {
    readonly urls: {
        /** Finds products by their name and SKU, a page at a time. */
        readonly products: string;
        /** Reads the products chosen before. */
        readonly chosen: string;
        /** Reads the whole tree of categories. */
        readonly categories: string;
    };
    readonly formKey: string;
    /** Every visible text, by its key. A page may replace any of them. */
    readonly labels: Readonly<Record<string, string>>;
    /** The admin's locale. */
    readonly locale: string;
    /** The words of the design system's own parts. */
    readonly kitPhrases: Readonly<Record<string, string>>;
    /** The glyphs the windows draw, by icon set, as the design system's pages print theirs. */
    readonly icons: unknown;
}

/** A product as it stands in the store view the window was opened for. */
export interface PickedProduct {
    readonly id: number;
    readonly name: string;
    readonly sku: string;
    /** Written out with its currency; '' when the product has none of its own. */
    readonly price: string;
    /** The address of its small picture; '' when it has none. */
    readonly thumbnail: string;
    readonly isEnabled: boolean;
    /** Whether the product is listed or found by itself, rather than only as a part of another one. */
    readonly isVisible: boolean;
}

/** A category as it stands in the store view the window was opened for. */
export interface PickedCategory {
    readonly id: number;
    readonly name: string;
    /** The names from the top of the tree down to this category, its own last. */
    readonly path: readonly string[];
    readonly isEnabled: boolean;
}

/** What the page says about either window. Texts are translated by the page. */
export interface WindowHost {
    readonly title: string;
    /** The line under the title. */
    readonly subtitle?: string | undefined;
    /** What becomes of the picks, said in the foot after their number. */
    readonly note?: string | undefined;
    /** One can be picked, and picking another replaces it. */
    readonly single?: boolean | undefined;
    /** The store view whose names, prices and states are shown; 0 for the default ones. */
    readonly storeId: number;
    /** The ids chosen before, in their order. One that is not in the catalogue any more is left out, and said so. */
    readonly chosen: readonly number[];
    /** Told that the person leaves without using the picks. The page then closes the window. */
    readonly onClose: () => void;
    /** The id of the element that gets the keyboard back; the one that had it by default. */
    readonly returnFocusId?: string | undefined;
}

export interface ProductsWindow extends WindowHost {
    readonly window: 'products';
    /** Given the picks in their order. The page then closes the window. */
    readonly onUse: (picked: readonly PickedProduct[]) => void;
}

export interface CategoriesWindow extends WindowHost {
    readonly window: 'categories';
    /** Given the picks in their order. The page then closes the window. */
    readonly onUse: (picked: readonly PickedCategory[]) => void;
}

export type CatalogPickerProps = CatalogPickerConfig & (ProductsWindow | CategoriesWindow);

export interface MountedCatalogPicker {
    /** Takes the window away without telling the page: its requests are aborted and the element is left empty. */
    close(): void;
}

/** Reads the printed configuration; the first field that is not as agreed throws an error naming it. */
export declare function readConfig(value: unknown): CatalogPickerConfig;

/** Opens a window of the page, drawn inside the element. */
export declare function mount(element: HTMLElement, props: CatalogPickerProps): MountedCatalogPicker;
