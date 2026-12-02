<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/src/AddressValidator.php';

use AllSwap\KirbyAddressValidator\AddressValidator;

$passed = 0;
$failed = 0;

function check(string $name, bool $cond): void
{
    global $passed, $failed;
    if ($cond) {
        $passed++;
        echo "PASS: {$name}\n";
    } else {
        $failed++;
        echo "FAIL: {$name}\n";
    }
}

check('12 chain rules defined', count(AddressValidator::chainRules()) === 12);
check('BTC Legacy valid', AddressValidator::validate('BTC', '1A1zP1eP5QGefi2DMPTfTL5SLmv7DivfNa')['valid'] === true);
check('BTC Bech32 valid', AddressValidator::validate('BTC', 'bc1qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t4')['valid'] === true);
check('BTC Taproot valid', AddressValidator::validate('BTC', 'bc1p0xlxvlhemja6c4dqv22uapctqupfhlxm9h8z3k2e72q4k9hcz7vqzk5jj0')['valid'] === true);

$btcBad = AddressValidator::validate('BTC', '1A1zP1eP5QGefi2DMPTfTL5SLmv7DivfNb');
check('BTC bad checksum rejected', $btcBad['valid'] === false && $btcBad['code'] === 'INVALID_CHECKSUM');

check('EVM valid', AddressValidator::validate('EVM', '0xd8dA6BF26964aF9D7eEd9e03E53415D37aA96045')['valid'] === true);
check('TRX valid', AddressValidator::validate('TRX', 'TNPeeaaFB7K9cmo4uQpcU32zGK8G1NYqeL')['valid'] === true);

$trxBad = AddressValidator::validate('TRX', 'TNPeeaaFB7K9cmo4uQpcU32zGK8G1NYqeK');
check('TRX bad checksum rejected', $trxBad['valid'] === false && $trxBad['code'] === 'INVALID_CHECKSUM');

$xrpNoMemo = AddressValidator::validate('XRP', 'rHb9CJAWyB4rj91VRWn96DkukG4bwdtyTh');
check('XRP missing memo rejected', $xrpNoMemo['valid'] === false && $xrpNoMemo['code'] === 'MISSING_MANDATORY_MEMO');
check('XRP valid with tag', AddressValidator::validate('XRP', 'rHb9CJAWyB4rj91VRWn96DkukG4bwdtyTh', '104729')['valid'] === true);

check('XLM valid with memo', AddressValidator::validate('XLM', 'GA7QYNF7SOWQ3GLR2BGMZEHXAVIRZA4KVWLTJJFC7MGXUA74P7UJVSGZ', 'order-7')['valid'] === true);
$xlmBad = AddressValidator::validate('XLM', 'GA7QYNF7SOWQ3GLR2BGMZEHXAVIRZA4KVWLTJJFC7MGXUA74P7UJVSGA', 'order-7');
check('XLM bad checksum rejected', $xlmBad['valid'] === false && $xlmBad['code'] === 'INVALID_CHECKSUM');

check('ATOM valid with memo', AddressValidator::validate('ATOM', 'cosmos1fl48vsnmsdzcv85q5d2q4z5ajdha8yu34mf0eh', '12345')['valid'] === true);
$atomBad = AddressValidator::validate('ATOM', 'cosmos1fl48vsnmsdzcv85q5d2q4z5ajdha8yu34mf0ee', '12345');
check('ATOM bad checksum rejected', $atomBad['valid'] === false && $atomBad['code'] === 'INVALID_CHECKSUM');

check('TON friendly valid', AddressValidator::validate('TON', 'EQDtFpEwcFAEcRe5mLVh2N6C0x-_hJEM7W61_JLnSF74p4q2', 'inv-2')['valid'] === true);
check('HBAR valid with memo', AddressValidator::validate('HBAR', '0.0.123456', 'order-99')['valid'] === true);

$trusted = '0xd8dA6BF26964aF9D7eEd9e03E53415D37aA96045';
$poisoned = '0xd8dA611111111111111111111111111111116045';
$poisonRes = AddressValidator::validate('EVM', $poisoned, '', $trusted);
check('Address poisoning detected', $poisonRes['valid'] === false && $poisonRes['code'] === 'ADDRESS_POISONING_ALERT');

echo "Summary: {$passed} passed, {$failed} failed\n";
exit($failed > 0 ? 1 : 0);
