<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\MenuInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\NewMenuInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\MenuRefusedException;

/**
 * The life of a menu before and beside publishing: create, rename, duplicate, place, delete
 *
 * Every change records the actor and the time on the menu. Creating, renaming and duplicating change nothing a
 * storefront shows: a new menu and a copy are drafts, and no header shows a menu that was never published.
 *
 * @api
 */
interface MenuManagementInterface
{
    /**
     * Create a menu whose draft starts from the chosen seed
     *
     * @param NewMenuInterface $newMenu
     * @param string $actor Who creates it: an admin's user name, or `console`
     * @return MenuInterface
     * @throws MenuRefusedException When the request does not hold; the reason says why
     */
    public function create(NewMenuInterface $newMenu, string $actor): MenuInterface;

    /**
     * Give a menu another name; its identifier stays as it is
     *
     * @param int $menuId
     * @param string $name
     * @param string $actor Who renames it: an admin's user name, or `console`
     * @return MenuInterface
     * @throws MenuRefusedException When the name is empty
     */
    public function rename(int $menuId, string $name, string $actor): MenuInterface;

    /**
     * Copy a menu as a new menu that is placed in no store view
     *
     * The copy's draft is the tree of the source's regular version in effect, or of the source's draft when the
     * source was never published. Campaigns are not copied, also while one of them is running, so the copy's draft
     * is the regular menu and nothing else.
     *
     * @param int $menuId
     * @param string $actor Who copies it: an admin's user name, or `console`
     * @return MenuInterface The copy
     * @throws MenuRefusedException With the reason "identifier taken" when no free identifier could be taken: other
     *     menus took each identifier tried between the moment it was worked out and the moment the copy was stored
     */
    public function duplicate(int $menuId, string $actor): MenuInterface;

    /**
     * Set where a menu is placed and the store views it serves, at once and in its draft
     *
     * A menu that is live takes the header of each store view it now serves at once and gives back the header of
     * each it no longer serves; a menu never published takes no header. The draft's placement is set to the same in
     * the same transaction, so the next publish keeps it rather than applying the one the draft held, and an editor
     * holding the draft from before is told on its next save that the draft has changed.
     *
     * @param int $menuId
     * @param string $place One of MenuInterface's PLACE_* constants
     * @param list<int> $storeIds Store view ids
     * @param string $actor Who places it: an admin's user name, or `console`
     * @return MenuInterface
     * @throws MenuRefusedException When the place or a store view is not one the menu can have
     */
    public function place(int $menuId, string $place, array $storeIds, string $actor): MenuInterface;

    /**
     * Delete a menu with its versions and its schedule; the headers it held show the theme's own menu again
     *
     * @param int $menuId
     * @param string $actor Who deletes it: an admin's user name, or `console`
     * @return void
     */
    public function delete(int $menuId, string $actor): void;
}
