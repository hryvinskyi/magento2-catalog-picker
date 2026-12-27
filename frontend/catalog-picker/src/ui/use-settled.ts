/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** A value that changes only when it has stood still for a moment: what is asked about it is asked once, not per key. */
import { useEffect, useState } from 'preact/hooks';

export function useSettled<T>(value: T, delayMs: number): T {
    const [settled, setSettled] = useState(value);
    useEffect(() => {
        if (Object.is(value, settled)) {
            return undefined;
        }
        const timer = setTimeout(() => setSettled(() => value), delayMs);

        return () => clearTimeout(timer);
    }, [value, settled, delayMs]);

    return settled;
}
