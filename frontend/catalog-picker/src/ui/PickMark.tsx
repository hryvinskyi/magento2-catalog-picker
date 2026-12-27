/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** The mark at the start of a row: the place of a pick in the order, a check where one can be picked, or an empty ring. */
import type { JSX } from 'preact';
import { Icon } from '@hryvinskyi/admin-ui';
import type { Entry } from '../domain/entries.ts';
import { placeOf } from '../domain/picks.ts';
import type { Choice } from './use-choice.ts';
import { useWords } from './words.tsx';

export interface PickMarkProps {
    readonly choice: Pick<Choice<Entry>, 'picks' | 'isSingle'>;
    readonly id: number;
}

export function PickMark({ choice, id }: PickMarkProps): JSX.Element {
    const { n } = useWords();
    const place = placeOf(choice.picks, id);
    if (place === null) {
        return <span class="hcp-mark" />;
    }

    return (
        <span class="hcp-mark" data-picked="true">
            {choice.isSingle ? <Icon name="check" size={16} /> : n(place)}
        </span>
    );
}
