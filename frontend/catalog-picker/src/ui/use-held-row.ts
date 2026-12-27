/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/**
 * The one row of a list that Tab reaches, while the arrows walk the others. It is the row the person was on last, or
 * the first one when that row is not in the list any more.
 */
import type { RefObject } from 'preact';
import { useRef, useState } from 'preact/hooks';

export interface HeldRow<E extends HTMLElement> {
    readonly list: RefObject<E>;
    readonly heldId: number | undefined;
    /** The row was reached by the pointer or by Tab. */
    readonly hold: (id: number) => void;
    /** Takes the keyboard to a row; to the held one when none is named. */
    readonly focus: (id?: number) => void;
}

export function useHeldRow<E extends HTMLElement>(ids: readonly number[]): HeldRow<E> {
    const list = useRef<E>(null);
    const [last, hold] = useState<number | null>(null);
    const heldId = ids.find((id) => id === last) ?? ids[0];

    return {
        list,
        heldId,
        hold,
        focus: (id = heldId) => list.current?.querySelector<HTMLElement>(`[data-id="${String(id)}"]`)?.focus(),
    };
}
