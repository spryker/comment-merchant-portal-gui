<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\CommentMerchantPortalGui;

use ArrayObject;
use Codeception\Actor;
use Generated\Shared\Transfer\CompanyBusinessUnitCollectionTransfer;
use Generated\Shared\Transfer\CompanyBusinessUnitTransfer;
use Generated\Shared\Transfer\CompanyTransfer;
use Generated\Shared\Transfer\CompanyUserTransfer;
use Generated\Shared\Transfer\MerchantRelationRequestTransfer;
use Generated\Shared\Transfer\MerchantRelationshipTransfer;
use Generated\Shared\Transfer\MerchantTransfer;

/**
 * Inherited Methods
 *
 * @method void wantToTest($text)
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method void pause()
 * @method \Spryker\Zed\CommentMerchantPortalGui\Communication\CommentMerchantPortalGuiCommunicationFactory getFactory()
 *
 * @SuppressWarnings(PHPMD)
 */
class CommentMerchantPortalGuiCommunicationTester extends Actor
{
    use _generated\CommentMerchantPortalGuiCommunicationTesterActions;

    public function haveMerchantRelationshipOfMerchant(MerchantTransfer $merchantTransfer): MerchantRelationshipTransfer
    {
        $companyTransfer = $this->haveCompany([CompanyTransfer::IS_ACTIVE => true]);
        $ownerCompanyBusinessUnitTransfer = $this->haveCompanyBusinessUnit([
            CompanyBusinessUnitTransfer::FK_COMPANY => $companyTransfer->getIdCompanyOrFail(),
        ]);

        return $this->haveMerchantRelationship([
            MerchantRelationshipTransfer::FK_MERCHANT => $merchantTransfer->getIdMerchantOrFail(),
            MerchantRelationshipTransfer::MERCHANT => $merchantTransfer,
            MerchantRelationshipTransfer::FK_COMPANY_BUSINESS_UNIT => $ownerCompanyBusinessUnitTransfer->getIdCompanyBusinessUnitOrFail(),
            MerchantRelationshipTransfer::OWNER_COMPANY_BUSINESS_UNIT => $ownerCompanyBusinessUnitTransfer,
            MerchantRelationshipTransfer::ASSIGNEE_COMPANY_BUSINESS_UNITS => (new CompanyBusinessUnitCollectionTransfer())
                ->setCompanyBusinessUnits(new ArrayObject([$ownerCompanyBusinessUnitTransfer])),
        ]);
    }

    public function haveMerchantRelationRequestOfMerchant(MerchantTransfer $merchantTransfer): MerchantRelationRequestTransfer
    {
        $companyTransfer = $this->haveCompany([CompanyTransfer::IS_ACTIVE => true]);
        $companyUserTransfer = $this->haveCompanyUser([
            CompanyUserTransfer::CUSTOMER => $this->haveCustomer(),
            CompanyUserTransfer::FK_COMPANY => $companyTransfer->getIdCompanyOrFail(),
        ]);

        return $this->haveMerchantRelationRequest([
            MerchantRelationRequestTransfer::MERCHANT => $merchantTransfer,
            MerchantRelationRequestTransfer::COMPANY_USER => $companyUserTransfer,
            MerchantRelationRequestTransfer::OWNER_COMPANY_BUSINESS_UNIT => $this->haveCompanyBusinessUnit([
                CompanyBusinessUnitTransfer::FK_COMPANY => $companyTransfer->getIdCompanyOrFail(),
            ]),
        ]);
    }
}
