<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Editing;

/**
 * One thing of the shop a menu's draft links to — a category, a page — as a screen that edits the draft names it in
 * one store view
 *
 * A part whose title is left empty prints the name of what it links to, so a screen calls the part by that name;
 * it also shows where the link leads and, for a category, how many products its page lists.
 *
 * @api
 */
interface LinkedThingInterface
{
    /**
     * Get the reference that links to it, as a menu's tree holds it
     *
     * @return array<string, string|int> The kind of reference under `k`, and the members that kind reads
     */
    public function getReference(): array;

    /**
     * Get what the store view calls it
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Get the address of its page in the store view
     *
     * @return string|null Null for a thing with no page of its own
     */
    public function getAddress(): ?string;

    /**
     * Get the number of products its page lists in the store view
     *
     * @return int|null Null for a thing that is no category
     */
    public function getProductCount(): ?int;
}
