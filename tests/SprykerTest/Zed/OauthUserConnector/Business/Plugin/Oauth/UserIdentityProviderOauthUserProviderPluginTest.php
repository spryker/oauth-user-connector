<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\OauthUserConnector\Business\Plugin\Oauth;

use ArrayObject;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\OauthUserResolveResponseTransfer;
use Generated\Shared\Transfer\OauthUserTransfer;
use Generated\Shared\Transfer\UserTransfer;
use Psr\Log\AbstractLogger;
use Psr\Log\LoggerInterface;
use Spryker\Shared\Log\Config\LoggerConfigInterface;
use Spryker\Zed\OauthUserConnector\Business\Provider\IdentityProviderUserProvider;
use Spryker\Zed\OauthUserConnector\Business\Provider\IdentityProviderUserProviderInterface;
use Spryker\Zed\OauthUserConnector\Business\Reader\UserReaderInterface;
use Spryker\Zed\OauthUserConnector\Communication\Plugin\Oauth\UserIdentityProviderOauthUserProviderPlugin;
use Spryker\Zed\OauthUserConnector\Dependency\Service\OauthUserConnectorToUtilEncodingServiceInterface;
use Spryker\Zed\OauthUserConnector\OauthUserConnectorConfig;
use SprykerTest\Zed\OauthUserConnector\OauthUserConnectorBusinessTester;
use Stringable;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group OauthUserConnector
 * @group Business
 * @group Plugin
 * @group Oauth
 * @group UserIdentityProviderOauthUserProviderPluginTest
 * Add your own group annotations below this line
 */
class UserIdentityProviderOauthUserProviderPluginTest extends Unit
{
    /**
     * @uses \Orm\Zed\User\Persistence\Map\SpyUserTableMap::COL_STATUS_BLOCKED
     */
    protected const string USER_STATUS_BLOCKED = 'blocked';

    protected const string RESTRICTION_MESSAGE = 'The user may not sign in from this identity provider.';

    protected OauthUserConnectorBusinessTester $tester;

    /**
     * @return array<string, array{string|null, bool}>
     */
    public static function grantTypeDataProvider(): array
    {
        return [
            'identity provider grant' => [OauthUserConnectorConfig::GRANT_TYPE_IDENTITY_PROVIDER, true],
            'password grant' => [OauthUserConnectorConfig::GRANT_TYPE_PASSWORD, false],
            'no grant' => [null, false],
        ];
    }

    /**
     * @dataProvider grantTypeDataProvider
     */
    public function testGivenAGrantTypeWhenCheckingAcceptanceThenOnlyTheIdentityProviderGrantIsAccepted(?string $grantType, bool $expectedIsAccepted): void
    {
        // Act
        $isAccepted = (new UserIdentityProviderOauthUserProviderPlugin())->accept((new OauthUserTransfer())->setGrantType($grantType));

        // Assert
        $this->assertSame($expectedIsAccepted, $isAccepted);
    }

    public function testGivenAResolvedActiveUserWhenGettingTheUserThenTheSubjectIsTheSameAsForAPasswordToken(): void
    {
        // Arrange
        $userTransfer = $this->tester->haveUser([UserTransfer::PASSWORD => OauthUserConnectorBusinessTester::TEST_PASSWORD]);
        $this->tester->haveOauthUserResourceOwnerResolverPlugins([
            $this->tester->createOauthUserResourceOwnerResolverPlugin($this->tester->createResolvedResponse($userTransfer), new ArrayObject()),
        ]);
        $passwordOauthUserTransfer = $this->tester->getFacade()->getOauthUser(
            (new OauthUserTransfer())->setUsername($userTransfer->getUsernameOrFail())->setPassword(OauthUserConnectorBusinessTester::TEST_PASSWORD),
        );

        // Act
        $oauthUserTransfer = (new UserIdentityProviderOauthUserProviderPlugin())->getUser($this->tester->createIdentityProviderOauthUserTransfer());

        // Assert
        $this->assertTrue($oauthUserTransfer->getIsSuccess());
        $this->assertNotEmpty($oauthUserTransfer->getUserIdentifier());
        $this->assertSame($passwordOauthUserTransfer->getUserIdentifierOrFail(), $oauthUserTransfer->getUserIdentifier());
    }

    public function testGivenAResolvedUserThatIsNotActiveWhenGettingTheUserThenNoUserIsReturned(): void
    {
        // Arrange
        $userTransfer = $this->tester->haveUser([UserTransfer::STATUS => static::USER_STATUS_BLOCKED]);
        $this->tester->haveOauthUserResourceOwnerResolverPlugins([
            $this->tester->createOauthUserResourceOwnerResolverPlugin($this->tester->createResolvedResponse($userTransfer), new ArrayObject()),
        ]);

        // Act
        $oauthUserTransfer = (new UserIdentityProviderOauthUserProviderPlugin())->getUser($this->tester->createIdentityProviderOauthUserTransfer());

        // Assert
        $this->assertFalse($oauthUserTransfer->getIsSuccess());
        $this->assertNull($oauthUserTransfer->getUserIdentifier());
    }

    public function testGivenTheResolvedResourceOwnerWhenGettingTheUserThenTheResolverGetsTheResourceOwnerOfTheGrant(): void
    {
        // Arrange
        $receivedRequestTransfers = new ArrayObject();
        $this->tester->haveOauthUserResourceOwnerResolverPlugins([
            $this->tester->createOauthUserResourceOwnerResolverPlugin($this->tester->createResolvedResponse($this->tester->haveUser()), $receivedRequestTransfers),
        ]);
        $resourceOwnerTransfer = $this->tester->createResourceOwnerTransfer();

        // Act
        (new UserIdentityProviderOauthUserProviderPlugin())->getUser($this->tester->createIdentityProviderOauthUserTransfer($resourceOwnerTransfer));

        // Assert
        $this->assertCount(1, $receivedRequestTransfers);
        $this->assertSame($resourceOwnerTransfer, $receivedRequestTransfers[0]->getResourceOwner());
    }

    public function testGivenTwoApplicableResolversWhenGettingTheUserThenTheFirstOneResolves(): void
    {
        // Arrange
        $firstResolverRequests = new ArrayObject();
        $secondResolverRequests = new ArrayObject();
        $this->tester->haveOauthUserResourceOwnerResolverPlugins([
            $this->tester->createOauthUserResourceOwnerResolverPlugin($this->tester->createResolvedResponse($this->tester->haveUser()), $firstResolverRequests),
            $this->tester->createOauthUserResourceOwnerResolverPlugin($this->tester->createResolvedResponse($this->tester->haveUser()), $secondResolverRequests),
        ]);

        // Act
        $oauthUserTransfer = (new UserIdentityProviderOauthUserProviderPlugin())->getUser($this->tester->createIdentityProviderOauthUserTransfer());

        // Assert
        $this->assertTrue($oauthUserTransfer->getIsSuccess());
        $this->assertCount(1, $firstResolverRequests);
        $this->assertCount(0, $secondResolverRequests);
    }

    public function testGivenNoResourceOwnerWhenGettingTheUserThenNoResolverIsAsked(): void
    {
        // Arrange
        $receivedRequestTransfers = new ArrayObject();
        $this->tester->haveOauthUserResourceOwnerResolverPlugins([
            $this->tester->createOauthUserResourceOwnerResolverPlugin($this->tester->createResolvedResponse($this->tester->haveUser()), $receivedRequestTransfers),
        ]);

        // Act
        $oauthUserTransfer = (new UserIdentityProviderOauthUserProviderPlugin())->getUser(
            (new OauthUserTransfer())->setGrantType(OauthUserConnectorConfig::GRANT_TYPE_IDENTITY_PROVIDER),
        );

        // Assert
        $this->assertFalse($oauthUserTransfer->getIsSuccess());
        $this->assertCount(0, $receivedRequestTransfers);
    }

    public function testGivenNoResolvedUserWhenGettingTheUserThenNoUserIsReturnedAndTheProviderIsLogged(): void
    {
        // Arrange
        $loggedMessages = new ArrayObject();
        $identityProviderUserProvider = $this->createIdentityProviderUserProviderWithRecordingLogger(
            [$this->tester->createOauthUserResourceOwnerResolverPlugin((new OauthUserResolveResponseTransfer())->setIsSuccessful(false), new ArrayObject())],
            $loggedMessages,
        );

        // Act
        $oauthUserTransfer = $identityProviderUserProvider->getOauthUser($this->tester->createIdentityProviderOauthUserTransfer());

        // Assert
        $this->assertFalse($oauthUserTransfer->getIsSuccess());
        $this->assertCount(1, $loggedMessages);
        $this->assertStringContainsString(OauthUserConnectorBusinessTester::TEST_IDENTITY_PROVIDER, $loggedMessages[0]);
    }

    public function testGivenARestrictedUserWhenGettingTheUserThenNoUserIsReturnedAndTheRestrictionMessagesAreLogged(): void
    {
        // Arrange
        $loggedMessages = new ArrayObject();
        $identityProviderUserProvider = $this->createIdentityProviderUserProviderWithRecordingLogger(
            [$this->tester->createOauthUserResourceOwnerResolverPlugin($this->tester->createRestrictedResponse(static::RESTRICTION_MESSAGE), new ArrayObject())],
            $loggedMessages,
        );

        // Act
        $oauthUserTransfer = $identityProviderUserProvider->getOauthUser($this->tester->createIdentityProviderOauthUserTransfer());

        // Assert
        $this->assertFalse($oauthUserTransfer->getIsSuccess());
        $this->assertCount(1, $loggedMessages);
        $this->assertStringContainsString(static::RESTRICTION_MESSAGE, $loggedMessages[0]);
    }

    public function testGivenNoApplicableResolverWhenGettingTheUserThenNoUserIsReturnedAndTheProviderIsLogged(): void
    {
        // Arrange
        $loggedMessages = new ArrayObject();
        $identityProviderUserProvider = $this->createIdentityProviderUserProviderWithRecordingLogger(
            [$this->tester->createOauthUserResourceOwnerResolverPlugin($this->tester->createResolvedResponse($this->tester->haveUser()), new ArrayObject(), false)],
            $loggedMessages,
        );

        // Act
        $oauthUserTransfer = $identityProviderUserProvider->getOauthUser($this->tester->createIdentityProviderOauthUserTransfer());

        // Assert
        $this->assertFalse($oauthUserTransfer->getIsSuccess());
        $this->assertCount(1, $loggedMessages);
        $this->assertStringContainsString(OauthUserConnectorBusinessTester::TEST_IDENTITY_PROVIDER, $loggedMessages[0]);
    }

    /**
     * @param list<\Spryker\Zed\OauthUserConnectorExtension\Dependency\Plugin\OauthUserResourceOwnerResolverPluginInterface> $oauthUserResourceOwnerResolverPlugins
     * @param \ArrayObject<int, string> $loggedMessages
     */
    protected function createIdentityProviderUserProviderWithRecordingLogger(
        array $oauthUserResourceOwnerResolverPlugins,
        ArrayObject $loggedMessages
    ): IdentityProviderUserProviderInterface {
        $oauthUserConnectorBusinessFactory = $this->tester->getFactory();
        $recordingLogger = new class ($loggedMessages) extends AbstractLogger {
            /**
             * @param \ArrayObject<int, string> $loggedMessages
             */
            public function __construct(protected ArrayObject $loggedMessages)
            {
            }

            /**
             * @param mixed $level
             * @param array<mixed> $context
             */
            public function log($level, string|Stringable $message, array $context = []): void
            {
                $this->loggedMessages->append((string)$message);
            }
        };

        return new class (
            $oauthUserResourceOwnerResolverPlugins,
            $oauthUserConnectorBusinessFactory->createUserReader(),
            $oauthUserConnectorBusinessFactory->getUtilEncodingService(),
            $recordingLogger,
        ) extends IdentityProviderUserProvider {
            /**
             * @param list<\Spryker\Zed\OauthUserConnectorExtension\Dependency\Plugin\OauthUserResourceOwnerResolverPluginInterface> $oauthUserResourceOwnerResolverPlugins
             */
            public function __construct(
                array $oauthUserResourceOwnerResolverPlugins,
                UserReaderInterface $userReader,
                OauthUserConnectorToUtilEncodingServiceInterface $utilEncodingService,
                protected LoggerInterface $recordingLogger
            ) {
                parent::__construct($oauthUserResourceOwnerResolverPlugins, $userReader, $utilEncodingService);
            }

            protected function getLogger(?LoggerConfigInterface $loggerConfig = null): LoggerInterface
            {
                return $this->recordingLogger;
            }
        };
    }
}
