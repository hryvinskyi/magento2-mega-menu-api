/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/**
 * What each side of the preview believes of what was posted to it: a message is read only in the shape its builder
 * writes, on the preview's own channel, and for the direction it travels in. Anything else is no message at all.
 *
 * Every message a builder writes is read back as itself, so the two sides cannot drift apart; a field missing or of
 * another type, another channel, a name the protocol does not have, or a message of the other direction reads as
 * nothing, and what is read is rebuilt from its fields, so nothing posted travels on as it arrived.
 */
import assert from 'node:assert/strict';
import { describe, it } from 'node:test';
import {
    addBlockAsked,
    barItemPicked,
    drawn,
    figures,
    mode,
    open,
    outline,
    partClicked,
    partsHidden,
    phone,
    readFromThePreview,
    readToThePreview,
    ready,
    show,
    submenuShown,
} from './protocol.ts';

/** One message as it arrives, and what the side reading it takes it for; null when it is no message of that side. */
type Reading = readonly [what: string, posted: unknown, read: unknown];

/** A posted message with one field replaced, or taken away when the replacement is undefined. */
function altered(message: object, field: string, value: unknown): Record<string, unknown> {
    const copy: Record<string, unknown> = { ...message };
    if (value === undefined) {
        delete copy[field];
    } else {
        copy[field] = value;
    }

    return copy;
}

const fromThePreview: readonly Reading[] = [
    ['the frame is ready to be told', ready(), ready()],
    ['a part clicked', partClicked('i_bags'), partClicked('i_bags')],
    ['a part clicked, with a field no builder writes, rebuilt without it',
        { ...partClicked('i_bags'), html: '<b>x</b>' }, partClicked('i_bags')],
    ['a part clicked naming no part', altered(partClicked('i_bags'), 'partId', undefined), null],
    ['a part clicked naming an empty part', altered(partClicked('i_bags'), 'partId', ''), null],
    ['the submenu of a part shown', submenuShown('i_sale'), submenuShown('i_sale')],
    ['no submenu shown', submenuShown(null), submenuShown(null)],
    ['a submenu shown of a part that is no identifier', altered(submenuShown('i_sale'), 'partId', 7), null],
    ['the parts the render left out', partsHidden(['i_trade', 'b_sale']), partsHidden(['i_trade', 'b_sale'])],
    ['no part left out', partsHidden([]), partsHidden([])],
    ['parts left out that are no list', altered(partsHidden(['i_trade']), 'partIds', 'i_trade'), null],
    ['parts left out that are not all identifiers', altered(partsHidden(['i_trade']), 'partIds', ['i_trade', 7]), null],
    ['a block asked for in a column', addBlockAsked('c_left'), addBlockAsked('c_left')],
    ['a block asked for in no column', altered(addBlockAsked('c_left'), 'columnId', undefined), null],
    ['a kept draft drawn', drawn('t0k', 'shown'), drawn('t0k', 'shown')],
    ['a kept draft that had expired', drawn('t0k', 'expired'), drawn('t0k', 'expired')],
    ['a kept draft refused', drawn('t0k', 'refused'), drawn('t0k', 'refused')],
    ['a drawing with an outcome the protocol does not have', altered(drawn('t0k', 'shown'), 'outcome', 'gone'), null],
    ['a drawing of no kept draft', altered(drawn('t0k', 'shown'), 'token', undefined), null],
    ['a bar item picked', barItemPicked('women'), barItemPicked('women')],
    ['a bar item picked with an empty key', altered(barItemPicked('women'), 'key', ''), null],
    ['a message of another channel', altered(partClicked('i_bags'), 'channel', 'another:channel'), null],
    ['a message saying what the protocol never says', altered(partClicked('i_bags'), 'type', 'treeChanged'), null],
    ['a message the editor sends to the frame', show('t0k'), null],
    ['a message that is no object', 'partClicked', null],
    ['a list carrying the fields of a message', Object.assign([], ready()), null],
];

const BAR_FIGURE = { top: 'women', link: 'women', text: '1,204', share: null } as const;
const LINK_FIGURE = { top: 'women', link: 'bags@4', text: '37', share: 1 } as const;

const toThePreview: readonly Reading[] = [
    ['a kept draft to show', show('t0k'), show('t0k')],
    ['a kept draft to show with no token', altered(show('t0k'), 'token', ''), null],
    ['the submenu of a part to open', open('i_bags'), open('i_bags')],
    ['every submenu to close', open(null), open(null)],
    ['a submenu to open of a part that is no identifier', altered(open('i_bags'), 'partId', ['i_bags']), null],
    ['a part to outline, with its label', outline('i_bags', 'Item'), outline('i_bags', 'Item')],
    ['no part to outline', outline(null, ''), outline(null, '')],
    ['an outline without its label', altered(outline('i_bags', 'Item'), 'label', undefined), null],
    ['the frame to be edited in', mode('edit'), mode('edit')],
    ['the frame to be tried', mode('try'), mode('try')],
    ['a way of behaving the protocol does not have', altered(mode('edit'), 'mode', 'view'), null],
    ['the phone’s drawer closed', phone({ view: 'closed' }), phone({ view: 'closed' })],
    ['the phone’s drawer open', phone({ view: 'drawer' }), phone({ view: 'drawer' })],
    ['a part’s own screen on the phone', phone({ view: 'part', partId: 'i_bags' }), phone({ view: 'part', partId: 'i_bags' })],
    ['a part’s own screen naming no part', altered(phone({ view: 'part', partId: 'i_bags' }), 'partId', undefined), null],
    ['a phone screen the protocol does not have', altered(phone({ view: 'closed' }), 'view', 'tablet'), null],
    ['figures over an open submenu', figures('women', [BAR_FIGURE, LINK_FIGURE]), figures('women', [BAR_FIGURE, LINK_FIGURE])],
    ['no figures and no submenu', figures(null, []), figures(null, [])],
    ['figures with a field no builder writes, rebuilt without it',
        altered(figures(null, []), 'entries', [{ ...LINK_FIGURE, html: '<b>x</b>' }]), figures(null, [LINK_FIGURE])],
    ['figures over a submenu named by no text', altered(figures('women', []), 'open', 7), null],
    ['figures over a submenu named by an empty text', altered(figures('women', []), 'open', ''), null],
    ['figures that are no list', altered(figures(null, []), 'entries', { 0: LINK_FIGURE }), null],
    ...([
        ['of no bar item', { top: '' }], ['of no link', { link: undefined }], ['without a text', { text: 37 }],
        ['with a share below nothing', { share: -0.1 }], ['with a share above everything', { share: 1.1 }],
        ['with a share that is no number', { share: Number.NaN }],
    ] as const).map(([what, field]): Reading => [
        `a figure ${what}`,
        altered(figures(null, []), 'entries', [LINK_FIGURE, { ...LINK_FIGURE, ...field }]),
        null,
    ]),
    ['a message of another channel', altered(show('t0k'), 'channel', 'another:channel'), null],
    ['a message the frame sends to the editor', partClicked('i_bags'), null],
];

describe('a message read by the editor, as the frame posts it', () => {
    for (const [what, posted, read] of fromThePreview) {
        it(`${read === null ? 'is no message: ' : 'is read as '}${what}`, () => {
            assert.deepEqual(readFromThePreview(posted), read);
        });
    }
});

describe('a message read by the frame, as the editor posts it', () => {
    for (const [what, posted, read] of toThePreview) {
        it(`${read === null ? 'is no message: ' : 'is read as '}${what}`, () => {
            assert.deepEqual(readToThePreview(posted), read);
        });
    }
});
