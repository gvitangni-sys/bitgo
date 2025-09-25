<?php
// includes/exchange-api.php

function getExchangeRate($crypto = 'BTC', $fiat = 'XOF') {
    // Essayer Binance en premier
    $rate = getBinanceRate($crypto, $fiat);
    if ($rate > 0) return $rate;
    
    // Fallback à Coinbase
    $rate = getCoinbaseRate($crypto, $fiat);
    if ($rate > 0) return $rate;
    
    // Fallback à une API de taux de change fiat
    return getFallbackRate($crypto, $fiat);
}

function getBinanceRate($crypto, $fiat) {
    // Conversion indirecte via USDT pour les paires non disponibles
    if ($fiat === 'XOF') {
        // Pour XOF, on convertit via USD
        $cryptoToUsdt = getBinancePairRate($crypto . 'USDT');
        $usdToXof = getUsdToXofRate();
        return $cryptoToUsdt * $usdToXof;
    } else {
        return getBinancePairRate($crypto . $fiat);
    }
}

function getBinancePairRate($pair) {
    $url = "https://api.binance.com/api/v3/ticker/price?symbol=" . $pair;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    if (!$response) return 0;
    
    $data = json_decode($response, true);
    return isset($data['price']) ? (float)$data['price'] : 0;
}

function getCoinbaseRate($crypto, $fiat) {
    $url = "https://api.coinbase.com/v2/exchange-rates?currency=" . $crypto;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    if (!$response) return 0;
    
    $data = json_decode($response, true);
    return isset($data['data']['rates'][$fiat]) ? (float)$data['data']['rates'][$fiat] : 0;
}

function getUsdToXofRate() {
    // API de taux de change USD vers XOF
    $url = "https://api.exchangerate-api.com/v4/latest/USD";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    if (!$response) return 600; // Taux fallback
    
    $data = json_decode($response, true);
    return isset($data['rates']['XOF']) ? $data['rates']['XOF'] : 600;
}

function getFallbackRate($crypto, $fiat) {
    // Taux de fallback approximatifs (seulement si toutes les APIs échouent)
    $rates = [
        'BTC' => ['XOF' => 35000000, 'USD' => 50000],
        'ETH' => ['XOF' => 2500000, 'USD' => 3500],
        'USDT' => ['XOF' => 600, 'USD' => 1]
    ];
    
    return $rates[$crypto][$fiat] ?? 0;
}

function convertCryptoToFiat($amount, $crypto = 'BTC', $fiat = 'XOF') {
    $rate = getExchangeRate($crypto, $fiat);
    return $amount * $rate;
}

function convertFiatToCrypto($amount, $fiat = 'XOF', $crypto = 'BTC') {
    $rate = getExchangeRate($crypto, $fiat);
    return $rate > 0 ? $amount / $rate : 0;
}