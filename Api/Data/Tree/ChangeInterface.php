<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Tree;

/**
 * One change of a campaign, tied to a part by its identifier
 *
 * Laid over the regular menu while the campaign is live; a change whose part is no longer in the tree is passed over.
 *
 * @api
 */
interface ChangeInterface
{
    /**
     * Get what the change does: `move` or `set`
     *
     * @return string
     */
    public function getOperation(): string;

    /**
     * Get the identifier of the part the change applies to
     *
     * @return string
     */
    public function getPartId(): string;

    /**
     * Get the change's arguments: where a part moves to, or the fields it sets
     *
     * @return ValuesInterface
     */
    public function getValues(): ValuesInterface;
}
