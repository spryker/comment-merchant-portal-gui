<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\CommentMerchantPortalGui\Communication\Checker;

use Closure;
use Codeception\Attribute\DataProvider;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\MerchantTransfer;
use Spryker\Zed\CommentMerchantPortalGui\CommentMerchantPortalGuiDependencyProvider;
use Spryker\Zed\CommentMerchantPortalGui\Communication\Checker\CommentThreadOwnerChecker;
use SprykerTest\Zed\CommentMerchantPortalGui\CommentMerchantPortalGuiCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group CommentMerchantPortalGui
 * @group Communication
 * @group Checker
 * @group CommentThreadOwnerCheckerTest
 * Add your own group annotations below this line
 */
class CommentThreadOwnerCheckerTest extends Unit
{
    protected const string OWNER_TYPE_UNKNOWN = 'quote';

    protected const int ID_OWNER_NOT_EXISTING = 2147483301;

    protected CommentMerchantPortalGuiCommunicationTester $tester;

    #[DataProvider('isOwnedByMerchantDataProvider')]
    public function testIsOwnedByMerchantReturnsExpectedResult(
        string $ownerType,
        Closure $haveOwnerOfMerchant,
        bool $isCheckedForOwnerMerchant,
        bool $expectedIsOwned
    ): void {
        // Arrange
        $merchantTransfer = $this->tester->haveMerchant();
        $idOwner = $haveOwnerOfMerchant($this->tester, $merchantTransfer);
        $idCheckedMerchant = $isCheckedForOwnerMerchant ? $merchantTransfer->getIdMerchantOrFail() : $this->tester->haveMerchant()->getIdMerchantOrFail();

        // Act
        $isOwned = $this->tester->getFactory()->createCommentThreadOwnerChecker()->isOwnedByMerchant($ownerType, $idOwner, $idCheckedMerchant);

        // Assert
        $this->assertSame($expectedIsOwned, $isOwned);
    }

    #[DataProvider('ownerTypeWithFacadeDependencyDataProvider')]
    public function testIsOwnedByMerchantReturnsTrueWhenFacadeOfOwnerTypeIsNotInstalled(string $ownerType, string $facadeDependency): void
    {
        // Arrange
        $this->tester->setDependency($facadeDependency, null);

        // Act
        $isOwned = $this->tester->getFactory()->createCommentThreadOwnerChecker()->isOwnedByMerchant($ownerType, static::ID_OWNER_NOT_EXISTING, $this->tester->haveMerchant()->getIdMerchantOrFail());

        // Assert
        $this->assertTrue($isOwned);
    }

    /**
     * @return array<string, array<string>>
     */
    public static function ownerTypeWithFacadeDependencyDataProvider(): array
    {
        return [
            'merchant relationship' => [CommentThreadOwnerChecker::OWNER_TYPE_MERCHANT_RELATIONSHIP, CommentMerchantPortalGuiDependencyProvider::FACADE_MERCHANT_RELATIONSHIP],
            'merchant relation request' => [CommentThreadOwnerChecker::OWNER_TYPE_MERCHANT_RELATION_REQUEST, CommentMerchantPortalGuiDependencyProvider::FACADE_MERCHANT_RELATION_REQUEST],
        ];
    }

    /**
     * @return array<string, array<string|\Closure|bool>>
     */
    public static function isOwnedByMerchantDataProvider(): array
    {
        return [
            'merchant relationship of the merchant' => [CommentThreadOwnerChecker::OWNER_TYPE_MERCHANT_RELATIONSHIP, static::createMerchantRelationshipOfMerchant(), true, true],
            'merchant relationship of another merchant' => [CommentThreadOwnerChecker::OWNER_TYPE_MERCHANT_RELATIONSHIP, static::createMerchantRelationshipOfMerchant(), false, false],
            'merchant relation request of the merchant' => [CommentThreadOwnerChecker::OWNER_TYPE_MERCHANT_RELATION_REQUEST, static::createMerchantRelationRequestOfMerchant(), true, true],
            'merchant relation request of another merchant' => [CommentThreadOwnerChecker::OWNER_TYPE_MERCHANT_RELATION_REQUEST, static::createMerchantRelationRequestOfMerchant(), false, false],
            'merchant relationship that does not exist' => [CommentThreadOwnerChecker::OWNER_TYPE_MERCHANT_RELATIONSHIP, static::createNotExistingOwnerId(), true, false],
            'merchant relation request that does not exist' => [CommentThreadOwnerChecker::OWNER_TYPE_MERCHANT_RELATION_REQUEST, static::createNotExistingOwnerId(), true, false],
            'unsupported owner type' => [static::OWNER_TYPE_UNKNOWN, static::createMerchantRelationshipOfMerchant(), true, false],
        ];
    }

    protected static function createMerchantRelationshipOfMerchant(): Closure
    {
        return static fn (CommentMerchantPortalGuiCommunicationTester $tester, MerchantTransfer $merchantTransfer): int => $tester
            ->haveMerchantRelationshipOfMerchant($merchantTransfer)
            ->getIdMerchantRelationshipOrFail();
    }

    protected static function createNotExistingOwnerId(): Closure
    {
        return static fn (): int => static::ID_OWNER_NOT_EXISTING;
    }

    protected static function createMerchantRelationRequestOfMerchant(): Closure
    {
        return static fn (CommentMerchantPortalGuiCommunicationTester $tester, MerchantTransfer $merchantTransfer): int => $tester
            ->haveMerchantRelationRequestOfMerchant($merchantTransfer)
            ->getIdMerchantRelationRequestOrFail();
    }
}
