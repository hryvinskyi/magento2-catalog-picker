/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** The page a window is opened over, with dialogs of its own that the design system draws. */
import { render } from '@testing-library/preact';
import { createTranslator, Dialog, KitProvider } from '@hryvinskyi/admin-ui';

const nothing = (): void => undefined;

/** Puts the page into the document, its dialogs open and holding the focus; what comes back takes it out again. */
export function drawHostPage(): () => void {
    const { container, unmount } = render(
        <KitProvider kit={{ locale: 'en_US', translator: createTranslator({ locale: 'en_US', phrases: new Map(), onMissing: nothing }) }}>
            <Dialog title="Leave the page?" alert onClose={nothing} actions={null}>
                <Dialog title="Lose the changes?" alert onClose={nothing} actions={null}>They are not saved.</Dialog>
            </Dialog>
        </KitProvider>,
    );

    return () => {
        unmount();
        container.remove();
    };
}
