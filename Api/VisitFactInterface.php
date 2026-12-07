<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\Visit\VisitInterface;

/**
 * Something a display rule can ask about a visit, such as the customer group or the date
 *
 * An extension point: a module contributes a fact to the pool of visit facts as an item keyed by the fact's code.
 *
 * @api
 */
interface VisitFactInterface
{
    /**
     * Get the fact's code, as a display rule names it
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the fact's name as an admin reads it, translated
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Whether the fact is about the page being viewed
     *
     * A menu with a rule about the page is prepared for each page; one without is prepared once for every page.
     *
     * @return bool
     */
    public function isAboutPage(): bool;

    /**
     * Get the operators a rule may use with the fact
     *
     * @return list<string> Operator codes
     */
    public function getOperators(): array;

    /**
     * Get the fact's values for a visit
     *
     * @param VisitInterface $visit
     * @return list<string>|null Null when the visit does not give this fact; a condition about it is passed over
     */
    public function valuesFor(VisitInterface $visit): ?array;
}
