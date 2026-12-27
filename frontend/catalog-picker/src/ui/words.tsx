/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** The words of the windows, for every part that draws one. */
import { createContext, type ComponentChildren, type JSX } from 'preact';
import { useContext } from 'preact/hooks';
import type { Translator } from '@hryvinskyi/admin-ui';

const WordsContext = createContext<Translator | null>(null);

export function WordsProvider({ words, children }: { readonly words: Translator; readonly children: ComponentChildren }): JSX.Element {
    return <WordsContext.Provider value={words}>{children}</WordsContext.Provider>;
}

export function useWords(): Translator {
    const words = useContext(WordsContext);
    if (words === null) {
        throw new Error('A part of the catalog picker is drawn outside its WordsProvider');
    }

    return words;
}
