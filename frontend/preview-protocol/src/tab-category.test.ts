/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */
import assert from 'node:assert/strict';
import { it } from 'node:test';
import { open, PREVIEW_CHANNEL, readFromThePreview, readToThePreview, submenuShown } from './protocol.ts';

for (const [type, build, read, tabCategoryId] of [
    ['open', open, readToThePreview, 1],
    ['submenuShown', submenuShown, readFromThePreview, Number.MAX_SAFE_INTEGER],
] satisfies [string, typeof open | typeof submenuShown, typeof readToThePreview | typeof readFromThePreview, number][]) {
    it(type + ' carries the category only when supplied', () => {
        const plain = { channel: PREVIEW_CHANNEL, type, partId: 'bags' };
        const tabbed = { ...plain, tabCategoryId };
        assert.deepEqual(build('bags', tabCategoryId), tabbed);
        assert.deepEqual(read(tabbed), tabbed);
        assert.deepEqual(build('bags'), plain);
        assert.deepEqual(read(plain), plain);
    });
}

const invalid: readonly (readonly [string, unknown])[] = [
    ['zero', 0],
    ['a fraction', 1.5],
    ['an unsafe integer', Number.MAX_SAFE_INTEGER + 1],
    ['numeric text', '1'],
    ['an explicitly undefined field', undefined],
];

for (const [reason, tabCategoryId] of invalid) {
    it('drops a tab request with ' + reason, () => {
        assert.equal(readToThePreview({ ...open('bags'), tabCategoryId }), null);
    });
}

it('drops a category report for a closed submenu', () => {
    assert.equal(readFromThePreview({ ...submenuShown(null), tabCategoryId: 1 }), null);
});

it('refuses to build a category selection without an open part', () => {
    assert.throws(() => open(null, 1), RangeError);
});

it('refuses to build a report with a negative category', () => {
    assert.throws(() => submenuShown('bags', -1), RangeError);
});
