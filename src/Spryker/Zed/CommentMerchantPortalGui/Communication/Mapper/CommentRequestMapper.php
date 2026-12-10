<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CommentMerchantPortalGui\Communication\Mapper;

use Generated\Shared\Transfer\CommentRequestTransfer;
use Generated\Shared\Transfer\CommentTransfer;
use Generated\Shared\Transfer\UserTransfer;

class CommentRequestMapper implements CommentRequestMapperInterface
{
    protected const string FIELD_MESSAGE = 'message';

    protected const string FIELD_UUID = 'uuid';

    protected const string FIELD_OWNER_ID = 'ownerId';

    protected const string FIELD_OWNER_TYPE = 'ownerType';

    /**
     * @param array<string, mixed> $requestData
     */
    public function mapRequestDataToCommentRequestTransfer(
        array $requestData,
        UserTransfer $userTransfer,
        CommentRequestTransfer $commentRequestTransfer
    ): CommentRequestTransfer {
        $commentTransfer = (new CommentTransfer())
            ->setMessage($this->findStringValue($requestData, static::FIELD_MESSAGE))
            ->setUuid($this->findStringValue($requestData, static::FIELD_UUID))
            ->setUser($userTransfer)
            ->setFkUser($userTransfer->getIdUserOrFail());

        return $commentRequestTransfer
            ->setOwnerId($this->findIntegerValue($requestData, static::FIELD_OWNER_ID))
            ->setOwnerType($this->findStringValue($requestData, static::FIELD_OWNER_TYPE))
            ->setComment($commentTransfer);
    }

    /**
     * @param array<string, mixed> $requestData
     */
    protected function findStringValue(array $requestData, string $field): ?string
    {
        $value = $requestData[$field] ?? null;

        return is_string($value) ? $value : null;
    }

    /**
     * @param array<string, mixed> $requestData
     */
    protected function findIntegerValue(array $requestData, string $field): ?int
    {
        $value = $requestData[$field] ?? null;

        return is_numeric($value) ? (int)$value : null;
    }
}
