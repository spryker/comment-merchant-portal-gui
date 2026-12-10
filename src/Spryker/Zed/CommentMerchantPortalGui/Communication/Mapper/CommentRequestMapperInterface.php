<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CommentMerchantPortalGui\Communication\Mapper;

use Generated\Shared\Transfer\CommentRequestTransfer;
use Generated\Shared\Transfer\UserTransfer;

interface CommentRequestMapperInterface
{
    /**
     * @param array<string, mixed> $requestData
     */
    public function mapRequestDataToCommentRequestTransfer(
        array $requestData,
        UserTransfer $userTransfer,
        CommentRequestTransfer $commentRequestTransfer
    ): CommentRequestTransfer;
}
