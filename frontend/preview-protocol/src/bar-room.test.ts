/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */
import assert from 'node:assert/strict';
import { it } from 'node:test';
import { drawn, PREVIEW_CHANNEL, readFromThePreview } from './protocol.ts';

const plain = { channel: PREVIEW_CHANNEL, type: 'drawn', token: 'draft', outcome: 'shown' };
const room = { viewport: Number.MAX_SAFE_INTEGER, width: 1 };

it('reports only the viewport and available width when the shown bar can be measured', () => {
    const measured = { ...plain, barRoom: room };
    const supplied = { ...room, extra: true };
    assert.deepEqual(drawn('draft', 'shown', supplied), measured);
    assert.deepEqual(readFromThePreview({ ...plain, barRoom: supplied }), measured);
    assert.deepEqual(drawn('draft', 'shown'), plain);
    assert.deepEqual(drawn('draft', 'shown', { ...room, width: 0 }), plain);
});

const failures: readonly ('expired' | 'refused')[] = ['expired', 'refused'];
for (const outcome of failures) {
    it('omits bar room and rejects a measurement for a draft that was ' + outcome, () => {
        const answer = { ...plain, outcome };
        assert.deepEqual(drawn('draft', outcome, room), answer);
        assert.equal(readFromThePreview({ ...answer, barRoom: room }), null);
    });
}

const invalid: readonly (readonly [string, unknown])[] = [
    ['explicitly undefined room', undefined],
    ['an array carrying dimensions', Object.assign([], room)],
    ['a missing width', { viewport: 768 }],
    ['a zero viewport', { ...room, viewport: 0 }],
    ['a negative width', { ...room, width: -1 }],
    ['a fractional width', { ...room, width: 1.5 }],
    ['an unsafe viewport', { ...room, viewport: Number.MAX_SAFE_INTEGER + 1 }],
    ['numeric text', { ...room, viewport: '768' }],
];

for (const [reason, barRoom] of invalid) {
    it('rejects a bar measurement with ' + reason, () => {
        assert.equal(readFromThePreview({ ...plain, barRoom }), null);
    });
}
