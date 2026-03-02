<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\OauthUserConnector\Business\Provider;

use Generated\Shared\Transfer\OauthUserTransfer;

interface UserProviderInterface
{
    public function getOauthUser(OauthUserTransfer $oauthUserTransfer): OauthUserTransfer;
}
