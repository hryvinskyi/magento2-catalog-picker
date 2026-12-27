/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/**
 * What a person does in the windows, from the press to what the page is given. The rules behind each step have their
 * own tests beside the domain; here each flow is taken once.
 */
import assert from 'node:assert/strict';
import { afterEach, beforeEach, mock, test } from 'node:test';
import { fireEvent, screen, waitFor, within } from '@testing-library/preact';
import { drawHostPage } from '../test/host-page.tsx';
import { openOver, sampleCatalogue, type OpenedWindow, type SampleCatalogue, type WindowOptions } from '../test/sample-catalogue.ts';
import { mount, readConfig } from './main.tsx';

let opened: OpenedWindow | null = null;
const faults = mock.method(console, 'error', () => {});

beforeEach(() => faults.mock.resetCalls());

afterEach(() => {
    opened?.mounted.close();
    opened?.element.remove();
    opened = null;
});

function open(options: WindowOptions, catalogue: SampleCatalogue = sampleCatalogue()): OpenedWindow['told'] {
    opened = openOver(catalogue, { mount, readConfig }, options);

    return opened.told;
}

const button = (name: string | RegExp): HTMLElement => screen.getByRole('button', { name });
const row = (name: string): Promise<HTMLElement> => screen.findByRole('button', { name: `Pick ${name}` });
const treeRow = (name: string): Promise<HTMLElement> => screen.findByRole('treeitem', { name });
const press = (key: string): boolean => fireEvent.keyDown(document.activeElement ?? assert.fail(), { key });
const side = (): HTMLElement => screen.getByRole('complementary', { name: 'Picked' });
const search = (text: string): boolean => fireEvent.input(screen.getByRole('searchbox'), { target: { value: text } });
const hasKeyboard = (element: () => HTMLElement, what: string): Promise<void> =>
    waitFor(() => assert.ok(document.activeElement === element(), what));

/** The names in the side, from the first pick to the last. */
const picked = (): readonly string[] =>
    screen.queryAllByRole('button', { name: /^Remove / }).map((one) => (one.getAttribute('aria-label') ?? '').replace('Remove ', ''));

/** Every glyph is one the page printed, and every text one PHP knows. */
function assertDrawnWhole(): void {
    const empty = [...document.querySelectorAll('svg:not(:has(path))')];
    assert.deepEqual(empty.map((icon) => icon.parentElement?.outerHTML), []);
    assert.deepEqual(faults.mock.calls.map((call) => String(call.arguments[0])), []);
}

test('the chosen products stand in the window, the arrows and Enter pick more, and the page is given them in that order', async () => {
    const told = open({ window: 'products', chosen: [5, 1], note: 'Each becomes a card.' });

    const backpack = await row('Backpack');
    assert.deepEqual(picked(), ['Weekender', 'Backpack']);
    assert.equal(backpack.getAttribute('aria-pressed'), 'true');
    assert.match(backpack.textContent, /^2/);
    assert.match((await row('Belt')).textContent, /BT-2.*Disabled.*\$10\.00/);
    assert.match((await row('Crossbody')).textContent, /Not visible individually/);
    assert.ok(screen.getByText('2 picked. Each becomes a card.'));

    screen.getByRole('searchbox').focus();
    press('ArrowDown');
    await hasKeyboard(() => backpack, 'down from the search is the first row');
    press('ArrowDown');
    press('Enter');
    assert.deepEqual(picked(), ['Weekender', 'Backpack', 'Belt']);
    assert.match(side().textContent, /Belt.*Disabled/);
    assertDrawnWhole();

    fireEvent.click(button('Use these 3'));
    assert.deepEqual(told.used[0]?.map(({ id, isEnabled }) => [id, isEnabled]), [[5, true], [1, true], [2, false]]);
    assert.equal(told.closed, 0);
});

test('Cancel tells the page only that the person left, whatever was picked, moved and removed', async () => {
    const chosen = [5, 1];
    const told = open({ window: 'products', chosen });

    fireEvent.click(await row('Tote'));
    fireEvent.click(button('Remove Weekender'));
    fireEvent.keyDown(button('Move Tote'), { key: 'Home' });
    assert.deepEqual(picked(), ['Tote', 'Backpack']);
    fireEvent.click(button('Cancel'));

    assert.deepEqual(told, { used: [], closed: 1 });
    assert.deepEqual(chosen, [5, 1]);
});

test('a pick is moved by the arrows on its handle, which keeps the keyboard, and its new place is said and counted', async () => {
    open({ window: 'products', chosen: [5, 1, 4] });
    await row('Backpack');

    button('Move Weekender').focus();
    press('ArrowDown');

    assert.deepEqual(picked(), ['Backpack', 'Weekender', 'Tote']);
    await hasKeyboard(() => button('Move Weekender'), 'the handle that was moved');
    assert.ok(within(side()).getByText('Weekender is now 2 of 3'));
    assert.match((await row('Backpack')).textContent, /^1/);
});

test('a pick is dragged by its handle to the place it is let go at', async (t) => {
    const HEIGHT = 40;
    t.mock.method(HTMLElement.prototype, 'getBoundingClientRect', function rect(this: HTMLElement) {
        return new DOMRect(0, [...(this.parentElement?.children ?? [])].indexOf(this) * HEIGHT, 200, HEIGHT);
    });
    open({ window: 'products', chosen: [5, 1, 4] });
    await row('Backpack');

    fireEvent.pointerDown(button('Move Weekender'), { button: 0, clientY: 20 });
    fireEvent.pointerMove(document, { clientY: 110 });
    await waitFor(() => assert.deepEqual(picked(), ['Backpack', 'Tote', 'Weekender']));
    fireEvent.pointerUp(document);
    fireEvent.pointerMove(document, { clientY: 0 });

    assert.deepEqual(picked(), ['Backpack', 'Tote', 'Weekender'], 'let go, it stays');
});

test('removing a pick hands the keyboard to the next one, and to the one before it at the end', async () => {
    open({ window: 'products', chosen: [5, 1, 4] });
    await row('Backpack');
    const remove = (name: string): void => {
        button(`Remove ${name}`).focus();
        fireEvent.click(button(`Remove ${name}`));
    };

    remove('Backpack');
    await hasKeyboard(() => button('Remove Tote'), 'the next one');
    remove('Tote');
    await hasKeyboard(() => button('Remove Weekender'), 'the one before it');
    remove('Weekender');
    assert.ok(within(side()).getByText('What you pick stands here, in the order you pick it.'));
    assert.ok(screen.getByText('Nothing picked'));
    assert.ok(button('Use this product').hasAttribute('disabled'));
});

test('where one can be picked, another takes its place, and the foot names it', async () => {
    const told = open({ window: 'products', chosen: [1, 5], single: true });

    await row('Backpack');
    assert.equal(screen.getAllByText('Backpack').length, 2, 'its row, and the foot: the first of what was chosen');
    assert.equal(screen.queryByRole('complementary'), null);
    fireEvent.click(await row('Tote'));
    assert.equal((await row('Backpack')).getAttribute('aria-pressed'), 'false');
    fireEvent.click(button('Use this product'));

    assert.deepEqual(told.used[0]?.map(({ id }) => id), [4]);
});

test('a search asks the server from its first page, more of it stands on the next one, and a page with dialogs is no hindrance', async (t) => {
    t.after(drawHostPage());
    const catalogue = sampleCatalogue();
    open({ window: 'products' }, catalogue);
    await row('Tote');
    assert.ok(screen.getByRole('dialog', { name: 'Choose for the shelf' }));
    assert.ok(side());
    const asked = (): readonly (string | null)[] =>
        ['storeId', 'text', 'page'].map((name) => catalogue.requests.at(-1)?.searchParams.get(name) ?? null);

    fireEvent.click(button('Next page'));
    await row('Weekender');
    assert.deepEqual(asked(), ['3', '', '2']);
    search('bt-2');
    await waitFor(() => assert.equal(screen.queryByRole('button', { name: 'Pick Weekender' }), null));
    await row('Belt');
    assert.deepEqual(asked(), ['3', 'bt-2', '1']);

    search('nothing like it');
    assert.ok(await screen.findByText('No product matches “nothing like it”'));
    fireEvent.click(button('Clear the search'));
    await row('Backpack');
    await hasKeyboard(() => screen.getByRole('searchbox'), 'the search that was cleared');
});

test('an answer that comes after a newer search is not shown', async () => {
    const catalogue = sampleCatalogue();
    open({ window: 'products' }, catalogue);
    await row('Backpack');
    let letGo = (): void => assert.fail('nothing is held');
    catalogue.held.set('find', new Promise((resolve) => {
        letGo = resolve;
    }));
    const before = catalogue.requests.length;
    search('belt');
    await waitFor(() => assert.equal(catalogue.requests.length, before + 1));
    catalogue.held.delete('find');
    search('tote');
    await waitFor(() => assert.equal(screen.queryByRole('button', { name: 'Pick Backpack' }), null));
    letGo();
    await new Promise((resolve) => setTimeout(resolve, 20));

    assert.ok(await row('Tote'));
    assert.equal(screen.queryByRole('button', { name: 'Pick Belt' }), null);
});

test('products that did not arrive are asked for again, and the choice is kept through it', async () => {
    const catalogue = sampleCatalogue();
    catalogue.next.set('find', [500, { error: 'error' }]);
    catalogue.next.set('chosen', [500, { error: 'error' }]);
    open({ window: 'products', chosen: [5] }, catalogue);

    assert.ok(await screen.findByText('The products could not be loaded'));
    assert.ok(button('Use this product').hasAttribute('disabled'), 'nothing can be used before the choice is read');
    fireEvent.click(button('Try again'));
    await waitFor(() => assert.deepEqual(picked(), ['Weekender']));
    assert.ok(await screen.findByText('The products could not be loaded'), 'the list is asked for on its own');
    fireEvent.click(button('Try again'));

    await row('Backpack');
    assert.deepEqual(picked(), ['Weekender']);
});

test('a chosen product that is gone from the catalogue is left out, and the person is told', async () => {
    open({ window: 'products', chosen: [5, 77] });

    await row('Backpack');
    assert.deepEqual(picked(), ['Weekender']);
    assert.ok(screen.getByText('1 product chosen before is not in the catalogue any more, so it is left out.'));
});

test('the tree opens at the chosen categories, the arrows walk it, and Enter picks in order', async () => {
    const told = open({ window: 'categories', chosen: [12] });

    assert.equal((await treeRow('Canvas totes')).getAttribute('aria-selected'), 'true');
    assert.match(side().textContent, /Canvas totes.*Bags › Totes/);
    const bags = await treeRow('Bags');
    bags.focus();
    press('ArrowLeft');
    assert.equal(screen.queryByRole('treeitem', { name: 'Totes' }), null, 'the branch is closed');
    press('ArrowDown');
    const gifts = await treeRow('Gifts');
    await hasKeyboard(() => gifts, 'the next one at the top');
    assert.match(gifts.textContent, /Disabled/);
    press('Enter');
    press('ArrowUp');
    press('ArrowRight');
    press('ArrowRight');
    await hasKeyboard(() => screen.getByRole('treeitem', { name: 'Totes' }), 'the first one in the branch');
    press('Enter');
    assertDrawnWhole();
    fireEvent.click(button('Use these 3'));

    assert.deepEqual(told.used, [[
        { id: 12, name: 'Canvas totes', path: ['Bags', 'Totes', 'Canvas totes'], isEnabled: true },
        { id: 20, name: 'Gifts', path: ['Gifts'], isEnabled: false },
        { id: 11, name: 'Totes', path: ['Bags', 'Totes'], isEnabled: true },
    ]]);
});

test('a found category stands with its path, whichever branch it lies in, and Cancel changes nothing', async () => {
    const told = open({ window: 'categories', chosen: [20] });
    await treeRow('Bags');

    search('canvas');
    const found = await treeRow('Canvas totes');
    assert.match(found.textContent, /Bags › Totes/);
    fireEvent.click(found);
    assert.deepEqual(picked(), ['Gifts', 'Canvas totes']);
    search('shoes');
    assert.ok(await screen.findByText('No category matches “shoes”'));
    fireEvent.click(button('Clear the search'));
    fireEvent.click(await screen.findByRole('button', { name: 'Close' }));

    assert.deepEqual(told, { used: [], closed: 1 });
});
