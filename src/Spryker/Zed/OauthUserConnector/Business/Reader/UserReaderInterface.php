<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\OauthUserConnector\Business\Reader;

use Generated\Shared\Transfer\UserTransfer;

interface UserReaderInterface
{
    public function findActiveUserByUsername(string $username): ?UserTransfer;
}
