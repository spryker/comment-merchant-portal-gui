<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\CommentMerchantPortalGui\Communication\Controller;

use ArrayObject;
use Codeception\Stub;
use Codeception\Stub\Expected;
use Codeception\Stub\StubMarshaler;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\CommentRequestTransfer;
use Generated\Shared\Transfer\CommentThreadResponseTransfer;
use Generated\Shared\Transfer\CommentThreadTransfer;
use Generated\Shared\Transfer\CommentTransfer;
use Generated\Shared\Transfer\MerchantTransfer;
use Generated\Shared\Transfer\MerchantUserTransfer;
use Generated\Shared\Transfer\UserTransfer;
use Spryker\Zed\CommentMerchantPortalGui\CommentMerchantPortalGuiDependencyProvider;
use Spryker\Zed\CommentMerchantPortalGui\Communication\Checker\CommentThreadOwnerChecker;
use Spryker\Zed\CommentMerchantPortalGui\Communication\Controller\CommentController;
use Spryker\Zed\CommentMerchantPortalGui\Dependency\Facade\CommentMerchantPortalGuiToCommentFacadeBridge;
use Spryker\Zed\CommentMerchantPortalGui\Dependency\Facade\CommentMerchantPortalGuiToMerchantUserFacadeBridge;
use Spryker\Zed\CommentMerchantPortalGui\Dependency\Facade\CommentMerchantPortalGuiToTranslatorFacadeBridge;
use SprykerTest\Zed\CommentMerchantPortalGui\CommentMerchantPortalGuiCommunicationTester;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group CommentMerchantPortalGui
 * @group Communication
 * @group Controller
 * @group CommentControllerTest
 * Add your own group annotations below this line
 */
class CommentControllerTest extends Unit
{
    protected const string GLOSSARY_KEY_COMMENT_ACCESS_DENIED = 'comment.validation.error.access_denied';

    protected const string MESSAGE = 'message';

    protected const string CSRF_TOKEN = 'csrf-token';

    protected const int ID_USER = 2147483201;

    protected CommentMerchantPortalGuiCommunicationTester $tester;

    public function testCreateActionReturnsAccessDeniedWhenOwnerIsNotProvided(): void
    {
        // Arrange
        $this->setCurrentMerchant($this->tester->haveMerchant());
        $this->setCommentFacadeAddCommentExpectation(Expected::never());

        // Act
        $response = (new CommentController())->createAction($this->createRequest([]));

        // Assert
        $this->assertAccessDeniedResponse($response);
    }

    public function testCreateActionReturnsAccessDeniedWhenMerchantRelationshipBelongsToAnotherMerchant(): void
    {
        // Arrange
        $merchantRelationshipTransfer = $this->tester->haveMerchantRelationshipOfMerchant($this->tester->haveMerchant());
        $this->setCurrentMerchant($this->tester->haveMerchant());
        $this->setCommentFacadeAddCommentExpectation(Expected::never());

        // Act
        $response = (new CommentController())->createAction($this->createRequest($this->createMerchantRelationshipOwnerData($merchantRelationshipTransfer->getIdMerchantRelationshipOrFail())));

        // Assert
        $this->assertAccessDeniedResponse($response);
    }

    public function testCreateActionAddsCommentWhenMerchantRelationshipBelongsToCurrentMerchant(): void
    {
        // Arrange
        $merchantTransfer = $this->tester->haveMerchant();
        $merchantRelationshipTransfer = $this->tester->haveMerchantRelationshipOfMerchant($merchantTransfer);
        $this->setCurrentMerchant($merchantTransfer);
        $this->setCommentFacadeAddCommentExpectation(Expected::once($this->createSuccessfulCommentThreadResponseTransfer()));

        // Act
        $response = (new CommentController())->createAction($this->createRequest($this->createMerchantRelationshipOwnerData($merchantRelationshipTransfer->getIdMerchantRelationshipOrFail())));

        // Assert
        $this->assertSame(Response::HTTP_OK, $response->getStatusCode());
    }

    protected function setCurrentMerchant(MerchantTransfer $merchantTransfer): void
    {
        $this->tester->setDependency(
            CommentMerchantPortalGuiDependencyProvider::FACADE_MERCHANT_USER,
            Stub::make(CommentMerchantPortalGuiToMerchantUserFacadeBridge::class, [
                'getCurrentMerchantUser' => (new MerchantUserTransfer())
                    ->setIdMerchant($merchantTransfer->getIdMerchantOrFail())
                    ->setUser((new UserTransfer())->setIdUser(static::ID_USER)),
            ]),
        );
        $this->tester->setDependency(
            CommentMerchantPortalGuiDependencyProvider::SERVICE_FORM_CSRF_PROVIDER,
            Stub::makeEmpty(CsrfTokenManagerInterface::class, [
                'isTokenValid' => true,
                'getToken' => new CsrfToken(static::CSRF_TOKEN, static::CSRF_TOKEN),
            ]),
        );
        $this->tester->setDependency(
            CommentMerchantPortalGuiDependencyProvider::FACADE_TRANSLATOR,
            Stub::make(CommentMerchantPortalGuiToTranslatorFacadeBridge::class, [
                'trans' => fn (string $id): string => $id,
            ]),
        );
    }

    protected function setCommentFacadeAddCommentExpectation(StubMarshaler $addCommentExpectation): void
    {
        $this->tester->setDependency(
            CommentMerchantPortalGuiDependencyProvider::FACADE_COMMENT,
            Stub::make(CommentMerchantPortalGuiToCommentFacadeBridge::class, [
                'addComment' => $addCommentExpectation,
            ], $this),
        );
    }

    /**
     * @param array<string, mixed> $requestData
     */
    protected function createRequest(array $requestData): Request
    {
        return new Request([], $requestData + [
            '_token' => static::CSRF_TOKEN,
            CommentTransfer::MESSAGE => static::MESSAGE,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function createMerchantRelationshipOwnerData(int $idMerchantRelationship): array
    {
        return [
            CommentRequestTransfer::OWNER_TYPE => CommentThreadOwnerChecker::OWNER_TYPE_MERCHANT_RELATIONSHIP,
            CommentRequestTransfer::OWNER_ID => (string)$idMerchantRelationship,
        ];
    }

    protected function createSuccessfulCommentThreadResponseTransfer(): CommentThreadResponseTransfer
    {
        return (new CommentThreadResponseTransfer())
            ->setIsSuccessful(true)
            ->setCommentThread((new CommentThreadTransfer())->setComments(new ArrayObject([
                (new CommentTransfer())->setMessage(static::MESSAGE),
            ])));
    }

    protected function assertAccessDeniedResponse(Response $response): void
    {
        $this->assertSame(Response::HTTP_BAD_REQUEST, $response->getStatusCode());
        $this->assertStringContainsString(static::GLOSSARY_KEY_COMMENT_ACCESS_DENIED, (string)$response->getContent());
    }
}
