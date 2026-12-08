<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\OauthUserConnector\Business;

use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\OauthUserConnector\Business\Checker\BackofficeUserOauthScopeAuthorizationChecker;
use Spryker\Zed\OauthUserConnector\Business\Checker\BackofficeUserOauthScopeAuthorizationCheckerInterface;
use Spryker\Zed\OauthUserConnector\Business\Checker\OauthUserScopeAuthorizationChecker;
use Spryker\Zed\OauthUserConnector\Business\Checker\OauthUserScopeAuthorizationCheckerInterface;
use Spryker\Zed\OauthUserConnector\Business\Installer\OauthUserScopeInstaller;
use Spryker\Zed\OauthUserConnector\Business\Installer\OauthUserScopeInstallerInterface;
use Spryker\Zed\OauthUserConnector\Business\Provider\IdentityProviderUserProvider;
use Spryker\Zed\OauthUserConnector\Business\Provider\IdentityProviderUserProviderInterface;
use Spryker\Zed\OauthUserConnector\Business\Provider\ScopeProvider;
use Spryker\Zed\OauthUserConnector\Business\Provider\ScopeProviderInterface;
use Spryker\Zed\OauthUserConnector\Business\Provider\UserProvider;
use Spryker\Zed\OauthUserConnector\Business\Provider\UserProviderInterface;
use Spryker\Zed\OauthUserConnector\Business\Reader\UserReader;
use Spryker\Zed\OauthUserConnector\Business\Reader\UserReaderInterface;
use Spryker\Zed\OauthUserConnector\Dependency\Facade\OauthUserConnectorToOauthFacadeInterface;
use Spryker\Zed\OauthUserConnector\Dependency\Facade\OauthUserConnectorToUserFacadeInterface;
use Spryker\Zed\OauthUserConnector\Dependency\Service\OauthUserConnectorToUtilEncodingServiceInterface;
use Spryker\Zed\OauthUserConnector\OauthUserConnectorDependencyProvider;

/**
 * @method \Spryker\Zed\OauthUserConnector\OauthUserConnectorConfig getConfig()
 */
class OauthUserConnectorBusinessFactory extends AbstractBusinessFactory
{
    public function createUserProvider(): UserProviderInterface
    {
        return new UserProvider(
            $this->getUserFacade(),
            $this->getUtilEncodingService(),
            $this->createUserReader(),
        );
    }

    public function createScopeProvider(): ScopeProviderInterface
    {
        return new ScopeProvider(
            $this->getConfig(),
            $this->getUserTypeOauthScopeProviderPlugins(),
            $this->getUtilEncodingService(),
        );
    }

    public function createOauthUserScopeInstaller(): OauthUserScopeInstallerInterface
    {
        return new OauthUserScopeInstaller(
            $this->getOauthFacade(),
            $this->getConfig(),
        );
    }

    public function createOauthUserScopeAuthorizationChecker(): OauthUserScopeAuthorizationCheckerInterface
    {
        return new OauthUserScopeAuthorizationChecker(
            $this->getUserTypeOauthScopeAuthorizationCheckerPlugins(),
        );
    }

    public function createBackofficeUserOauthScopeAuthorizationChecker(): BackofficeUserOauthScopeAuthorizationCheckerInterface
    {
        return new BackofficeUserOauthScopeAuthorizationChecker(
            $this->getConfig(),
        );
    }

    public function getUserFacade(): OauthUserConnectorToUserFacadeInterface
    {
        return $this->getProvidedDependency(OauthUserConnectorDependencyProvider::FACADE_USER);
    }

    public function getOauthFacade(): OauthUserConnectorToOauthFacadeInterface
    {
        return $this->getProvidedDependency(OauthUserConnectorDependencyProvider::FACADE_OAUTH);
    }

    public function getUtilEncodingService(): OauthUserConnectorToUtilEncodingServiceInterface
    {
        return $this->getProvidedDependency(OauthUserConnectorDependencyProvider::SERVICE_UTIL_ENCODING);
    }

    /**
     * @return list<\Spryker\Zed\OauthUserConnectorExtension\Dependency\Plugin\UserTypeOauthScopeProviderPluginInterface>
     */
    public function getUserTypeOauthScopeProviderPlugins(): array
    {
        return $this->getProvidedDependency(OauthUserConnectorDependencyProvider::PLUGINS_USER_TYPE_OAUTH_SCOPE_PROVIDER);
    }

    /**
     * @return list<\Spryker\Zed\OauthUserConnectorExtension\Dependency\Plugin\UserTypeOauthScopeAuthorizationCheckerPluginInterface>
     */
    public function getUserTypeOauthScopeAuthorizationCheckerPlugins(): array
    {
        return $this->getProvidedDependency(OauthUserConnectorDependencyProvider::PLUGINS_USER_TYPE_OAUTH_SCOPE_AUTHORIZATION_CHECKER);
    }

    public function createIdentityProviderUserProvider(): IdentityProviderUserProviderInterface
    {
        return new IdentityProviderUserProvider(
            $this->getOauthUserResourceOwnerResolverPlugins(),
            $this->createUserReader(),
            $this->getUtilEncodingService(),
        );
    }

    public function createUserReader(): UserReaderInterface
    {
        return new UserReader($this->getUserFacade());
    }

    /**
     * @return list<\Spryker\Zed\OauthUserConnectorExtension\Dependency\Plugin\OauthUserResourceOwnerResolverPluginInterface>
     */
    public function getOauthUserResourceOwnerResolverPlugins(): array
    {
        return $this->getProvidedDependency(OauthUserConnectorDependencyProvider::PLUGINS_OAUTH_USER_RESOURCE_OWNER_RESOLVER);
    }
}
