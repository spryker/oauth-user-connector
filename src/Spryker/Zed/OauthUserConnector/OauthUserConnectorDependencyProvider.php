<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\OauthUserConnector;

use Spryker\Zed\Kernel\AbstractBundleDependencyProvider;
use Spryker\Zed\Kernel\Container;
use Spryker\Zed\OauthUserConnector\Dependency\Facade\OauthUserConnectorToOauthFacadeBridge;
use Spryker\Zed\OauthUserConnector\Dependency\Facade\OauthUserConnectorToUserFacadeBridge;
use Spryker\Zed\OauthUserConnector\Dependency\Service\OauthUserConnectorToUtilEncodingServiceBridge;

/**
 * @method \Spryker\Zed\OauthUserConnector\OauthUserConnectorConfig getConfig()
 */
class OauthUserConnectorDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @var string
     */
    public const FACADE_USER = 'FACADE_USER';

    /**
     * @var string
     */
    public const FACADE_OAUTH = 'FACADE_OAUTH';

    /**
     * @var string
     */
    public const SERVICE_UTIL_ENCODING = 'SERVICE_UTIL_ENCODING';

    /**
     * @var string
     */
    public const PLUGINS_USER_TYPE_OAUTH_SCOPE_PROVIDER = 'PLUGINS_USER_TYPE_OAUTH_SCOPE_PROVIDER';

    /**
     * @var string
     */
    public const PLUGINS_USER_TYPE_OAUTH_SCOPE_AUTHORIZATION_CHECKER = 'PLUGINS_USER_TYPE_OAUTH_SCOPE_AUTHORIZATION_CHECKER';

    public const string PLUGINS_OAUTH_USER_RESOURCE_OWNER_RESOLVER = 'PLUGINS_OAUTH_USER_RESOURCE_OWNER_RESOLVER';

    public function provideBusinessLayerDependencies(Container $container): Container
    {
        $container = $this->addUserFacade($container);
        $container = $this->addOauthFacade($container);
        $container = $this->addUtilEncodingService($container);
        $container = $this->addUserTypeOauthScopeProviderPlugins($container);
        $container = $this->addUserTypeOauthScopeAuthorizationCheckerPlugins($container);
        $container = $this->addOauthUserResourceOwnerResolverPlugins($container);

        return $container;
    }

    protected function addUserFacade(Container $container): Container
    {
        $container->set(static::FACADE_USER, function (Container $container) {
            return new OauthUserConnectorToUserFacadeBridge($container->getLocator()->user()->facade());
        });

        return $container;
    }

    protected function addOauthFacade(Container $container): Container
    {
        $container->set(static::FACADE_OAUTH, function (Container $container) {
            return new OauthUserConnectorToOauthFacadeBridge($container->getLocator()->oauth()->facade());
        });

        return $container;
    }

    protected function addUtilEncodingService(Container $container): Container
    {
        $container->set(static::SERVICE_UTIL_ENCODING, function (Container $container) {
            return new OauthUserConnectorToUtilEncodingServiceBridge($container->getLocator()->utilEncoding()->service());
        });

        return $container;
    }

    protected function addUserTypeOauthScopeProviderPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_USER_TYPE_OAUTH_SCOPE_PROVIDER, function () {
            return $this->getUserTypeOauthScopeProviderPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return list<\Spryker\Zed\OauthUserConnectorExtension\Dependency\Plugin\UserTypeOauthScopeProviderPluginInterface>
     */
    protected function getUserTypeOauthScopeProviderPlugins(): array
    {
        return [];
    }

    protected function addUserTypeOauthScopeAuthorizationCheckerPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_USER_TYPE_OAUTH_SCOPE_AUTHORIZATION_CHECKER, function () {
            return $this->getUserTypeOauthScopeAuthorizationCheckerPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return list<\Spryker\Zed\OauthUserConnectorExtension\Dependency\Plugin\UserTypeOauthScopeAuthorizationCheckerPluginInterface>
     */
    protected function getUserTypeOauthScopeAuthorizationCheckerPlugins(): array
    {
        return [];
    }

    protected function addOauthUserResourceOwnerResolverPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_OAUTH_USER_RESOURCE_OWNER_RESOLVER, function () {
            return $this->getOauthUserResourceOwnerResolverPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return list<\Spryker\Zed\OauthUserConnectorExtension\Dependency\Plugin\OauthUserResourceOwnerResolverPluginInterface>
     */
    protected function getOauthUserResourceOwnerResolverPlugins(): array
    {
        return [];
    }
}
