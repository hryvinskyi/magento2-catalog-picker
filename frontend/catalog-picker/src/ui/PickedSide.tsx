/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/**
 * The picks beside the list, in their order. A row is moved by its handle, with the pointer or with the arrows, and
 * its new place is said. The keyboard stays with the row that was moved, and after a removal goes to the row that took
 * its place.
 */
import type { ComponentChildren, JSX } from 'preact';
import { useLayoutEffect, useRef, useState } from 'preact/hooks';
import { Icon, useElementId } from '@hryvinskyi/admin-ui';
import type { Entry } from '../domain/entries.ts';
import { placeAfterKey } from '../domain/steps.ts';
import type { Choice } from './use-choice.ts';
import { useRowDrag } from './use-row-drag.ts';
import { useWords } from './words.tsx';

export interface PickedSideProps<E extends Entry> {
    readonly choice: Choice<E>;
    readonly pictureOf: (pick: E) => ComponentChildren;
    /** The line under a name. */
    readonly noteOf: (pick: E) => ComponentChildren;
}

type RowButton = 'move' | 'remove';

export function PickedSide<E extends Entry>({ choice, pictureOf, noteOf }: PickedSideProps<E>): JSX.Element {
    const { picks } = choice;
    const { t, n } = useWords();
    const titleId = useElementId();
    const list = useRef<HTMLOListElement>(null);
    const wanted = useRef<{ readonly button: RowButton; readonly id: number } | null>(null);
    const [said, setSaid] = useState('');

    const move = (pick: E, to: number): void => {
        wanted.current = { button: 'move', id: pick.id };
        choice.move(pick.id, to);
        setSaid(t('picked.place', pick.name, n(to + 1), n(picks.length)));
    };
    const drag = useRowDrag(list, picks.map(({ id }) => id), (id, to) => {
        const dragged = picks.find((pick) => pick.id === id);
        if (dragged !== undefined) {
            move(dragged, to);
        }
    });
    const remove = (pick: E, place: number): void => {
        const heir = picks[place + 1] ?? picks[place - 1];
        wanted.current = heir === undefined ? null : { button: 'remove', id: heir.id };
        setSaid('');
        choice.remove(pick.id);
    };
    const onHandleKey = (event: KeyboardEvent, pick: E, place: number): void => {
        const to = placeAfterKey(place, picks.length, event.key);
        if (to === null) {
            return;
        }
        event.preventDefault();
        if (to !== place) {
            move(pick, to);
        }
    };

    useLayoutEffect(() => {
        const { current } = wanted;
        wanted.current = null;
        if (current !== null) {
            list.current?.querySelector<HTMLElement>(`[data-${current.button}="${String(current.id)}"]`)?.focus();
        }
    }, [picks]);

    return (
        <aside class="hcp-side" aria-labelledby={titleId}>
            <h3 id={titleId} class="hcp-side__title">{t('picked.title')}</h3>
            {picks.length === 0 ? <p class="hcp-side__none">{t('picked.none-text')}</p> : null}
            <ol ref={list} class="hcp-picks">
                {picks.map((pick, place) => (
                    <li key={pick.id} class="hcp-pick" data-dragged={drag.draggedId === pick.id ? 'true' : undefined}>
                        <button
                            type="button"
                            class="hcp-pick__handle"
                            data-move={pick.id}
                            aria-label={t('picked.move', pick.name)}
                            onPointerDown={(event) => drag.start(event, pick.id)}
                            onKeyDown={(event) => onHandleKey(event, pick, place)}
                        >
                            <Icon name="drag_indicator" size={18} />
                        </button>
                        {pictureOf(pick)}
                        <span class="hcp-pick__text">
                            <span class="hcp-pick__name">{pick.name}</span>
                            <span class="hcp-note">{noteOf(pick)}</span>
                        </span>
                        <button
                            type="button"
                            class="hcp-pick__remove"
                            data-remove={pick.id}
                            aria-label={t('picked.remove', pick.name)}
                            onClick={() => remove(pick, place)}
                        >
                            <Icon name="close" size={18} />
                        </button>
                    </li>
                ))}
            </ol>
            <span class="hui-sr-only" role="status">{said}</span>
        </aside>
    );
}
