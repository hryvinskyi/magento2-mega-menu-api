<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Editing;

/**
 * What a field of a part holds, as a screen that edits it needs to know
 *
 * The set is closed: a kind describes every field it has with one of these, and a screen that can edit all of them
 * can edit every kind the shop has, including a kind another module brings. A field of a form nobody has written
 * yet is a field the kind leaves out of its description, and whoever edits the part keeps its value untouched.
 *
 * @api
 */
enum FieldType: string
{
    /** A text, at most as long as the field's own length says */
    case Text = 'text';

    /** Yes or no */
    case Flag = 'flag';

    /** A whole number, within the field's own range */
    case Number = 'number';

    /** One of the values the field offers */
    case Choice = 'choice';

    /** A text per store view code, `*` for the one every other store view reads */
    case Titles = 'titles';

    /** A reference to something of the shop, of one of the kinds the field accepts */
    case Reference = 'reference';

    /** A display rule: nothing, or conditions over what the visit is */
    case Rule = 'rule';

    /**
     * True for each screen the part is not shown on: breakpoint set, then breakpoint, or `phone` in any set for the
     * screen below the width the menu becomes a bar at
     */
    case Screens = 'screens';

    /** A width of twelve per screen: breakpoint set, then breakpoint */
    case Widths = 'widths';

    /** One object with fields of its own, which the field describes */
    case Record = 'record';

    /** A list of objects, each with the fields the field describes, each identified by one of them */
    case RecordList = 'records';

    /** A colour, as `#` and six hexadecimal digits in small letters */
    case Colour = 'colour';

    /**
     * The name of one of the icons the field offers, or of an icon of the set a field `set` beside it names, when the
     * description has one
     */
    case Icon = 'icon';

    /** The path of a picture below the media folder */
    case Picture = 'picture';

    /**
     * A picture below the media folder with the size it is shown at, in pixels: an object of the path under `file`
     * and the width and height under `w` and `h`
     */
    case ShownPicture = 'shownPicture';
}
