<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\OauthUserConnector;

use ArrayObject;
use Codeception\Actor;
use Generated\Shared\Transfer\MessageTransfer;
use Generated\Shared\Transfer\OauthUserResolveRequestTransfer;
use Generated\Shared\Transfer\OauthUserResolveResponseTransfer;
use Generated\Shared\Transfer\OauthUserTransfer;
use Generated\Shared\Transfer\ResourceOwnerTransfer;
use Generated\Shared\Transfer\UserTransfer;
use Spryker\Zed\OauthUserConnector\OauthUserConnectorConfig;
use Spryker\Zed\OauthUserConnector\OauthUserConnectorDependencyProvider;
use Spryker\Zed\OauthUserConnectorExtension\Dependency\Plugin\OauthUserResourceOwnerResolverPluginInterface;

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
 * @method \Spryker\Zed\OauthUserConnector\Business\OauthUserConnectorFacadeInterface getFacade()
 * @method \Spryker\Zed\OauthUserConnector\Business\OauthUserConnectorBusinessFactory getFactory()
 *
 * @SuppressWarnings(\SprykerTest\Zed\OauthUserConnector\PHPMD)
 */
class OauthUserConnectorBusinessTester extends Actor
{
    use _generated\OauthUserConnectorBusinessTesterActions;

    public const string TEST_IDENTITY_PROVIDER = 'sso_backend_api_keycloak';

    public const string TEST_PASSWORD = 'Change123!Sso';

    /**
     * @param list<\Spryker\Zed\OauthUserConnectorExtension\Dependency\Plugin\OauthUserResourceOwnerResolverPluginInterface> $oauthUserResourceOwnerResolverPlugins
     */
    public function haveOauthUserResourceOwnerResolverPlugins(array $oauthUserResourceOwnerResolverPlugins): void
    {
        $this->setDependency(OauthUserConnectorDependencyProvider::PLUGINS_OAUTH_USER_RESOURCE_OWNER_RESOLVER, $oauthUserResourceOwnerResolverPlugins);
    }

    /**
     * The stub answers with `$oauthUserResolveResponseTransfer` and records every request it receives.
     *
     * @param \ArrayObject<int, \Generated\Shared\Transfer\OauthUserResolveRequestTransfer> $receivedRequestTransfers
     */
    public function createOauthUserResourceOwnerResolverPlugin(
        OauthUserResolveResponseTransfer $oauthUserResolveResponseTransfer,
        ArrayObject $receivedRequestTransfers,
        bool $isApplicable = true
    ): OauthUserResourceOwnerResolverPluginInterface {
        return new class ($oauthUserResolveResponseTransfer, $receivedRequestTransfers, $isApplicable) implements OauthUserResourceOwnerResolverPluginInterface {
            /**
             * @param \ArrayObject<int, \Generated\Shared\Transfer\OauthUserResolveRequestTransfer> $receivedRequestTransfers
             */
            public function __construct(
                protected OauthUserResolveResponseTransfer $oauthUserResolveResponseTransfer,
                protected ArrayObject $receivedRequestTransfers,
                protected bool $isApplicable,
            ) {
            }

            public function isApplicable(OauthUserResolveRequestTransfer $oauthUserResolveRequestTransfer): bool
            {
                return $this->isApplicable;
            }

            public function resolveUser(OauthUserResolveRequestTransfer $oauthUserResolveRequestTransfer): OauthUserResolveResponseTransfer
            {
                $this->receivedRequestTransfers->append($oauthUserResolveRequestTransfer);

                return $this->oauthUserResolveResponseTransfer;
            }
        };
    }

    public function createResolvedResponse(UserTransfer $userTransfer): OauthUserResolveResponseTransfer
    {
        return (new OauthUserResolveResponseTransfer())
            ->setIsSuccessful(true)
            ->setUser($userTransfer);
    }

    public function createRestrictedResponse(string $message): OauthUserResolveResponseTransfer
    {
        return (new OauthUserResolveResponseTransfer())
            ->setIsSuccessful(false)
            ->setIsRestricted(true)
            ->addMessage((new MessageTransfer())->setValue($message));
    }

    public function createIdentityProviderOauthUserTransfer(?ResourceOwnerTransfer $resourceOwnerTransfer = null): OauthUserTransfer
    {
        return (new OauthUserTransfer())
            ->setGrantType(OauthUserConnectorConfig::GRANT_TYPE_IDENTITY_PROVIDER)
            ->setResourceOwner($resourceOwnerTransfer ?? $this->createResourceOwnerTransfer());
    }

    public function createResourceOwnerTransfer(): ResourceOwnerTransfer
    {
        return (new ResourceOwnerTransfer())
            ->setProvider(static::TEST_IDENTITY_PROVIDER)
            ->setId('keycloak-user-1')
            ->setEmail('harald.schmidt@example.com');
    }
}
