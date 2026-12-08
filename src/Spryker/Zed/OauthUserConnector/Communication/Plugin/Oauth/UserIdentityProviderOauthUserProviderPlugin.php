<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\OauthUserConnector\Communication\Plugin\Oauth;

use Generated\Shared\Transfer\OauthUserTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\OauthExtension\Dependency\Plugin\OauthUserProviderPluginInterface;
use Spryker\Zed\OauthUserConnector\OauthUserConnectorConfig;

/**
 * Builds the user for a token of the `identity_provider` grant of the Backend API. The grant checks the identity provider
 * code itself and passes only the resource owner it proved, so this plugin does not check a proof of its own.
 *
 * @method \Spryker\Zed\OauthUserConnector\Business\OauthUserConnectorBusinessFactory getBusinessFactory()
 * @method \Spryker\Zed\OauthUserConnector\Business\OauthUserConnectorFacadeInterface getFacade()
 * @method \Spryker\Zed\OauthUserConnector\OauthUserConnectorConfig getConfig()
 */
class UserIdentityProviderOauthUserProviderPlugin extends AbstractPlugin implements OauthUserProviderPluginInterface
{
    /**
     * {@inheritDoc}
     * - Returns true if the `identity_provider` grant type is provided.
     *
     * @api
     */
    public function accept(OauthUserTransfer $oauthUserTransfer): bool
    {
        return $oauthUserTransfer->getGrantType() === OauthUserConnectorConfig::GRANT_TYPE_IDENTITY_PROVIDER;
    }

    /**
     * {@inheritDoc}
     * - Executes {@link \Spryker\Zed\OauthUserConnectorExtension\Dependency\Plugin\OauthUserResourceOwnerResolverPluginInterface} plugin stack: the first applicable plugin resolves the user of `OauthUserTransfer.resourceOwner`.
     * - Returns `isSuccess=false` and logs the reason when there is no resource owner, no applicable resolver plugin,
     *   no resolved user, the user is restricted or the user is not active.
     * - Sets the same user identifier (`idUser`, `userReference`, `uuid`) as the `password` grant.
     *
     * @api
     */
    public function getUser(OauthUserTransfer $oauthUserTransfer): OauthUserTransfer
    {
        return $this->getBusinessFactory()
            ->createIdentityProviderUserProvider()
            ->getOauthUser($oauthUserTransfer);
    }
}
