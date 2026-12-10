<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CommentMerchantPortalGui\Communication\Checker;

use Generated\Shared\Transfer\MerchantRelationRequestConditionsTransfer;
use Generated\Shared\Transfer\MerchantRelationRequestCriteriaTransfer;
use Generated\Shared\Transfer\MerchantRelationshipConditionsTransfer;
use Generated\Shared\Transfer\MerchantRelationshipCriteriaTransfer;
use Spryker\Zed\MerchantRelationRequest\Business\MerchantRelationRequestFacadeInterface;
use Spryker\Zed\MerchantRelationship\Business\MerchantRelationshipFacadeInterface;

class CommentThreadOwnerChecker implements CommentThreadOwnerCheckerInterface
{
    public const string OWNER_TYPE_MERCHANT_RELATIONSHIP = 'merchant_relationship';

    public const string OWNER_TYPE_MERCHANT_RELATION_REQUEST = 'merchant_relation_request';

    public function __construct(
        protected ?MerchantRelationshipFacadeInterface $merchantRelationshipFacade,
        protected ?MerchantRelationRequestFacadeInterface $merchantRelationRequestFacade
    ) {
    }

    public function isOwnedByMerchant(string $ownerType, int $ownerId, int $idMerchant): bool
    {
        if ($ownerType === static::OWNER_TYPE_MERCHANT_RELATIONSHIP) {
            return $this->isMerchantRelationshipOwnedByMerchant($ownerId, $idMerchant);
        }

        if ($ownerType === static::OWNER_TYPE_MERCHANT_RELATION_REQUEST) {
            return $this->isMerchantRelationRequestOwnedByMerchant($ownerId, $idMerchant);
        }

        return false;
    }

    protected function isMerchantRelationshipOwnedByMerchant(int $idMerchantRelationship, int $idMerchant): bool
    {
        if ($this->merchantRelationshipFacade === null) {
            return true;
        }

        $merchantRelationshipCriteriaTransfer = (new MerchantRelationshipCriteriaTransfer())
            ->setWithExpanderPlugins(false)
            ->setMerchantRelationshipConditions(
                (new MerchantRelationshipConditionsTransfer())
                    ->addIdMerchantRelationship($idMerchantRelationship)
                    ->addIdMerchant($idMerchant),
            );

        /** @var \Generated\Shared\Transfer\MerchantRelationshipCollectionTransfer $merchantRelationshipCollectionTransfer */
        $merchantRelationshipCollectionTransfer = $this->merchantRelationshipFacade
            ->getMerchantRelationshipCollection(null, $merchantRelationshipCriteriaTransfer);

        return $merchantRelationshipCollectionTransfer->getMerchantRelationships()->count() > 0;
    }

    protected function isMerchantRelationRequestOwnedByMerchant(int $idMerchantRelationRequest, int $idMerchant): bool
    {
        if ($this->merchantRelationRequestFacade === null) {
            return true;
        }

        $merchantRelationRequestCriteriaTransfer = (new MerchantRelationRequestCriteriaTransfer())
            ->setMerchantRelationRequestConditions(
                (new MerchantRelationRequestConditionsTransfer())
                    ->addIdMerchantRelationRequest($idMerchantRelationRequest)
                    ->addIdMerchant($idMerchant),
            );

        return $this->merchantRelationRequestFacade
            ->getMerchantRelationRequestCollection($merchantRelationRequestCriteriaTransfer)
            ->getMerchantRelationRequests()
            ->count() > 0;
    }
}
