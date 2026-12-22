<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Version;

use Hryvinskyi\MegaMenuApi\Api\Data\Tree\ChangeInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Tree\TreeInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\InvalidTreeException;

/**
 * Works out a campaign's own changes from the tree a person edited it as
 *
 * A campaign is edited as the regular menu with its changes laid over it; what is kept is only what differs from the
 * regular menu, so a fix made to the regular menu later reaches the campaign too.
 *
 * @api
 */
interface CampaignChangesInterface
{
    /**
     * Work out the changes that lead from the regular menu to the edited tree
     *
     * @param TreeInterface $regular The regular menu the campaign lies over
     * @param TreeInterface $edited The tree as the person left it
     * @return list<ChangeInterface> In the order they are to be applied: laid over $regular, they give back $edited.
     *     A set for changed fields, a move for a part under another holder or out of its siblings' order, an add for
     *     a new part with the new parts inside it, a remove for a part the edited tree no longer has; a part whose
     *     kind or submenu changed is removed and added again. Empty when the trees are the same
     * @throws InvalidTreeException When no list of changes gives back the edited tree
     */
    public function between(TreeInterface $regular, TreeInterface $edited): array;
}
