/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/**
 * The messages between the menu's editor and the render of a draft in its preview frame, both ways.
 *
 * The two are documents of their own, often on two origins, so neither can call the other: everything between them is
 * a message posted to the other's window. This module is the one place both sides take the messages from. It names
 * the channel every message carries, the shape of each message in each direction, a builder for each, and a reader
 * for each direction that takes whatever was posted and answers the message it is, or null.
 *
 * A message is read only in the shape its builder writes: on this channel, under a name of its direction, with every
 * field it needs of the type it needs. What is read is built again from those fields, so nothing posted travels on
 * as it arrived. Who may post — which origin, which window — is not this module's to know: each side checks that in
 * its own adapter before it reads.
 *
 * It holds no wording and touches no page: it is plain data, read and written.
 */

/** The channel every message of the preview carries, which tells it from anything else posted to a window. */
export const PREVIEW_CHANNEL = 'hryvinskyi:mega-menu-preview';

/** What became of a kept draft the frame was asked to show. */
export type DrawnOutcome = 'shown' | 'expired' | 'refused';

/** Layout viewport and space for bar items after the header and bar gutters, in CSS pixels. */
export interface BarRoom {
    readonly viewport: number;
    readonly width: number;
}

type Drawing =
    | { readonly outcome: 'shown'; readonly barRoom?: BarRoom }
    | { readonly outcome: Exclude<DrawnOutcome, 'shown'>; readonly barRoom?: never };

/** How the frame behaves: picking parts to edit, or trying the menu as a visitor would. */
export type PreviewMode = 'edit' | 'try';

/** What the frame shows below the width the menu becomes a bar: the drawer closed, open, or one part's own screen. */
export type PhoneScreen =
    | { readonly view: 'closed' | 'drawer' }
    | { readonly view: 'part'; readonly partId: string };

/** A category belongs to a tab of an open submenu only. */
type Submenu =
    | { readonly partId: null; readonly tabCategoryId?: never }
    | { readonly partId: string; readonly tabCategoryId?: number };

/**
 * A figure drawn on the menu. The keys are those a click carries: `data-mm-key` of the bar item and `data-mm-link` of
 * the link inside it; a figure whose link is the bar item itself is the bar item's own.
 */
export interface Figure {
    readonly top: string;
    readonly link: string;
    /** The figure as a person reads it. */
    readonly text: string;
    /** From 0 to 1, how large it is beside the largest of the open submenu; null where no length is drawn. */
    readonly share: number | null;
}

/** The fields of each message the frame posts to the editor, by its name. */
interface FromThePreviewFields {
    /** The frame has started its menu and hears the editor from now on. */
    ready: Readonly<Record<never, never>>;
    /** A person clicked this part of the menu. */
    partClicked: { readonly partId: string };
    /** The frame shows the submenu of this part; null when it shows none. */
    submenuShown: Submenu;
    /** The render left these parts out, because its visit does not meet their rules; the list may be empty. */
    partsHidden: { readonly partIds: readonly string[] };
    /** A person asked to add a block to this column. */
    addBlockAsked: { readonly columnId: string };
    /** What became of the kept draft under this token. */
    drawn: { readonly token: string } & Drawing;
    /** A person picked the bar item with this click key while the frame shows figures. */
    barItemPicked: { readonly key: string };
}

/** The fields of each message the editor posts to the frame, by its name. */
interface ToThePreviewFields {
    /** Show the kept draft under this token. */
    show: { readonly token: string };
    /** Discard any draft still loading or waiting for paint. */
    cancel: Readonly<Record<never, never>>;
    /** Open the submenu of this part; null closes every submenu. */
    open: Submenu;
    /** Outline this part, under this label; null outlines none. */
    outline: { readonly partId: string | null; readonly label: string };
    /** Behave this way. */
    mode: { readonly mode: PreviewMode };
    /** Show this screen of the phone. */
    phone: PhoneScreen;
    /**
     * Show the menu under these figures, with the submenu of the bar item with this click key open; null opens none.
     * It takes the place of the figures before it. From the first one on, only this message decides what is open.
     */
    figures: { readonly open: string | null; readonly entries: readonly Figure[] };
}

export type FromThePreviewType = keyof FromThePreviewFields;
export type ToThePreviewType = keyof ToThePreviewFields;

/** A message the frame posts to the editor; one name, or any of them. */
export type FromThePreview<K extends FromThePreviewType = FromThePreviewType> =
    { [P in K]: { readonly channel: typeof PREVIEW_CHANNEL; readonly type: P } & FromThePreviewFields[P] }[K];

/** A message the editor posts to the frame; one name, or any of them. */
export type ToThePreview<K extends ToThePreviewType = ToThePreviewType> =
    { [P in K]: { readonly channel: typeof PREVIEW_CHANNEL; readonly type: P } & ToThePreviewFields[P] }[K];

const DRAWN_OUTCOMES: readonly DrawnOutcome[] = ['shown', 'expired', 'refused'];
const PREVIEW_MODES: readonly PreviewMode[] = ['edit', 'try'];

export const ready = (): FromThePreview<'ready'> => ({ channel: PREVIEW_CHANNEL, type: 'ready' });

export const partClicked = (partId: string): FromThePreview<'partClicked'> =>
    ({ channel: PREVIEW_CHANNEL, type: 'partClicked', partId });

export const submenuShown = (partId: string | null, tabCategoryId?: number): FromThePreview<'submenuShown'> =>
    ({ channel: PREVIEW_CHANNEL, type: 'submenuShown', ...submenu(partId, tabCategoryId) });

export const partsHidden = (partIds: readonly string[]): FromThePreview<'partsHidden'> =>
    ({ channel: PREVIEW_CHANNEL, type: 'partsHidden', partIds: [...partIds] });

export const addBlockAsked = (columnId: string): FromThePreview<'addBlockAsked'> =>
    ({ channel: PREVIEW_CHANNEL, type: 'addBlockAsked', columnId });

export function drawn(token: string, outcome: DrawnOutcome, barRoom?: BarRoom): FromThePreview<'drawn'> {
    if (outcome === 'shown' && isBarRoom(barRoom)) {
        const { viewport, width } = barRoom;
        return { channel: PREVIEW_CHANNEL, type: 'drawn', token, outcome, barRoom: { viewport, width } };
    }
    return { channel: PREVIEW_CHANNEL, type: 'drawn', token, outcome };
}

export const barItemPicked = (key: string): FromThePreview<'barItemPicked'> =>
    ({ channel: PREVIEW_CHANNEL, type: 'barItemPicked', key });

export const show = (token: string): ToThePreview<'show'> => ({ channel: PREVIEW_CHANNEL, type: 'show', token });

export const cancel = (): ToThePreview<'cancel'> => ({ channel: PREVIEW_CHANNEL, type: 'cancel' });

export const open = (partId: string | null, tabCategoryId?: number): ToThePreview<'open'> =>
    ({ channel: PREVIEW_CHANNEL, type: 'open', ...submenu(partId, tabCategoryId) });

export const outline = (partId: string | null, label: string): ToThePreview<'outline'> =>
    ({ channel: PREVIEW_CHANNEL, type: 'outline', partId, label });

export const mode = (behaviour: PreviewMode): ToThePreview<'mode'> =>
    ({ channel: PREVIEW_CHANNEL, type: 'mode', mode: behaviour });

export const phone = (screen: PhoneScreen): ToThePreview<'phone'> =>
    (screen.view === 'part'
        ? { channel: PREVIEW_CHANNEL, type: 'phone', view: 'part', partId: screen.partId }
        : { channel: PREVIEW_CHANNEL, type: 'phone', view: screen.view });

export const figures = (submenuOf: string | null, entries: readonly Figure[]): ToThePreview<'figures'> => ({
    channel: PREVIEW_CHANNEL,
    type: 'figures',
    open: submenuOf,
    entries: entries.map(({ top, link, text, share }) => ({ top, link, text, share })),
});

type Fields = Readonly<Record<string, unknown>>;

const isRecord = (value: unknown): value is Fields =>
    typeof value === 'object' && value !== null && !Array.isArray(value);

/** An identifier: a text that is not empty; null for anything else. */
const identifier = (value: unknown): string | null => (typeof value === 'string' && value !== '' ? value : null);

/** Whether a field holds an identifier, or null, which names nothing on purpose. */
const isPartOrNone = (value: unknown): value is string | null => value === null || identifier(value) !== null;

const isPositiveSafeInteger = (value: unknown): value is number =>
    typeof value === 'number' && Number.isSafeInteger(value) && value > 0;

const isBarRoom = (value: unknown): value is BarRoom =>
    isRecord(value) && isPositiveSafeInteger(value['viewport']) && isPositiveSafeInteger(value['width']);

function submenu(partId: string | null, tabCategoryId?: number): Submenu {
    if (tabCategoryId === undefined) {
        return { partId };
    }
    if (!partId || !isPositiveSafeInteger(tabCategoryId)) {
        throw new RangeError('A tab needs a part and a positive safe category identifier.');
    }
    return { partId, tabCategoryId };
}

function readSubmenu<T>(fields: Fields, build: (partId: string | null, tabCategoryId?: number) => T): T | null {
    const partId = fields['partId'];
    if (!isPartOrNone(partId)) {
        return null;
    }
    if (!Object.hasOwn(fields, 'tabCategoryId')) {
        return build(partId);
    }
    const category = fields['tabCategoryId'];
    return partId !== null && isPositiveSafeInteger(category) ? build(partId, category) : null;
}

/** A list whose every item the given reader reads; null for anything else. */
function listOf<T>(value: unknown, readOne: (item: unknown) => T | null): readonly T[] | null {
    if (!Array.isArray(value)) {
        return null;
    }
    const listed: readonly unknown[] = value;
    const read: T[] = [];
    for (const item of listed) {
        const one = readOne(item);
        if (one === null) {
            return null;
        }
        read.push(one);
    }

    return read;
}

function readFigure(value: unknown): Figure | null {
    if (!isRecord(value)) {
        return null;
    }
    const top = identifier(value['top']);
    const link = identifier(value['link']);
    const text = value['text'];
    const share = value['share'];

    return top === null || link === null || typeof text !== 'string'
        || !(share === null || (typeof share === 'number' && share >= 0 && share <= 1))
        ? null
        : { top, link, text, share };
}

/** One of the values of a closed list; null for anything else. */
const oneOf = <T extends string>(allowed: readonly T[], value: unknown): T | null =>
    allowed.find((one) => one === value) ?? null;

/** How the fields of each message the frame posts are read, by its name. */
const fromThePreview: { readonly [K in FromThePreviewType]: (fields: Fields) => FromThePreview<K> | null } = {
    ready: () => ready(),
    partClicked: (fields) => {
        const partId = identifier(fields['partId']);

        return partId === null ? null : partClicked(partId);
    },
    submenuShown: (fields) => readSubmenu(fields, submenuShown),
    partsHidden: (fields) => {
        const partIds = listOf(fields['partIds'], identifier);

        return partIds === null ? null : partsHidden(partIds);
    },
    addBlockAsked: (fields) => {
        const columnId = identifier(fields['columnId']);

        return columnId === null ? null : addBlockAsked(columnId);
    },
    drawn: (fields) => {
        const token = identifier(fields['token']);
        const outcome = oneOf(DRAWN_OUTCOMES, fields['outcome']);

        if (token === null || outcome === null) {
            return null;
        }
        if (!Object.hasOwn(fields, 'barRoom')) {
            return drawn(token, outcome);
        }
        const room = fields['barRoom'];
        return outcome === 'shown' && isBarRoom(room) ? drawn(token, outcome, room) : null;
    },
    barItemPicked: (fields) => {
        const key = identifier(fields['key']);

        return key === null ? null : barItemPicked(key);
    },
};

/** How the fields of each message the editor posts are read, by its name. */
const toThePreview: { readonly [K in ToThePreviewType]: (fields: Fields) => ToThePreview<K> | null } = {
    show: (fields) => {
        const token = identifier(fields['token']);

        return token === null ? null : show(token);
    },
    cancel,
    open: (fields) => readSubmenu(fields, open),
    outline: (fields) => {
        const partId = fields['partId'];
        const label = fields['label'];

        return isPartOrNone(partId) && typeof label === 'string' ? outline(partId, label) : null;
    },
    mode: (fields) => {
        const behaviour = oneOf(PREVIEW_MODES, fields['mode']);

        return behaviour === null ? null : mode(behaviour);
    },
    phone: (fields) => {
        const view = fields['view'];
        if (view === 'closed' || view === 'drawer') {
            return phone({ view });
        }
        const partId = identifier(fields['partId']);

        return view === 'part' && partId !== null ? phone({ view, partId }) : null;
    },
    figures: (fields) => {
        const submenuOf = fields['open'];
        const entries = listOf(fields['entries'], readFigure);

        return isPartOrNone(submenuOf) && entries !== null ? figures(submenuOf, entries) : null;
    },
};

/** Whether a name is one of the given readers'. */
const isNameOf = <K extends string>(readers: Readonly<Record<K, unknown>>, name: unknown): name is K =>
    typeof name === 'string' && Object.hasOwn(readers, name);

/** A message on the preview's channel; null for anything else posted. */
const onTheChannel = (posted: unknown): Fields | null =>
    (isRecord(posted) && posted['channel'] === PREVIEW_CHANNEL ? posted : null);

/** What the frame said, read from what was posted to the editor; null when it is no message the frame posts. */
export function readFromThePreview(posted: unknown): FromThePreview | null {
    const message = onTheChannel(posted);
    const type = message?.['type'];

    return message !== null && isNameOf(fromThePreview, type) ? fromThePreview[type](message) : null;
}

/** What the editor said, read from what was posted to the frame; null when it is no message the editor posts. */
export function readToThePreview(posted: unknown): ToThePreview | null {
    const message = onTheChannel(posted);
    const type = message?.['type'];

    return message !== null && isNameOf(toThePreview, type) ? toThePreview[type](message) : null;
}
