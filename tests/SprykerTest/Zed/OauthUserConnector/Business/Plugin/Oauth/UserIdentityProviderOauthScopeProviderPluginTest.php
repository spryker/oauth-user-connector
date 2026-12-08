<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\OauthUserConnector\Business\Plugin\Oauth;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\OauthScopeRequestTransfer;
use Generated\Shared\Transfer\OauthScopeTransfer;
use Generated\Shared\Transfer\UserIdentifierTransfer;
use Spryker\Zed\OauthUserConnector\Communication\Plugin\Oauth\UserIdentityProviderOauthScopeProviderPlugin;
use Spryker\Zed\OauthUserConnector\Communication\Plugin\Oauth\UserOauthScopeProviderPlugin;
use Spryker\Zed\OauthUserConnector\OauthUserConnectorConfig;
use SprykerTest\Zed\OauthUserConnector\OauthUserConnectorBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group OauthUserConnector
 * @group Business
 * @group Plugin
 * @group Oauth
 * @group UserIdentityProviderOauthScopeProviderPluginTest
 * Add your own group annotations below this line
 */
class UserIdentityProviderOauthScopeProviderPluginTest extends Unit
{
    /**
     * @uses \Spryker\Glue\GlueBackendApiApplication\Plugin\GlueApplication\ApplicationIdentifierRequestBuilderPlugin::GLUE_BACKEND_API_APPLICATION
     */
    protected const string GLUE_BACKEND_API_APPLICATION = 'GLUE_BACKEND_API_APPLICATION';

    /**
     * @uses \Spryker\Glue\GlueStorefrontApiApplication\Plugin\GlueApplication\ApplicationIdentifierRequestBuilderPlugin::GLUE_STOREFRONT_API_APPLICATION
     */
    protected const string GLUE_STOREFRONT_API_APPLICATION = 'GLUE_STOREFRONT_API_APPLICATION';

    protected OauthUserConnectorBusinessTester $tester;

    /**
     * @return array<string, array{string|null, string|null, bool}>
     */
    public static function scopeRequestDataProvider(): array
    {
        return [
            'identity provider grant of the Backend API' => [OauthUserConnectorConfig::GRANT_TYPE_IDENTITY_PROVIDER, static::GLUE_BACKEND_API_APPLICATION, true],
            'identity provider grant of the Storefront API' => [OauthUserConnectorConfig::GRANT_TYPE_IDENTITY_PROVIDER, static::GLUE_STOREFRONT_API_APPLICATION, false],
            'identity provider grant without application' => [OauthUserConnectorConfig::GRANT_TYPE_IDENTITY_PROVIDER, null, false],
            'password grant of the Backend API' => [OauthUserConnectorConfig::GRANT_TYPE_PASSWORD, static::GLUE_BACKEND_API_APPLICATION, false],
        ];
    }

    /**
     * @dataProvider scopeRequestDataProvider
     */
    public function testGivenAScopeRequestWhenCheckingAcceptanceThenOnlyTheIdentityProviderGrantOfTheBackendApiIsAccepted(
        ?string $grantType,
        ?string $requestApplication,
        bool $expectedIsAccepted
    ): void {
        // Act
        $isAccepted = (new UserIdentityProviderOauthScopeProviderPlugin())->accept(
            (new OauthScopeRequestTransfer())->setGrantType($grantType)->setRequestApplication($requestApplication),
        );

        // Assert
        $this->assertSame($expectedIsAccepted, $isAccepted);
    }

    public function testGivenAUserWhenGettingScopesThenTheyAreTheScopesOfAPasswordToken(): void
    {
        // Arrange
        $userTransfer = $this->tester->haveUser();
        $userIdentifier = (string)json_encode((new UserIdentifierTransfer())->setIdUser($userTransfer->getIdUserOrFail())->toArray());
        $passwordScopeIdentifiers = $this->getScopeIdentifiers((new UserOauthScopeProviderPlugin())->getScopes(
            $this->createScopeRequestTransfer(OauthUserConnectorConfig::GRANT_TYPE_PASSWORD, $userIdentifier),
        ));

        // Act
        $oauthScopeTransfers = (new UserIdentityProviderOauthScopeProviderPlugin())->getScopes(
            $this->createScopeRequestTransfer(OauthUserConnectorConfig::GRANT_TYPE_IDENTITY_PROVIDER, $userIdentifier),
        );

        // Assert
        $this->assertNotEmpty($passwordScopeIdentifiers);
        $this->assertEqualsCanonicalizing($passwordScopeIdentifiers, $this->getScopeIdentifiers($oauthScopeTransfers));
    }

    protected function createScopeRequestTransfer(string $grantType, string $userIdentifier): OauthScopeRequestTransfer
    {
        return (new OauthScopeRequestTransfer())
            ->setGrantType($grantType)
            ->setRequestApplication(static::GLUE_BACKEND_API_APPLICATION)
            ->setUserIdentifier($userIdentifier);
    }

    /**
     * @param array<\Generated\Shared\Transfer\OauthScopeTransfer> $oauthScopeTransfers
     *
     * @return list<string|null>
     */
    protected function getScopeIdentifiers(array $oauthScopeTransfers): array
    {
        return array_values(array_map(
            static fn (OauthScopeTransfer $oauthScopeTransfer): ?string => $oauthScopeTransfer->getIdentifier(),
            $oauthScopeTransfers,
        ));
    }
}
