<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Editing;

use Hryvinskyi\MegaMenuApi\Api\Data\Editing\FieldChoiceInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Editing\FieldDescriptionInterface;

/**
 * Creates the description of one field; there is one method per thing a field may hold, and each only creates
 *
 * A kind describes its fields with these, one call per field, so the description of a field and the check of the
 * same field read alike.
 *
 * @api
 */
interface FieldDescriptionFactoryInterface
{
    /**
     * One of the values a field offers
     *
     * @param string $value
     * @param string $label Translated
     * @return FieldChoiceInterface
     */
    public function option(string $value, string $label): FieldChoiceInterface;

    /**
     * A text
     *
     * @param string $name
     * @param string $label Translated
     * @param int|null $maxLength The most characters it may have; null for a text of any length
     * @param bool $required
     * @return FieldDescriptionInterface
     */
    public function text(
        string $name,
        string $label,
        ?int $maxLength = null,
        bool $required = false
    ): FieldDescriptionInterface;

    /**
     * Yes or no
     *
     * @param string $name
     * @param string $label Translated
     * @return FieldDescriptionInterface
     */
    public function flag(string $name, string $label): FieldDescriptionInterface;

    /**
     * A whole number
     *
     * @param string $name
     * @param string $label Translated
     * @param int|null $minimum Null where nothing bounds it below
     * @param int|null $maximum Null where nothing bounds it above
     * @param bool $required
     * @return FieldDescriptionInterface
     */
    public function number(
        string $name,
        string $label,
        ?int $minimum = null,
        ?int $maximum = null,
        bool $required = false
    ): FieldDescriptionInterface;

    /**
     * One of a list of values
     *
     * @param string $name
     * @param string $label Translated
     * @param list<FieldChoiceInterface> $choices
     * @param bool $required
     * @return FieldDescriptionInterface
     */
    public function choice(
        string $name,
        string $label,
        array $choices,
        bool $required = false
    ): FieldDescriptionInterface;

    /**
     * A text per store view code
     *
     * @param string $name
     * @param string $label Translated
     * @return FieldDescriptionInterface
     */
    public function titles(string $name, string $label): FieldDescriptionInterface;

    /**
     * A reference to something of the shop
     *
     * @param string $name
     * @param string $label Translated
     * @param list<string> $kinds The codes of the kinds of reference it accepts
     * @param bool $required
     * @return FieldDescriptionInterface
     */
    public function reference(
        string $name,
        string $label,
        array $kinds,
        bool $required = false
    ): FieldDescriptionInterface;

    /**
     * A display rule
     *
     * @param string $name
     * @param string $label Translated
     * @return FieldDescriptionInterface
     */
    public function rule(string $name, string $label): FieldDescriptionInterface;

    /**
     * The screens a part is not shown on
     *
     * @param string $name
     * @param string $label Translated
     * @return FieldDescriptionInterface
     */
    public function screens(string $name, string $label): FieldDescriptionInterface;

    /**
     * A width of twelve per screen
     *
     * @param string $name
     * @param string $label Translated
     * @return FieldDescriptionInterface
     */
    public function widths(string $name, string $label): FieldDescriptionInterface;

    /**
     * One object with fields of its own
     *
     * @param string $name
     * @param string $label Translated
     * @param list<FieldDescriptionInterface> $fields
     * @param bool $required
     * @return FieldDescriptionInterface
     */
    public function record(
        string $name,
        string $label,
        array $fields,
        bool $required = false
    ): FieldDescriptionInterface;

    /**
     * A list of objects, each with fields of its own
     *
     * @param string $name
     * @param string $label Translated
     * @param list<FieldDescriptionInterface> $fields
     * @param string $keyField The field of a record that says which thing it stands for
     * @return FieldDescriptionInterface
     */
    public function records(
        string $name,
        string $label,
        array $fields,
        string $keyField
    ): FieldDescriptionInterface;
}
