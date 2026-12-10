<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CommentMerchantPortalGui\Communication\Controller;

use ArrayObject;
use Generated\Shared\Transfer\CommentRequestTransfer;
use Generated\Shared\Transfer\CommentThreadTransfer;
use Generated\Shared\Transfer\CommentTransfer;
use Generated\Shared\Transfer\MessageTransfer;
use Spryker\Zed\Kernel\Communication\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * @method \Spryker\Zed\CommentMerchantPortalGui\Communication\CommentMerchantPortalGuiCommunicationFactory getFactory()
 */
class CommentController extends AbstractController
{
    /**
     * @var string
     */
    protected const CSRF_TOKEN_ID_ADD_COMMENT_FORM = 'add-comment-form';

    /**
     * @var string
     */
    protected const CSRF_TOKEN_ID_UPDATE_COMMENT_FORM = 'update-comment-form';

    /**
     * @var string
     */
    protected const REQUEST_PARAMETER_TOKEN = '_token';

    protected const string GLOSSARY_KEY_COMMENT_ACCESS_DENIED = 'comment.validation.error.access_denied';

    public function createAction(Request $request): JsonResponse
    {
        $tokenValue = (string)$request->get(static::REQUEST_PARAMETER_TOKEN);
        $validationResponseTransfer = $this->getFactory()
            ->createCsrfTokenValidator()
            ->validate(static::CSRF_TOKEN_ID_ADD_COMMENT_FORM, $tokenValue);
        if (!$validationResponseTransfer->getIsSuccessOrFail()) {
            return $this->createErrorJsonResponse($validationResponseTransfer->getErrorMessages());
        }

        $commentRequestTransfer = $this->createCommentRequestTransfer($request);
        if (!$this->isCommentThreadOwnedByCurrentMerchant($commentRequestTransfer)) {
            return $this->createErrorJsonResponse(new ArrayObject([
                (new MessageTransfer())->setValue(static::GLOSSARY_KEY_COMMENT_ACCESS_DENIED),
            ]));
        }

        $commentThreadResponseTransfer = $this->getFactory()
            ->getCommentFacade()
            ->addComment($commentRequestTransfer);

        if (!$commentThreadResponseTransfer->getIsSuccessfulOrFail()) {
            return $this->createErrorJsonResponse($commentThreadResponseTransfer->getMessages());
        }

        $commentTransfer = $this->getLastComment($commentThreadResponseTransfer->getCommentThreadOrFail());

        return $this->jsonResponse([
            'comment' => $commentTransfer->toArray(),
            'csrfToken' => $this->createUpdateCommentFormCsrfToken(),
        ]);
    }

    public function updateAction(Request $request): JsonResponse
    {
        $tokenValue = (string)$request->get(static::REQUEST_PARAMETER_TOKEN);
        $validationResponseTransfer = $this->getFactory()
            ->createCsrfTokenValidator()
            ->validate(static::CSRF_TOKEN_ID_UPDATE_COMMENT_FORM, $tokenValue);
        if (!$validationResponseTransfer->getIsSuccessOrFail()) {
            return $this->createErrorJsonResponse($validationResponseTransfer->getErrorMessages());
        }

        $commentRequestTransfer = $this->createCommentRequestTransfer($request);
        $commentThreadResponseTransfer = $this->getFactory()
            ->getCommentFacade()
            ->updateComment($commentRequestTransfer);

        if (!$commentThreadResponseTransfer->getIsSuccessfulOrFail()) {
            return $this->createErrorJsonResponse($commentThreadResponseTransfer->getMessages());
        }

        /** @var \Generated\Shared\Transfer\CommentTransfer $commentTransfer */
        $commentTransfer = $this->findCommentByUuid(
            $commentThreadResponseTransfer->getCommentThreadOrFail(),
            $commentRequestTransfer->getCommentOrFail()->getUuidOrFail(),
        );

        return $this->jsonResponse([
            'comment' => $commentTransfer->toArray(),
            'csrfToken' => $this->createUpdateCommentFormCsrfToken(),
        ]);
    }

    public function deleteAction(Request $request): JsonResponse
    {
        $tokenValue = (string)$request->get(static::REQUEST_PARAMETER_TOKEN);
        $validationResponseTransfer = $this->getFactory()
            ->createCsrfTokenValidator()
            ->validate(static::CSRF_TOKEN_ID_UPDATE_COMMENT_FORM, $tokenValue);
        if (!$validationResponseTransfer->getIsSuccessOrFail()) {
            return $this->createErrorJsonResponse($validationResponseTransfer->getErrorMessages());
        }

        $commentRequestTransfer = $this->createCommentRequestTransfer($request);
        $commentThreadResponseTransfer = $this->getFactory()
            ->getCommentFacade()
            ->removeComment($commentRequestTransfer);

        if (!$commentThreadResponseTransfer->getIsSuccessfulOrFail()) {
            return $this->createErrorJsonResponse($commentThreadResponseTransfer->getMessages());
        }

        return $this->jsonResponse();
    }

    protected function createCommentRequestTransfer(Request $request): CommentRequestTransfer
    {
        $merchantUserTransfer = $this->getFactory()
            ->getMerchantUserFacade()
            ->getCurrentMerchantUser();

        return $this->getFactory()
            ->createCommentRequestMapper()
            ->mapRequestDataToCommentRequestTransfer(
                $request->request->all(),
                $merchantUserTransfer->getUserOrFail(),
                new CommentRequestTransfer(),
            );
    }

    protected function isCommentThreadOwnedByCurrentMerchant(CommentRequestTransfer $commentRequestTransfer): bool
    {
        if (!$commentRequestTransfer->getOwnerType() || !$commentRequestTransfer->getOwnerId()) {
            return false;
        }

        $idMerchant = $this->getFactory()
            ->getMerchantUserFacade()
            ->getCurrentMerchantUser()
            ->getIdMerchantOrFail();

        return $this->getFactory()
            ->createCommentThreadOwnerChecker()
            ->isOwnedByMerchant($commentRequestTransfer->getOwnerTypeOrFail(), $commentRequestTransfer->getOwnerIdOrFail(), $idMerchant);
    }

    protected function getLastComment(CommentThreadTransfer $commentThreadTransfer): CommentTransfer
    {
        $commentTransfers = $commentThreadTransfer->getComments()->getArrayCopy();
        /** @var \Generated\Shared\Transfer\CommentTransfer $commentTransfer */
        $commentTransfer = end($commentTransfers);

        return $commentTransfer;
    }

    protected function findCommentByUuid(CommentThreadTransfer $commentThreadTransfer, string $commentUuid): ?CommentTransfer
    {
        foreach ($commentThreadTransfer->getComments() as $commentTransfer) {
            if ($commentTransfer->getUuidOrFail() === $commentUuid) {
                return $commentTransfer;
            }
        }

        return null;
    }

    protected function createUpdateCommentFormCsrfToken(): string
    {
        return $this->getFactory()
            ->getCsrfTokenManager()
            ->getToken(static::CSRF_TOKEN_ID_UPDATE_COMMENT_FORM);
    }

    /**
     * @param \ArrayObject<int, \Generated\Shared\Transfer\MessageTransfer> $messageTransfers
     */
    protected function createErrorJsonResponse(ArrayObject $messageTransfers): JsonResponse
    {
        return $this->jsonResponse([
            'messages' => $this->getFactory()
                ->createMessageTranslator()
                ->translateErrorMessages($messageTransfers),
        ], Response::HTTP_BAD_REQUEST);
    }
}
