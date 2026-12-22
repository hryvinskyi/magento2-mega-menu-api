/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */
import assert from 'node:assert/strict';
import { it } from 'node:test';
import * as protocol from './protocol.ts';

it('cancels the current draft without a token only in the editor to frame direction', () => {
    const message = { channel: protocol.PREVIEW_CHANNEL, type: 'cancel' };
    assert.deepEqual(protocol.readToThePreview(message), message);
    assert.deepEqual(protocol.cancel(), message);
    assert.equal(protocol.readFromThePreview(message), null);
});
