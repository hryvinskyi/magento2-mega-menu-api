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
 * Laid over the regular menu while the campaign is live; a change that finds nothing in the tree to apply to — its
 * part gone, the holder it names gone, a part to add there already — is passed over.
 *
 * @api
 */
interface ChangeInterface
{
    /**
     * Get what the change does: `set`, `move`, `add` or `remove`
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
     * Get the change's arguments: the fields it sets, where a part moves to, or where a part is added and the part
     *
     * @return ValuesInterface
     */
    public function getValues(): ValuesInterface;
}
