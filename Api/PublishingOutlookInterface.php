<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\MenuInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\VersionInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * What publishing a menu would do to its place in the shop, answered before it is done
 *
 * A screen that offers publishing must be able to say what it will change before it changes it, and the rule is the
 * engine's: a draft for the header takes the header of every store view it names, while a draft placed by hand
 * takes none. The answer names the headers that change hands: a menu never published names every header it would
 * take, a draft placed in one more store view names that one's header, and a menu that lost a header to another
 * menu names the header it would take back.
 *
 * @api
 */
interface PublishingOutlookInterface
{
    /**
     * Get the store views whose header does not show a menu now and would once its draft is published
     *
     * @param int $menuId
     * @return list<int> Store view ids, empty when publishing takes no header
     * @throws NoSuchEntityException When there is no such menu
     */
    public function headersTakenBy(int $menuId): array;

    /**
     * Whether publishing a draft would move its menu: to another place, to other store views, or into a header the
     * menu does not hold
     *
     * @param VersionInterface $live The regular version in effect
     * @param VersionInterface $draft The menu's draft
     * @param MenuInterface $menu The menu as currently stored
     * @return bool
     * @throws \LogicException When the draft is another kind of version, which places nothing
     */
    public function movesMenu(VersionInterface $live, VersionInterface $draft, MenuInterface $menu): bool;
}
