<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\CommentMerchantPortalGui\Communication\Mapper;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\CommentRequestTransfer;
use Generated\Shared\Transfer\CommentTransfer;
use Generated\Shared\Transfer\UserTransfer;
use Spryker\Zed\CommentMerchantPortalGui\Communication\Checker\CommentThreadOwnerChecker;
use SprykerTest\Zed\CommentMerchantPortalGui\CommentMerchantPortalGuiCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group CommentMerchantPortalGui
 * @group Communication
 * @group Mapper
 * @group CommentRequestMapperTest
 * Add your own group annotations below this line
 */
class CommentRequestMapperTest extends Unit
{
    protected const int ID_CURRENT_USER = 2147483001;

    protected const int ID_OTHER_USER = 2147483002;

    protected const int ID_OTHER_COMMENT = 2147483003;

    protected const int ID_OWNER = 2147483004;

    protected const string UUID = 'a1b2c3d4-0000-5000-8000-000000000001';

    protected const string MESSAGE = 'message';

    protected const string REQUEST_KEY_ID_COMMENT = 'idComment';

    protected CommentMerchantPortalGuiCommunicationTester $tester;

    public function testMapRequestDataToCommentRequestTransferMapsOnlyAllowedFieldsAndTakesAuthorFromSession(): void
    {
        // Arrange
        $requestData = [
            CommentTransfer::MESSAGE => static::MESSAGE,
            CommentTransfer::UUID => static::UUID,
            CommentRequestTransfer::OWNER_ID => (string)static::ID_OWNER,
            CommentRequestTransfer::OWNER_TYPE => CommentThreadOwnerChecker::OWNER_TYPE_MERCHANT_RELATIONSHIP,
            static::REQUEST_KEY_ID_COMMENT => (string)static::ID_OTHER_COMMENT,
            CommentTransfer::FK_USER => (string)static::ID_OTHER_USER,
        ];

        // Act
        $commentRequestTransfer = $this->tester->getFactory()->createCommentRequestMapper()->mapRequestDataToCommentRequestTransfer(
            $requestData,
            (new UserTransfer())->setIdUser(static::ID_CURRENT_USER),
            new CommentRequestTransfer(),
        );

        // Assert
        $commentTransfer = $commentRequestTransfer->getCommentOrFail();
        $this->assertSame(static::ID_OWNER, $commentRequestTransfer->getOwnerId());
        $this->assertSame(CommentThreadOwnerChecker::OWNER_TYPE_MERCHANT_RELATIONSHIP, $commentRequestTransfer->getOwnerType());
        $this->assertSame(static::UUID, $commentTransfer->getUuid());
        $this->assertSame(static::MESSAGE, $commentTransfer->getMessage());
        $this->assertArrayNotHasKey(static::REQUEST_KEY_ID_COMMENT, $commentTransfer->modifiedToArray(true, true));
        $this->assertSame(static::ID_CURRENT_USER, $commentTransfer->getFkUser());
    }
}
