<?php

declare(strict_types=1);

use AllSwap\KirbyAddressValidator\AddressValidator;
use Kirby\Cms\App as Kirby;

@include_once __DIR__ . '/src/AddressValidator.php';

if (class_exists(Kirby::class)) {
    Kirby::plugin('allswap/crypto-address-validator', [
        'validators' => [
            'cryptoAddress' => static function ($value, string $chain = 'EVM', string $memo = '', string $trustedAddress = ''): bool {
                $res = AddressValidator::validate($chain, (string) $value, $memo, $trustedAddress);
                return $res['valid'];
            },
            'noAddressPoisoning' => static function ($value, string $trustedAddress): bool {
                return !AddressValidator::detectAddressPoisoning((string) $value, $trustedAddress);
            },
        ],
        'siteMethods' => [
            'validateCryptoAddress' => static function (string $chain, string $address, string $memo = '', string $trustedAddress = ''): array {
                return AddressValidator::validate($chain, $address, $memo, $trustedAddress);
            },
            'detectAddressPoisoning' => static function (string $candidate, string $trustedAddress): bool {
                return AddressValidator::detectAddressPoisoning($candidate, $trustedAddress);
            },
        ],
    ]);
}
