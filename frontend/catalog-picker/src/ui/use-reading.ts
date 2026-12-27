/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/**
 * Something a window reads from the server. A new way of reading replaces the one in flight, whose answer is dropped,
 * and what was read last stands until the new answer comes.
 */
import { useEffect, useState } from 'preact/hooks';
import { createLatestRequest, settle, type RequestFailure } from '@hryvinskyi/admin-ui';
import type { Report } from '../application/ports.ts';

export interface Reading<T> {
    /** What was read last; null before the first answer. */
    readonly value: T | null;
    /** Why there is no answer; null while none has failed. */
    readonly failure: RequestFailure | null;
    readonly isBusy: boolean;
    readonly again: () => void;
}

/** @param read Kept the same between drawings; another one is read at once. */
export function useReading<T>(read: (signal: AbortSignal) => Promise<T>, report: Report): Reading<T> {
    const [request] = useState(() => createLatestRequest(report));
    const [attempt, setAttempt] = useState(0);
    const [state, setState] = useState<Omit<Reading<T>, 'again'>>({ value: null, failure: null, isBusy: true });

    useEffect(() => {
        setState(({ value }) => ({ value, failure: null, isBusy: true }));
        void request.run(read).then((outcome) => settle(outcome, {
            done: (value) => setState({ value, failure: null, isBusy: false }),
            failed: (failure) => setState(({ value }) => ({ value, failure, isBusy: false })),
        }));

        return () => request.cancel();
    }, [request, read, attempt]);

    return { ...state, again: () => setAttempt((count) => count + 1) };
}
