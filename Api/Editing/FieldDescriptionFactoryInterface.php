<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Editing;

use Hryvinskyi\MegaMenuApi\Api\Data\Editing\FieldChoiceInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Editing\FieldConditionInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Editing\FieldDescriptionInterface;
use Hryvinskyi\MegaMenuApi\Api\Tree\Place;

/**
 * Creates the description of one field; there is one method per thing a field may hold, and each only creates
 *
 * A kind describes its fields with these, one call per field, so the description of a field and the check of the
 * same field read alike. Each call also names the section of a part's form the field stands in, so that the sections
 * of a form are the order of the fields themselves rather than a list kept somewhere else, and may end with the
 * condition under which a screen shows the field; without one, the field is always shown.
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
     * @param string $group The section of a part's form it stands in, translated; empty for the first, unnamed one
     * @param int|null $maxLength The most characters it may have; null for a text of any length
     * @param bool $required
     * @param FieldConditionInterface|null $shownWhen When a screen shows it; null for always
     * @param string|null $help Translated help independent of the selection
     * @return FieldDescriptionInterface
     */
    public function text(
        string $name,
        string $label,
        string $group,
        ?int $maxLength = null,
        bool $required = false,
        ?FieldConditionInterface $shownWhen = null,
        ?string $help = null
    ): FieldDescriptionInterface;

    /**
     * Yes or no
     *
     * @param string $name
     * @param string $label Translated
     * @param string $group The section of a part's form it stands in, translated; empty for the first, unnamed one
     * @param FieldConditionInterface|null $shownWhen When a screen shows it; null for always
     * @return FieldDescriptionInterface
     */
    public function flag(
        string $name,
        string $label,
        string $group,
        ?FieldConditionInterface $shownWhen = null
    ): FieldDescriptionInterface;

    /**
     * A whole number
     *
     * @param string $name
     * @param string $label Translated
     * @param string $group The section of a part's form it stands in, translated; empty for the first, unnamed one
     * @param int|null $minimum Null where nothing bounds it below
     * @param int|null $maximum Null where nothing bounds it above
     * @param bool $required
     * @param FieldConditionInterface|null $shownWhen When a screen shows it; null for always
     * @return FieldDescriptionInterface
     */
    public function number(
        string $name,
        string $label,
        string $group,
        ?int $minimum = null,
        ?int $maximum = null,
        bool $required = false,
        ?FieldConditionInterface $shownWhen = null
    ): FieldDescriptionInterface;

    /**
     * One of a list of values
     *
     * @param string $name
     * @param string $label Translated
     * @param string $group The section of a part's form it stands in, translated; empty for the first, unnamed one
     * @param list<FieldChoiceInterface> $choices
     * @param bool $required
     * @param FieldConditionInterface|null $shownWhen When a screen shows it; null for always
     * @return FieldDescriptionInterface
     */
    public function choice(
        string $name,
        string $label,
        string $group,
        array $choices,
        bool $required = false,
        ?FieldConditionInterface $shownWhen = null
    ): FieldDescriptionInterface;

    /**
     * A text per store view code
     *
     * @param string $name
     * @param string $label Translated
     * @param string $group The section of a part's form it stands in, translated; empty for the first, unnamed one
     * @param FieldConditionInterface|null $shownWhen When a screen shows it; null for always
     * @param string|null $fallbackField The reference field whose thing is shown while the title is empty; null when
     *        nothing is
     * @param string|null $help Translated help independent of the selection
     * @return FieldDescriptionInterface
     */
    public function titles(
        string $name,
        string $label,
        string $group,
        ?FieldConditionInterface $shownWhen = null,
        ?string $fallbackField = null,
        ?string $help = null
    ): FieldDescriptionInterface;

    /**
     * A reference to something of the shop
     *
     * @param string $name
     * @param string $label Translated
     * @param string $group The section of a part's form it stands in, translated; empty for the first, unnamed one
     * @param list<string> $kinds The codes of the kinds of reference it accepts
     * @param bool $required
     * @param FieldConditionInterface|null $shownWhen When a screen shows it; null for always
     * @param string|null $help Translated help independent of the selection
     * @return FieldDescriptionInterface
     */
    public function reference(
        string $name,
        string $label,
        string $group,
        array $kinds,
        bool $required = false,
        ?FieldConditionInterface $shownWhen = null,
        ?string $help = null
    ): FieldDescriptionInterface;

    /**
     * A display rule
     *
     * @param string $name
     * @param string $label Translated
     * @param string $group The section of a part's form it stands in, translated; empty for the first, unnamed one
     * @param FieldConditionInterface|null $shownWhen When a screen shows it; null for always
     * @return FieldDescriptionInterface
     */
    public function rule(
        string $name,
        string $label,
        string $group,
        ?FieldConditionInterface $shownWhen = null
    ): FieldDescriptionInterface;

    /**
     * The screens a part is not shown on
     *
     * @param string $name
     * @param string $label Translated
     * @param string $group The section of a part's form it stands in, translated; empty for the first, unnamed one
     * @param FieldConditionInterface|null $shownWhen When a screen shows it; null for always
     * @return FieldDescriptionInterface
     */
    public function screens(
        string $name,
        string $label,
        string $group,
        ?FieldConditionInterface $shownWhen = null
    ): FieldDescriptionInterface;

    /**
     * A width of twelve per screen
     *
     * @param string $name
     * @param string $label Translated
     * @param string $group The section of a part's form it stands in, translated; empty for the first, unnamed one
     * @param FieldConditionInterface|null $shownWhen When a screen shows it; null for always
     * @return FieldDescriptionInterface
     */
    public function widths(
        string $name,
        string $label,
        string $group,
        ?FieldConditionInterface $shownWhen = null
    ): FieldDescriptionInterface;

    /**
     * One object with fields of its own
     *
     * @param string $name
     * @param string $label Translated
     * @param string $group The section of a part's form it stands in, translated; empty for the first, unnamed one
     * @param list<FieldDescriptionInterface> $fields Each standing where the record is, so each names no section
     * @param bool $required
     * @param FieldConditionInterface|null $shownWhen When a screen shows it; null for always
     * @return FieldDescriptionInterface
     */
    public function record(
        string $name,
        string $label,
        string $group,
        array $fields,
        bool $required = false,
        ?FieldConditionInterface $shownWhen = null
    ): FieldDescriptionInterface;

    /**
     * A list of objects, each with fields of its own
     *
     * @param string $name
     * @param string $label Translated
     * @param string $group The section of a part's form it stands in, translated; empty for the first, unnamed one
     * @param list<FieldDescriptionInterface> $fields Each standing where the record is, so each names no section
     * @param string $keyField The field of a record that says which thing it stands for
     * @param FieldConditionInterface|null $shownWhen When a screen shows it; null for always
     * @return FieldDescriptionInterface
     */
    public function records(
        string $name,
        string $label,
        string $group,
        array $fields,
        string $keyField,
        ?FieldConditionInterface $shownWhen = null
    ): FieldDescriptionInterface;

    /**
     * A colour
     *
     * @param string $name
     * @param string $label Translated
     * @param string $group The section of a part's form it stands in, translated; empty for the first, unnamed one
     * @param FieldConditionInterface|null $shownWhen When a screen shows it; null for always
     * @return FieldDescriptionInterface
     */
    public function colour(
        string $name,
        string $label,
        string $group,
        ?FieldConditionInterface $shownWhen = null
    ): FieldDescriptionInterface;

    /**
     * One of the icons a part may show
     *
     * The icons it offers are the shop's own set, so a kind names none of them.
     *
     * @param string $name
     * @param string $label Translated
     * @param string $group The section of a part's form it stands in, translated; empty for the first, unnamed one
     * @param bool $required
     * @param FieldConditionInterface|null $shownWhen When a screen shows it; null for always
     * @return FieldDescriptionInterface
     */
    public function icon(
        string $name,
        string $label,
        string $group,
        bool $required = false,
        ?FieldConditionInterface $shownWhen = null
    ): FieldDescriptionInterface;

    /**
     * A picture below the media folder
     *
     * @param string $name
     * @param string $label Translated
     * @param string $group The section of a part's form it stands in, translated; empty for the first, unnamed one
     * @param bool $required
     * @param FieldConditionInterface|null $shownWhen When a screen shows it; null for always
     * @return FieldDescriptionInterface
     */
    public function picture(
        string $name,
        string $label,
        string $group,
        bool $required = false,
        ?FieldConditionInterface $shownWhen = null
    ): FieldDescriptionInterface;

    /**
     * A picture below the media folder with the size it is shown at, one value a screen edits as one
     *
     * @param string $name
     * @param string $label Translated
     * @param string $group The section of a part's form it stands in, translated; empty for the first, unnamed one
     * @param bool $required
     * @param FieldConditionInterface|null $shownWhen When a screen shows it; null for always
     * @return FieldDescriptionInterface
     */
    public function shownPicture(
        string $name,
        string $label,
        string $group,
        bool $required = false,
        ?FieldConditionInterface $shownWhen = null
    ): FieldDescriptionInterface;

    /**
     * The condition under which a screen shows a field
     *
     * @param list<Place> $places The places the part stands in; empty for any place
     * @param array<string,list<string>> $values Field name → the values it holds, one of which it must
     * @return FieldConditionInterface
     */
    public function condition(array $places = [], array $values = []): FieldConditionInterface;
}
