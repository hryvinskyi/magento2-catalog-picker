/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** The text of a search. Clearing it hands the keyboard back to the field it was typed in. */
import { useState } from 'preact/hooks';
import { useElementId } from '@hryvinskyi/admin-ui';

export interface Search {
    /** The id of the field. */
    readonly id: string;
    readonly text: string;
    readonly onText: (text: string) => void;
    readonly clear: () => void;
}

export function useSearch(): Search {
    const id = useElementId();
    const [text, onText] = useState('');

    return {
        id,
        text,
        onText,
        clear: () => {
            document.getElementById(id)?.focus();
            onText('');
        },
    };
}
