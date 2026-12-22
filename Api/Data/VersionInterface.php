<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data;

use Hryvinskyi\MegaMenuApi\Api\Data\Menu\MenuPlacementInterface;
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
     * Get how many times the version has been stored: 1 once it was stored, one more on each replacement
     *
     * Only the draft of a menu and its campaigns are ever replaced, so only their count grows: a save of the draft's
     * tree, its Design or its placement counts, and so does placing the menu, which writes the draft's placement too;
     * so does each save of a campaign. A save is made against it: a save that names a count the version no longer
     * holds is refused, because someone else saved it meanwhile. It is not the written menu's revision, which is a
     * hash of what a store view is shown.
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
     * Get the choices made for the whole menu, stored with the tree of a regular version or of the draft
     *
     * @return MenuDesignInterface|null Null for a campaign, which is shown with the Design of the regular version
     *     it changes
     */
    public function getDesign(): ?MenuDesignInterface;

    /**
     * Get where the draft places the menu once it is published, or where a publish set for a time places it
     *
     * A placement saved with the draft waits for publishing, like everything else the draft holds; a draft that
     * stores none places the menu where it is now. A regular version published at a set time keeps the placement of
     * the draft it was made from, and places the menu there when its time comes. Store views the shop no longer has
     * are left out.
     *
     * @return MenuPlacementInterface|null Null for a regular version published at once and for a campaign
     */
    public function getPlacement(): ?MenuPlacementInterface;

    /**
     * Get the placement a scheduled publication still has to apply.
     *
     * On the regular version in effect this takes precedence over the menu's physical placement. Once applied,
     * the menu's own placement governs again, even if it has since changed.
     *
     * @return MenuPlacementInterface|null Null for drafts, campaigns and completed publications
     */
    public function getUnappliedPlacement(): ?MenuPlacementInterface;

    /**
     * Get the changes a campaign lays over the regular menu
     *
     * @return list<ChangeInterface> Empty for a regular version or the draft
     */
    public function getChanges(): array;

    /**
     * Get the instant a regular version went live, or goes live when it was published for a later time
     *
     * @return string|null Null for a draft or a campaign
     */
    public function getLiveFrom(): ?string;

    /**
     * Get the instant a campaign starts
     *
     * @return string|null Null for a regular version, the draft, or a campaign without dates
     */
    public function getStartsAt(): ?string;

    /**
     * Get the instant a campaign ends; that instant is no longer part of it
     *
     * @return string|null Null for a regular version, the draft, or a campaign without dates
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

    /**
     * Get the number of the published version the draft was put back from
     *
     * It is the draft's until its next save: from then on the draft is somebody's work again.
     *
     * @return int|null Null for a draft saved since, and for a regular version or a campaign
     */
    public function getRestoredFrom(): ?int;
}
