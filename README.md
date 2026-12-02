# Kirby Crypto Address Validator

Zero-dependency **Kirby CMS** (Kirby 4 / Kirby 5) plugin providing deterministic verification of cryptocurrency wallet address syntax, cryptographic checksums, mandatory destination tags/memos, and lookalike address-poisoning attempts across **12 core blockchain families** (`EVM`, `BTC`, `SOL`, `XRP`, `XLM`, `ATOM`, `TON`, `TRX`, `SUI`, `APT`, `HBAR`, `EOS`).

Try the interactive browser tool and protocol documentation at [AllSwap Address Validator](https://allswap.io/tools/address-validator) and [AllSwap Docs](https://allswap.io/docs).

## Installation

```bash
composer require zhangglnuo-art/kirby-crypto-address-validator
```

## Usage

### Custom Kirby Validators (`V::cryptoAddress`, Blueprints & Controllers)

```php
$isValidBtc = V::cryptoAddress('bc1qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t4', 'BTC');
$isValidXrp = V::cryptoAddress('rHb9CJAWyB4rj91VRWn96DkukG4bwdtyTh', 'XRP', '104729');
$isSafe = V::noAddressPoisoning($candidate, $trustedBaseline);
```

### Detailed Inspection via `$site->validateCryptoAddress(...)`

```php
$result = $site->validateCryptoAddress('XLM', $address, $memo, $trustedAddress);
if (!$result['valid']) {
    // Returns code: INVALID_ADDRESS_SYNTAX | INVALID_CHECKSUM | MISSING_MANDATORY_MEMO | ADDRESS_POISONING_ALERT
    echo $result['message'];
}
```
