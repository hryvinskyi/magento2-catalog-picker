/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/** What stands in place of a list while it is not there: the bars of a list on its way, or why it did not come. */
import type { ComponentChildren, JSX } from 'preact';
import { canRetry, CardState, failureText, Skeleton, useKit } from '@hryvinskyi/admin-ui';
import type { Reading } from './use-reading.ts';

const BARS: readonly number[] = [62, 48, 70, 54, 66, 44, 58];

export interface ResultsProps {
    /** Everything the list needs, in the order a failure is told in. */
    readonly readings: readonly Reading<unknown>[];
    /** Translated. */
    readonly loading: string;
    /** Translated. */
    readonly failed: string;
    readonly children: ComponentChildren;
}

export function Results({ readings, loading, failed, children }: ResultsProps): JSX.Element {
    const { translator } = useKit();
    const broken = readings.find(({ failure }) => failure !== null);
    if (broken !== undefined && broken.failure !== null) {
        return (
            <CardState
                kind="failed"
                title={failureText(broken.failure, translator, failed)}
                action={canRetry(broken.failure) ? { onClick: broken.again } : undefined}
            />
        );
    }
    if (readings.some(({ value }) => value === null)) {
        return <Skeleton label={loading} bars={BARS} />;
    }

    return <>{children}</>;
}
