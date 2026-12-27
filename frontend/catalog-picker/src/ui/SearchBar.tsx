/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** The search above a list. Down from it goes into the list. */
import type { JSX } from 'preact';
import { TextInput } from '@hryvinskyi/admin-ui';
import type { Search } from './use-search.ts';

export interface SearchBarProps {
    readonly search: Search;
    /** Translated. */
    readonly label: string;
    readonly onDown: () => void;
}

export function SearchBar({ search, label, onDown }: SearchBarProps): JSX.Element {
    const onKeyDown = (event: KeyboardEvent): void => {
        if (event.key === 'ArrowDown') {
            event.preventDefault();
            onDown();
        }
    };

    return (
        <div class="hcp-toolbar" role="search" onKeyDown={onKeyDown}>
            <TextInput
                id={search.id}
                type="search"
                width="full"
                label={label}
                placeholder={label}
                value={search.text}
                onInput={search.onText}
            />
        </div>
    );
}
