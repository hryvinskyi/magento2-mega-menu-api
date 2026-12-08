<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Editing;

/**
 * A part worked out for a screen to put into a tree: its kind, its fields and what stands inside it
 *
 * It carries no identifier. An identifier is unique within one tree and is what a display rule and a campaign's
 * change address a part by, so whoever puts the part into a tree mints the identifiers it and its parts get.
 *
 * @api
 */
interface NewPartInterface
{
    /**
     * Get the kind the part is of, as the `k` field of a part names it
     *
     * @return string
     */
    public function getKind(): string;

    /**
     * Get the part's own fields, in the stored form
     *
     * @return array<string,mixed>
     */
    public function getValues(): array;

    /**
     * Get the parts that stand inside it, in order
     *
     * @return list<NewPartInterface>
     */
    public function getParts(): array;
}
