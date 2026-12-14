<?php

/**
 * Tests for the system settings admin endpoints in the Admin controller.
 */
class AdminSystemSettingsTest extends \OmegaUp\Test\ControllerTestCase {
    public function setUp(): void {
        parent::setUp();
        \OmegaUp\DAO\SystemSettings::invalidateCache(
            'ephemeral_grader_enabled',
            'certificate_signer'
        );
        \OmegaUp\DAO\SystemSettings::setStringSetting(
            'certificate_signer',
            'Sergio Márquez'
        );
    }

    public function testGetSystemSettingsRequiresAdmin() {
        [
            'identity' => $identity,
        ] = \OmegaUp\Test\Factories\User::createUser();
        $login = \OmegaUp\Test\ControllerTestCase::login($identity);

        try {
            \OmegaUp\Controllers\Admin::apiGetSystemSettings(new \OmegaUp\Request([
                'auth_token' => $login->auth_token,
            ]));
            $this->fail('Non-admin should not read system settings');
        } catch (\OmegaUp\Exceptions\ForbiddenAccessException $e) {
            $this->assertSame('userNotAllowed', $e->getMessage());
        }
    }

    public function testGetSystemSettingsReturnsDefault() {
        [
            'identity' => $identity,
        ] = \OmegaUp\Test\Factories\User::createAdminUser();
        $login = \OmegaUp\Test\ControllerTestCase::login($identity);

        $response = \OmegaUp\Controllers\Admin::apiGetSystemSettings(new \OmegaUp\Request([
            'auth_token' => $login->auth_token,
        ]));

        $this->assertSame('ok', $response['status']);
        $this->assertSame(
            'Sergio Márquez',
            $response['settings']['certificateSigner']
        );
        $this->assertTrue($response['settings']['ephemeralGraderEnabled']);
    }

    public function testUpdateSystemSettingsRequiresAdmin() {
        [
            'identity' => $identity,
        ] = \OmegaUp\Test\Factories\User::createUser();
        $login = \OmegaUp\Test\ControllerTestCase::login($identity);

        try {
            \OmegaUp\Controllers\Admin::apiUpdateSystemSettings(new \OmegaUp\Request([
                'auth_token' => $login->auth_token,
                'ephemeral_grader_enabled' => false,
            ]));
            $this->fail('Non-admin should not update system settings');
        } catch (\OmegaUp\Exceptions\ForbiddenAccessException $e) {
            $this->assertSame('userNotAllowed', $e->getMessage());
        }
    }

    public function testUpdateSystemSettingsTogglesValue() {
        [
            'identity' => $identity,
        ] = \OmegaUp\Test\Factories\User::createAdminUser();
        $login = \OmegaUp\Test\ControllerTestCase::login($identity);

        \OmegaUp\Controllers\Admin::apiUpdateSystemSettings(new \OmegaUp\Request([
            'auth_token' => $login->auth_token,
            'ephemeral_grader_enabled' => false,
        ]));
        $response = \OmegaUp\Controllers\Admin::apiGetSystemSettings(new \OmegaUp\Request([
            'auth_token' => $login->auth_token,
        ]));
        $this->assertFalse($response['settings']['ephemeralGraderEnabled']);

        \OmegaUp\Controllers\Admin::apiUpdateSystemSettings(new \OmegaUp\Request([
            'auth_token' => $login->auth_token,
            'ephemeral_grader_enabled' => true,
        ]));
        $response = \OmegaUp\Controllers\Admin::apiGetSystemSettings(new \OmegaUp\Request([
            'auth_token' => $login->auth_token,
        ]));
        $this->assertTrue($response['settings']['ephemeralGraderEnabled']);
    }

    public function testUpdateSystemSettingsUpdatesCertificateSigner() {
        [
            'identity' => $identity,
        ] = \OmegaUp\Test\Factories\User::createAdminUser();
        $login = \OmegaUp\Test\ControllerTestCase::login($identity);

        \OmegaUp\Controllers\Admin::apiUpdateSystemSettings(new \OmegaUp\Request([
            'auth_token' => $login->auth_token,
            'certificate_signer' => 'Test Signer',
        ]));
        $response = \OmegaUp\Controllers\Admin::apiGetSystemSettings(new \OmegaUp\Request([
            'auth_token' => $login->auth_token,
        ]));

        $this->assertSame(
            'Test Signer',
            $response['settings']['certificateSigner']
        );
    }

    public function testUpdateSystemSettingsRejectsSignerFromSupport() {
        [
            'identity' => $identity,
        ] = \OmegaUp\Test\Factories\User::createSupportUser();
        $login = \OmegaUp\Test\ControllerTestCase::login($identity);

        $this->expectException(
            \OmegaUp\Exceptions\ForbiddenAccessException::class
        );
        \OmegaUp\Controllers\Admin::apiUpdateSystemSettings(new \OmegaUp\Request([
            'auth_token' => $login->auth_token,
            'certificate_signer' => 'Not Allowed',
        ]));
    }

    public function testUpdateSystemSettingsRejectsInvalidSigner() {
        [
            'identity' => $identity,
        ] = \OmegaUp\Test\Factories\User::createAdminUser();
        $login = \OmegaUp\Test\ControllerTestCase::login($identity);

        $this->expectException(
            \OmegaUp\Exceptions\InvalidParameterException::class
        );
        \OmegaUp\Controllers\Admin::apiUpdateSystemSettings(new \OmegaUp\Request([
            'auth_token' => $login->auth_token,
            'certificate_signer' => ' ',
        ]));
    }

    public function testUpdateSystemSettingsWithoutParamIsNoOp() {
        [
            'identity' => $identity,
        ] = \OmegaUp\Test\Factories\User::createAdminUser();
        $login = \OmegaUp\Test\ControllerTestCase::login($identity);

        $response = \OmegaUp\Controllers\Admin::apiUpdateSystemSettings(new \OmegaUp\Request([
            'auth_token' => $login->auth_token,
        ]));
        $this->assertSame('ok', $response['status']);
    }
}
