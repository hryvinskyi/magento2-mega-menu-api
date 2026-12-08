<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data;

use Hryvinskyi\MegaMenuApi\Api\Data\Tree\ChangeInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Tree\TreeInterface;

/**
 * One version of a menu: regular, draft or campaign
 *
 * A regular version is numbered, was published and is never edited. The draft is the working copy of the regular
 * menu, at most one per menu. A campaign is a named list of changes laid over the regular menu, with a start and an
 * end. Instants are in UTC, `Y-m-d H:i:s`.
 *
 * @api
 */
interface VersionInterface
{
    /**
     * A published version, numbered, never edited
     */
    public const KIND_REGULAR = 'regular';

    /**
     * The working copy of the regular menu
     */
    public const KIND_DRAFT = 'draft';

    /**
     * A named list of changes laid over the regular menu between a start and an end
     */
    public const KIND_CAMPAIGN = 'campaign';

    /**
     * Get the version's id
     *
     * @return int
     */
    public function getId(): int;

    /**
     * Get the id of the menu the version belongs to
     *
     * @return int
     */
    public function getMenuId(): int;

    /**
     * Get the version's kind: one of the KIND_* constants
     *
     * @return string
     */
    public function getKind(): string;

    /**
     * Get the number of a regular version
     *
     * @return int|null Null for a draft or a campaign
     */
    public function getNumber(): ?int;

    /**
     * Get how many times the version's tree has been stored: 1 once it was stored, one more on each replacement
     *
     * Only the draft of a menu is ever replaced, so only a draft's count grows, and a save of a draft is made
     * against it: a save that names a count the draft no longer holds is refused, because someone else saved it
     * meanwhile. It is not the written menu's revision, which is a hash of what a store view is shown.
     *
     * @return int
     */
    public function getRevision(): int;

    /**
     * Get the version's name
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Get the whole tree of a regular version or of the draft
     *
     * @return TreeInterface|null Null for a campaign, which holds changes instead
     */
    public function getTree(): ?TreeInterface;

    /**
     * Get the changes a campaign lays over the regular menu
     *
     * @return list<ChangeInterface> Empty for a regular version or the draft
     */
    public function getChanges(): array;

    /**
     * Get the instant a regular version went live
     *
     * @return string|null Null for a draft or a campaign
     */
    public function getLiveFrom(): ?string;

    /**
     * Get the instant a campaign starts
     *
     * @return string|null Null for a regular version or the draft
     */
    public function getStartsAt(): ?string;

    /**
     * Get the instant a campaign ends; that instant is no longer part of it
     *
     * @return string|null Null for a regular version or the draft
     */
    public function getEndsAt(): ?string;

    /**
     * Get the instant the version was saved
     *
     * @return string
     */
    public function getSavedAt(): string;

    /**
     * Get who saved the version: an admin's user name, or `console`
     *
     * @return string
     */
    public function getSavedBy(): string;

    /**
     * Get the note saved with the version
     *
     * @return string '' when there is none
     */
    public function getNote(): string;
}
