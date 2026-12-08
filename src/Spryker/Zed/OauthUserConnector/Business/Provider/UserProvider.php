<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\OauthUserConnector\Business\Provider;

use Generated\Shared\Transfer\OauthUserTransfer;
use Generated\Shared\Transfer\UserIdentifierTransfer;
use Spryker\Zed\OauthUserConnector\Business\Reader\UserReaderInterface;
use Spryker\Zed\OauthUserConnector\Dependency\Facade\OauthUserConnectorToUserFacadeInterface;
use Spryker\Zed\OauthUserConnector\Dependency\Service\OauthUserConnectorToUtilEncodingServiceInterface;

class UserProvider implements UserProviderInterface
{
    /**
     * @var \Spryker\Zed\OauthUserConnector\Dependency\Facade\OauthUserConnectorToUserFacadeInterface
     */
    protected $userFacade;

    /**
     * @var \Spryker\Zed\OauthUserConnector\Dependency\Service\OauthUserConnectorToUtilEncodingServiceInterface
     */
    protected $utilEncodingService;

    protected UserReaderInterface $userReader;

    public function __construct(
        OauthUserConnectorToUserFacadeInterface $userFacade,
        OauthUserConnectorToUtilEncodingServiceInterface $utilEncodingService,
        UserReaderInterface $userReader,
    ) {
        $this->userFacade = $userFacade;
        $this->utilEncodingService = $utilEncodingService;
        $this->userReader = $userReader;
    }

    public function getOauthUser(OauthUserTransfer $oauthUserTransfer): OauthUserTransfer
    {
        $oauthUserTransfer->setIsSuccess(false);

        if (!$this->userFacade->hasActiveUserByUsername($oauthUserTransfer->getUsernameOrFail())) {
            return $oauthUserTransfer;
        }

        $userTransfer = $this->userReader->findActiveUserByUsername($oauthUserTransfer->getUsernameOrFail());
        if (!$userTransfer) {
            return $oauthUserTransfer;
        }

        $isValidPassword = $this->userFacade->isValidPassword($oauthUserTransfer->getPasswordOrFail(), $userTransfer->getPasswordOrFail());
        if (!$isValidPassword) {
            return $oauthUserTransfer;
        }

        $userIdentifierTransfer = (new UserIdentifierTransfer())->fromArray($userTransfer->toArray(), true);

        return $oauthUserTransfer
            ->setUserIdentifier($this->utilEncodingService->encodeJson($userIdentifierTransfer->toArray()))
            ->setIsSuccess(true);
    }
}
