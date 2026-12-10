<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CommentMerchantPortalGui\Communication\Checker;

interface CommentThreadOwnerCheckerInterface
{
    public function isOwnedByMerchant(string $ownerType, int $ownerId, int $idMerchant): bool;
}
