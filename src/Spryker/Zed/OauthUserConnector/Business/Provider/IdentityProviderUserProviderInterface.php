<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\OauthUserConnector\Business\Provider;

use Generated\Shared\Transfer\OauthUserTransfer;

interface IdentityProviderUserProviderInterface
{
    public function getOauthUser(OauthUserTransfer $oauthUserTransfer): OauthUserTransfer;
}
