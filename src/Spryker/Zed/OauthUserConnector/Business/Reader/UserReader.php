<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\OauthUserConnector\Business\Reader;

use Generated\Shared\Transfer\UserConditionsTransfer;
use Generated\Shared\Transfer\UserCriteriaTransfer;
use Generated\Shared\Transfer\UserTransfer;
use Spryker\Zed\OauthUserConnector\Dependency\Facade\OauthUserConnectorToUserFacadeInterface;

class UserReader implements UserReaderInterface
{
    /**
     * @uses \Orm\Zed\User\Persistence\Map\SpyUserTableMap::COL_STATUS_ACTIVE
     */
    protected const string USER_STATUS_ACTIVE = 'active';

    public function __construct(protected OauthUserConnectorToUserFacadeInterface $userFacade)
    {
    }

    public function findActiveUserByUsername(string $username): ?UserTransfer
    {
        $userConditionsTransfer = (new UserConditionsTransfer())
            ->addStatus(static::USER_STATUS_ACTIVE)
            ->addUsername($username);

        return $this->userFacade
            ->getUserCollection((new UserCriteriaTransfer())->setUserConditions($userConditionsTransfer))
            ->getUsers()
            ->getIterator()
            ->current();
    }
}
