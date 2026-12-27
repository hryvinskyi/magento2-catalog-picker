/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** Choosing categories: a tree that opens at the chosen ones, and a search through all of it. */
import type { JSX } from 'preact';
import { useCallback, useMemo, useState } from 'preact/hooks';
import { Badge, CardState, Icon } from '@hryvinskyi/admin-ui';
import type { CategoriesWindow as Host } from '../../../../types/catalog-picker.d.ts';
import type { CategoryShelf, Report } from '../application/ports.ts';
import { matching, openedTo, rowsOf, type CategoryEntry, type TreeRow } from '../domain/category-tree.ts';
import { CategoryRows, wayTo } from './CategoryRows.tsx';
import { PickerWindow } from './PickerWindow.tsx';
import { Results } from './Results.tsx';
import { SearchBar } from './SearchBar.tsx';
import { useChoice } from './use-choice.ts';
import { useHeldRow } from './use-held-row.ts';
import { useReading } from './use-reading.ts';
import { useSearch } from './use-search.ts';
import { useWords } from './words.tsx';

const NO_CATEGORIES: readonly CategoryEntry[] = [];

const asFound = (category: CategoryEntry): TreeRow => ({ category, level: 1, isOpen: null });

export interface CategoriesWindowProps {
    readonly host: Omit<Host, 'window'>;
    readonly shelf: CategoryShelf;
    readonly report: Report;
}

export function CategoriesWindow({ host, shelf, report }: CategoriesWindowProps): JSX.Element {
    const { t, tn } = useWords();
    const search = useSearch();
    const text = search.text.trim();
    const tree = useReading(useCallback((signal) => shelf.tree(signal), [shelf]), report);
    const categories = tree.value ?? NO_CATEGORIES;
    const choice = useChoice(tree.value, host.chosen, host.single ?? false);

    const [opened, setOpened] = useState<ReadonlySet<number> | null>(null);
    const toChosen = useMemo(() => openedTo(categories, host.chosen), [categories, host.chosen]);
    const open = opened ?? toChosen;
    const setOpen = (id: number, isOpen: boolean): void => {
        const others = [...open].filter((one) => one !== id);
        setOpened(new Set(isOpen ? [...others, id] : others));
    };

    const rows = useMemo(
        () => (text === '' ? rowsOf(categories, open) : matching(categories, text).map(asFound)),
        [categories, open, text],
    );
    const held = useHeldRow<HTMLDivElement>(useMemo(() => rows.map(({ category }) => category.id), [rows]));

    return (
        <PickerWindow
            host={host}
            choice={choice}
            icon="folder"
            useOne={t('categories.use-one')}
            gone={(count) => tn('categories.gone', count)}
            onUse={(picks) => host.onUse(picks.map(({ id, name, path, isEnabled }) => ({ id, name, path, isEnabled })))}
            pictureOf={() => <span class="hcp-thumb" aria-hidden="true"><Icon name="folder" size={20} /></span>}
            noteOf={(category) => (
                <>
                    {category.path.length > 1 ? <span>{wayTo(category)}</span> : null}
                    {category.isEnabled ? null : <Badge variant="off">{t('categories.disabled')}</Badge>}
                </>
            )}
        >
            <SearchBar search={search} label={t('categories.search')} onDown={() => held.focus()} />
            <div class="hcp-scroll">
                <Results readings={[tree]} loading={t('categories.loading')} failed={t('categories.failed')}>
                    {rows.length > 0 ? (
                        <CategoryRows rows={rows} withWays={text !== ''} choice={choice} held={held} onOpen={setOpen} />
                    ) : text === '' ? (
                        <CardState kind="empty" title={t('categories.empty')} text={t('categories.empty-text')} />
                    ) : (
                        <CardState
                            kind="no-match"
                            title={t('categories.none', text)}
                            text={t('categories.none-text')}
                            action={{ label: t('action.clear-search'), onClick: search.clear }}
                        />
                    )}
                </Results>
            </div>
        </PickerWindow>
    );
}
