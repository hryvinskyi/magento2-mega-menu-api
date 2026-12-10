<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Magento\Framework\Exception\NoSuchEntityException;

/**
 * What publishing a menu would do to the headers of the shop's store views, answered before it is done
 *
 * A screen that offers publishing must be able to say what it will change before it changes it, and the rule is the
 * engine's: a menu for the header takes the header of every store view it serves, while a menu placed by hand takes
 * none. The answer is what publishing would give the menu, not what it holds now, so a menu never published already
 * names the headers it would take.
 *
 * @api
 */
interface PublishingOutlookInterface
{
    /**
     * Get the store views whose header would show a menu once its draft is published
     *
     * @param int $menuId
     * @return list<int> Store view ids, empty when publishing changes no header
     * @throws NoSuchEntityException When there is no such menu
     */
    public function headersTakenBy(int $menuId): array;
}
