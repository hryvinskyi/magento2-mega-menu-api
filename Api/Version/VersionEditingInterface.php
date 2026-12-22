<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Version;

use Hryvinskyi\MegaMenuApi\Api\Data\Tree\ChangeInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Tree\TreeInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Version\DraftContentInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\VersionInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\InvalidTreeException;
use Hryvinskyi\MegaMenuApi\Api\Exception\MenuRefusedException;
use Hryvinskyi\MegaMenuApi\Api\Exception\StaleDraftException;
use Magento\Framework\Exception\InputException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Keeps the draft of a menu and its campaigns
 *
 * Publishing a draft is the publishing contract's; this one keeps the draft and the campaigns. Instants are in UTC,
 * `Y-m-d H:i:s`.
 *
 * @api
 */
interface VersionEditingInterface
{
    /**
     * Replace what a menu's draft holds: its tree, its Design and, when the save carries one, its placement
     *
     * A screen that edits one menu reads the draft's revision with its tree and gives it back here, so that of two
     * people editing one menu the second is told rather than overwriting the first. The check and the write happen
     * with the menu's row locked inside one transaction, so two saves of one draft are made one after the other
     * whatever else the shop is doing. Whatever answers nothing to give — the shop's own work, an import, a
     * command — passes no revision and replaces the draft as it stands.
     *
     * A save that changes only the tree hands in the Design the draft holds, read through the versions contract.
     *
     * A placement waits for publishing like everything else the draft holds, except for a menu never published:
     * it has nothing live to protect, so the menu is placed at once, and it takes no header until it is published.
     *
     * @param int $menuId
     * @param DraftContentInterface $draft What the draft is to hold
     * @param string $actor Who saves it: an admin's user name, or `console`
     * @param int|null $revision The revision the caller read the draft at; null to replace it whatever it holds
     * @return VersionInterface The draft, at the revision the next save must name
     * @throws NoSuchEntityException When no menu has that id
     * @throws StaleDraftException When the draft no longer holds the revision given, in which case nothing is stored
     * @throws MenuRefusedException When the placement names a place or a store view the menu cannot have, or the
     *     header with no store view; the refusal carries the value's path and nothing is stored
     */
    public function saveDraft(
        int $menuId,
        DraftContentInterface $draft,
        string $actor,
        ?int $revision = null
    ): VersionInterface;

    /**
     * Save a campaign of a menu, new or in place of an existing one
     *
     * A campaign of a menu that is live reaches the storefront within one run of the every-minute job: the store
     * views the menu serves are written again, so the instant at which the campaign takes over is known. A campaign
     * without dates is kept, and never runs until it is given dates.
     *
     * A screen that edits a campaign reads its revision with it and gives it back here, so that of two people
     * editing one campaign the second is told rather than overwriting the first, as with the draft.
     *
     * @param int $menuId
     * @param string $name 1 to 255 characters once the spaces around it are taken off, which is how it is kept
     * @param list<ChangeInterface> $changes What the campaign lays over the regular menu
     * @param string|null $startsAt The instant it starts; null, with $endsAt null, for a campaign without dates
     * @param string|null $endsAt The instant it ends; that instant is no longer part of it
     * @param string $actor Who saves it: an admin's user name, or `console`
     * @param int|null $versionId An existing campaign to replace; null for a new one
     * @param int|null $revision The revision the caller read the campaign at; null to replace it whatever it holds
     * @param string|null $note What the campaign changes and why, for the list of versions; null keeps the note it
     *     has, '' leaves it without one
     * @return VersionInterface The campaign, at the revision the next save must name
     * @throws InputException When only one of the instants is given, when an instant is not written `Y-m-d H:i:s`,
     *     is a day the calendar has not or a time no clock reaches, when the end is not after the start, or when the
     *     name is not a name a menu may have
     * @throws InvalidTreeException When a change does not read back from its stored form
     * @throws NoSuchEntityException When the menu does not exist, or the campaign to replace is not one of its own
     * @throws StaleDraftException When the campaign no longer holds the revision given; nothing is stored
     */
    public function saveCampaign(
        int $menuId,
        string $name,
        array $changes,
        ?string $startsAt,
        ?string $endsAt,
        string $actor,
        ?int $versionId = null,
        ?int $revision = null,
        ?string $note = null
    ): VersionInterface;

    /**
     * Save only the differences from the base the editor opened.
     *
     * Both the base and the campaign revision are checked under the menu lock before any change is stored.
     *
     * @param int $menuId
     * @param string $name
     * @param TreeInterface $tree The entire edited tree
     * @param string $baseKey From MenuVersionsInterface::campaignBaseKey()
     * @param string|null $startsAt UTC, or null together with the end
     * @param string|null $endsAt UTC, exclusive
     * @param string $actor
     * @param int|null $versionId Null for a new campaign
     * @param int|null $revision Required for a replacement
     * @param string|null $note As in saveCampaign()
     * @return VersionInterface The saved campaign
     * @throws StaleDraftException When the base changed or a replacement lacks the current revision
     * @throws InvalidTreeException When the edited tree cannot be stored as changes
     * @throws NoSuchEntityException When the menu or its campaign cannot be found
     * @throws InputException When the name or dates are invalid
     */
    public function saveCampaignTree(
        int $menuId,
        string $name,
        TreeInterface $tree,
        string $baseKey,
        ?string $startsAt,
        ?string $endsAt,
        string $actor,
        ?int $versionId,
        ?int $revision,
        ?string $note = null
    ): VersionInterface;

    /**
     * Delete a campaign
     *
     * A campaign of a menu that is live leaves the storefront within one run of the every-minute job, whether it was
     * running or still ahead; a campaign that is gone already is left alone.
     *
     * @param int $versionId
     * @return void
     */
    public function deleteCampaign(int $versionId): void;
}
