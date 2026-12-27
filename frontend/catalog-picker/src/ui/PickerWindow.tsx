/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/**
 * The window both choices are made in: its head and foot, the list a person picks from, and the picks beside it. The
 * page is given the picks only when the person uses them.
 */
import type { ComponentChildren, JSX } from 'preact';
import { useState } from 'preact/hooks';
import { Button, Dialog, MessageStrip } from '@hryvinskyi/admin-ui';
import type { WindowHost } from '../../../../types/catalog-picker.d.ts';
import type { Entry } from '../domain/entries.ts';
import { PickedSide, type PickedSideProps } from './PickedSide.tsx';
import type { Choice } from './use-choice.ts';
import { useWords } from './words.tsx';

export interface PickerWindowProps<E extends Entry> extends Omit<PickedSideProps<E>, 'choice'> {
    readonly host: Omit<WindowHost, 'chosen' | 'single' | 'storeId'>;
    readonly choice: Choice<E>;
    readonly icon: string;
    /** What the button says when one is picked; translated. */
    readonly useOne: string;
    /** Says how many of the chosen are gone; translated. */
    readonly gone: (count: number) => string;
    readonly onUse: (picks: readonly E[]) => void;
    /** The search and the list. */
    readonly children: ComponentChildren;
}

interface FootTextProps {
    readonly choice: Pick<Choice<Entry>, 'picks' | 'isReady' | 'isSingle'>;
    readonly note: string | undefined;
}

function FootText({ choice, note }: FootTextProps): JSX.Element {
    const { t, tn } = useWords();
    const { picks: [first], picks: { length } } = choice;
    if (first === undefined) {
        return <span class="hcp-foot">{choice.isReady ? t('picked.none') : null}</span>;
    }
    if (choice.isSingle) {
        return (
            <span class="hcp-foot">
                <strong class="hcp-foot__name">{first.name}</strong>
                {note === undefined ? null : <span>{note}</span>}
            </span>
        );
    }
    const count = tn('picked.count', length);

    return <span class="hcp-foot">{note === undefined ? count : t('picked.with-note', count, note)}</span>;
}

export function PickerWindow<E extends Entry>({
    host,
    choice,
    icon,
    useOne,
    gone,
    onUse,
    children,
    ...side
}: PickerWindowProps<E>): JSX.Element {
    const { t, tn } = useWords();
    const { picks } = choice;
    const [isGoneRead, setGoneRead] = useState(false);

    return (
        <Dialog
            title={host.title}
            icon={icon}
            subtitle={host.subtitle}
            onClose={host.onClose}
            returnFocusId={host.returnFocusId}
            bar={choice.gone === 0 || isGoneRead ? undefined : (
                <MessageStrip tone="warning" onDismiss={() => setGoneRead(true)}>{gone(choice.gone)}</MessageStrip>
            )}
            actions={(
                <>
                    <FootText choice={choice} note={host.note} />
                    <Button variant="quiet" onClick={host.onClose}>{t('action.cancel')}</Button>
                    <Button variant="primary" disabled={picks.length === 0} onClick={() => onUse(picks)}>
                        {picks.length > 1 ? tn('action.use', picks.length) : useOne}
                    </Button>
                </>
            )}
        >
            <div class="hcp-body" data-side={choice.isSingle ? undefined : 'true'}>
                <div class="hcp-results">{children}</div>
                {choice.isSingle ? null : <PickedSide choice={choice} {...side} />}
            </div>
        </Dialog>
    );
}
