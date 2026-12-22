<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Preview;

use Hryvinskyi\MegaMenuApi\Api\Data\Version\DraftContentInterface;

/**
 * Drafts on an editor's screen, kept for a short time so that a preview can render them without saving them
 *
 * A screen that edits a menu shows the storefront's render of what is on the screen, not of what was last saved. It
 * hands the draft over once it has been read and checked as a save reads and checks it, and is answered a token; the
 * render then asks for the draft by that token. Nothing is saved, and no version or written menu changes.
 *
 * A kept draft lives for fifteen minutes and is read only for the menu it was kept for: a token that is unknown,
 * that has expired or that was kept for another menu answers nothing, and so does a text that is no token at all.
 * What is kept is the draft's stored form, and it is read again — tree and Design through the engine's own reader —
 * every time it is asked for, so what was posted is never handed on as it was sent. The kept drafts live in the
 * shop's application cache, which no switch in Cache Management turns off; a flush of that cache loses them, and the
 * screen keeps its draft again.
 *
 * A screen that keeps a draft after every pause names the token it holds for the menu; that token is removed, so
 * one person typing holds one kept draft, not one per pause.
 *
 * @api
 */
interface KeptDraftsInterface
{
    /**
     * Keep a draft of a menu for the preview and answer the token it is kept under
     *
     * @param int $menuId
     * @param DraftContentInterface $draft A draft read and checked as a save reads and checks it
     * @param string|null $replacing The token the screen holds for this menu; it is removed when it was kept for the
     *        same menu, and any other text, a token of another menu included, removes nothing
     * @return string The token: 64 lower-case hexadecimal characters, drawn at random
     * @throws \RuntimeException If storage fails, leaving the previous token valid until its original expiry
     */
    public function keep(int $menuId, DraftContentInterface $draft, ?string $replacing = null): string;

    /**
     * Get a kept draft of a menu, read again from what was kept
     *
     * @param string $token
     * @param int $menuId
     * @return DraftContentInterface|null Null when the token is unknown, has expired, was kept for another menu or
     *         is no token, and when what was kept no longer reads
     */
    public function contentOf(string $token, int $menuId): ?DraftContentInterface;
}
