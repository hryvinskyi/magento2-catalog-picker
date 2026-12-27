/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/**
 * The categories a person sees, as a tree: Tab reaches one of them, the arrows walk, open and close, and Enter or Space
 * picks. What a search found is the same list without branches, each category with the names above it.
 */
import type { JSX } from 'preact';
import { Badge, Icon } from '@hryvinskyi/admin-ui';
import { afterTreeKey, type CategoryEntry, type TreeRow, type TreeStep } from '../domain/category-tree.ts';
import { placeOf } from '../domain/picks.ts';
import { PickMark } from './PickMark.tsx';
import type { Choice } from './use-choice.ts';
import type { HeldRow } from './use-held-row.ts';
import { useWords } from './words.tsx';

const PATH_SEPARATOR = ' › ';

const PICK_KEYS: ReadonlySet<string> = new Set(['Enter', ' ']);

/** The names above a category; '' for one at the top. */
export const wayTo = ({ path }: CategoryEntry): string => path.slice(0, -1).join(PATH_SEPARATOR);

export interface CategoryRowsProps {
    readonly rows: readonly TreeRow[];
    /** Whether each category is shown with the names above it. */
    readonly withWays: boolean;
    readonly choice: Choice<CategoryEntry>;
    readonly held: HeldRow<HTMLDivElement>;
    readonly onOpen: (id: number, isOpen: boolean) => void;
}

export function CategoryRows({ rows, withWays, choice, held, onOpen }: CategoryRowsProps): JSX.Element {
    const { t } = useWords();
    const steps: Readonly<Record<TreeStep['kind'], (id: number) => void>> = {
        open: (id) => onOpen(id, true),
        close: (id) => onOpen(id, false),
        go: (id) => held.focus(id),
    };
    const onKeyDown = (event: KeyboardEvent, category: CategoryEntry): void => {
        const step = afterTreeKey(rows, category.id, event.key);
        const isPick = PICK_KEYS.has(event.key);
        if (step === null && !isPick) {
            return;
        }
        event.preventDefault();
        if (isPick) {
            choice.pick(category);
        } else if (step !== null) {
            steps[step.kind](step.id);
        }
    };

    return (
        <div ref={held.list} role="tree" class="hcp-list" aria-label={t('categories.list')} aria-multiselectable={!choice.isSingle}>
            {rows.map(({ category, level, isOpen }) => {
                const { id, name } = category;
                const noteId = `hcp-category-${String(id)}`;
                const way = withWays ? wayTo(category) : '';

                return (
                    <div
                        key={id}
                        role="treeitem"
                        class="hcp-row"
                        data-id={id}
                        style={{ '--hcp-level': String(level - 1) }}
                        tabIndex={id === held.heldId ? 0 : -1}
                        aria-label={name}
                        aria-describedby={noteId}
                        aria-level={level}
                        aria-expanded={isOpen ?? undefined}
                        aria-selected={placeOf(choice.picks, id) !== null}
                        onFocus={() => held.hold(id)}
                        onClick={() => choice.pick(category)}
                        onKeyDown={(event) => onKeyDown(event, category)}
                    >
                        {isOpen === null ? <span class="hcp-row__branch" /> : (
                            <button
                                type="button"
                                class="hcp-row__branch"
                                tabIndex={-1}
                                aria-label={t(isOpen ? 'categories.close' : 'categories.open', name)}
                                onClick={(event) => {
                                    event.stopPropagation();
                                    onOpen(id, !isOpen);
                                }}
                            >
                                <Icon name={isOpen ? 'expand_more' : 'chevron_right'} size={20} />
                            </button>
                        )}
                        <PickMark choice={choice} id={id} />
                        <span class="hcp-row__name">{name}</span>
                        <span id={noteId} class="hcp-row__note">
                            {way === '' ? null : <span>{way}</span>}
                            {category.isEnabled ? null : <Badge variant="off">{t('categories.disabled')}</Badge>}
                        </span>
                    </div>
                );
            })}
        </div>
    );
}
