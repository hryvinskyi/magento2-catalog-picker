/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/**
 * Dragging the rows of a list by their handles. The pointer is followed on the whole document: a row that changes its
 * place is taken out of the page and put back, so its handle cannot keep the pointer to itself.
 */
import type { RefObject } from 'preact';
import { useEffect, useRef, useState } from 'preact/hooks';
import { placeAt } from '../domain/steps.ts';

export interface RowDrag {
    readonly draggedId: number | null;
    readonly start: (event: PointerEvent, id: number) => void;
}

/** @param ids The rows from the first to the last, as the list draws them. */
export function useRowDrag(
    list: RefObject<HTMLElement>,
    ids: readonly number[],
    move: (id: number, to: number) => void,
): RowDrag {
    const [draggedId, setDraggedId] = useState<number | null>(null);
    const latest = useRef({ ids, move });
    latest.current = { ids, move };

    useEffect(() => {
        if (draggedId === null) {
            return undefined;
        }
        const follow = ({ clientY }: PointerEvent): void => {
            const from = latest.current.ids.indexOf(draggedId);
            const middles = [...(list.current?.children ?? [])].map((row) => {
                const { top, height } = row.getBoundingClientRect();

                return top + height / 2;
            });
            const to = placeAt(clientY, middles, from);
            if (from !== -1 && to !== from) {
                latest.current.move(draggedId, to);
            }
        };
        const letGo = (): void => setDraggedId(null);
        const listening = new AbortController();
        const { signal } = listening;
        document.addEventListener('pointermove', follow, { signal });
        document.addEventListener('pointerup', letGo, { signal });
        document.addEventListener('pointercancel', letGo, { signal });

        return () => listening.abort();
    }, [draggedId, list]);

    return {
        draggedId,
        start: (event, id) => {
            if (event.button === 0) {
                setDraggedId(id);
            }
        },
    };
}
