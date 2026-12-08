<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\OauthUserConnector\Business\Provider;

use Generated\Shared\Transfer\OauthUserResolveRequestTransfer;
use Generated\Shared\Transfer\OauthUserResolveResponseTransfer;
use Generated\Shared\Transfer\OauthUserTransfer;
use Generated\Shared\Transfer\ResourceOwnerTransfer;
use Generated\Shared\Transfer\UserIdentifierTransfer;
use Spryker\Shared\Log\LoggerTrait;
use Spryker\Zed\OauthUserConnector\Business\Reader\UserReaderInterface;
use Spryker\Zed\OauthUserConnector\Dependency\Service\OauthUserConnectorToUtilEncodingServiceInterface;
use Spryker\Zed\OauthUserConnectorExtension\Dependency\Plugin\OauthUserResourceOwnerResolverPluginInterface;

class IdentityProviderUserProvider implements IdentityProviderUserProviderInterface
{
    use LoggerTrait;

    /**
     * @param list<\Spryker\Zed\OauthUserConnectorExtension\Dependency\Plugin\OauthUserResourceOwnerResolverPluginInterface> $oauthUserResourceOwnerResolverPlugins
     */
    public function __construct(
        protected array $oauthUserResourceOwnerResolverPlugins,
        protected UserReaderInterface $userReader,
        protected OauthUserConnectorToUtilEncodingServiceInterface $utilEncodingService,
    ) {
    }

    public function getOauthUser(OauthUserTransfer $oauthUserTransfer): OauthUserTransfer
    {
        $oauthUserTransfer->setIsSuccess(false);
        $resourceOwnerTransfer = $oauthUserTransfer->getResourceOwner();

        if ($resourceOwnerTransfer === null) {
            return $oauthUserTransfer;
        }

        $oauthUserResolveRequestTransfer = (new OauthUserResolveRequestTransfer())->setResourceOwner($resourceOwnerTransfer);
        $oauthUserResourceOwnerResolverPlugin = $this->findApplicableResolverPlugin($oauthUserResolveRequestTransfer);

        if ($oauthUserResourceOwnerResolverPlugin === null) {
            $this->getLogger()->warning(sprintf('No OAuth user resolver plugin serves identity provider "%s".', $resourceOwnerTransfer->getProvider()));

            return $oauthUserTransfer;
        }

        $oauthUserResolveResponseTransfer = $oauthUserResourceOwnerResolverPlugin->resolveUser($oauthUserResolveRequestTransfer);
        $resolvedUserTransfer = $oauthUserResolveResponseTransfer->getUser();

        if (!$oauthUserResolveResponseTransfer->getIsSuccessful() || $resolvedUserTransfer === null) {
            $this->logUnresolvedUser($resourceOwnerTransfer, $oauthUserResolveResponseTransfer);

            return $oauthUserTransfer;
        }

        $activeUserTransfer = $this->userReader->findActiveUserByUsername($resolvedUserTransfer->getUsernameOrFail());

        if ($activeUserTransfer === null) {
            $this->getLogger()->warning(sprintf('The user resolved for identity provider "%s" is not active.', $resourceOwnerTransfer->getProvider()));

            return $oauthUserTransfer;
        }

        $userIdentifierTransfer = (new UserIdentifierTransfer())->fromArray($activeUserTransfer->toArray(), true);

        return $oauthUserTransfer
            ->setUserIdentifier($this->utilEncodingService->encodeJson($userIdentifierTransfer->toArray()))
            ->setIsSuccess(true);
    }

    protected function findApplicableResolverPlugin(
        OauthUserResolveRequestTransfer $oauthUserResolveRequestTransfer
    ): ?OauthUserResourceOwnerResolverPluginInterface {
        foreach ($this->oauthUserResourceOwnerResolverPlugins as $oauthUserResourceOwnerResolverPlugin) {
            if ($oauthUserResourceOwnerResolverPlugin->isApplicable($oauthUserResolveRequestTransfer)) {
                return $oauthUserResourceOwnerResolverPlugin;
            }
        }

        return null;
    }

    protected function logUnresolvedUser(
        ResourceOwnerTransfer $resourceOwnerTransfer,
        OauthUserResolveResponseTransfer $oauthUserResolveResponseTransfer
    ): void {
        if (!$oauthUserResolveResponseTransfer->getIsRestricted()) {
            $this->getLogger()->warning(sprintf('No user was resolved for identity provider "%s".', $resourceOwnerTransfer->getProvider()));

            return;
        }

        $messages = [];

        foreach ($oauthUserResolveResponseTransfer->getMessages() as $messageTransfer) {
            $messages[] = (string)$messageTransfer->getValue();
        }

        $this->getLogger()->warning(sprintf(
            'The user resolved for identity provider "%s" is restricted from signing in: %s',
            $resourceOwnerTransfer->getProvider(),
            implode('; ', $messages),
        ));
    }
}
