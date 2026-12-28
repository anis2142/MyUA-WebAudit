<?php

namespace App\Services;

class HttpsCheck
{
    // Probe only the university's saved official host, never user-supplied request URLs.
    // Pin a public IPv4 address and never follow redirects, use proxies or disable TLS checks.
    public function suggest(string $url): array
    {
        $parts = parse_url($url);
        if (($parts['scheme'] ?? '') !== 'https') return ['score'=>1,'message'=>'The saved official URL does not use HTTPS. Verify manually.'];
        $host = strtolower($parts['host'] ?? '');
        if (!preg_match('/^[a-z0-9.-]+\.edu\.my$/D', $host) && !preg_match('/^[a-z0-9.-]+\.my$/D', $host)) return ['score'=>null,'message'=>'Host is outside the supported .my domain scope. Verify manually.'];
        if (!function_exists('curl_init') || isset($parts['user']) || isset($parts['pass']) || (($parts['port'] ?? 443) !== 443)) return ['score'=>null,'message'=>'Automatic HTTPS check unavailable. Verify manually.'];
        $ips = gethostbynamel($host) ?: [];
        if (!$ips) return ['score'=>null,'message'=>'DNS lookup failed. Verify manually.'];
        foreach ($ips as $ip) {
            if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_GLOBAL_RANGE)) return ['score'=>null,'message'=>'Host did not resolve exclusively to public addresses.'];
        }
        $ch = curl_init('https://' . $host . '/');
        curl_setopt_array($ch, [
            CURLOPT_NOBODY=>true, CURLOPT_RETURNTRANSFER=>true, CURLOPT_FOLLOWLOCATION=>false,
            CURLOPT_CONNECTTIMEOUT=>4, CURLOPT_TIMEOUT=>7, CURLOPT_SSL_VERIFYPEER=>true,
            CURLOPT_SSL_VERIFYHOST=>2, CURLOPT_RESOLVE=>[$host . ':443:' . $ips[0]],
            CURLOPT_PROXY=>'', CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,
            CURLOPT_USERAGENT=>'MyUA-WebAudit HTTPS check',
        ]);
        $result = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $error = curl_errno($ch);
        curl_close($ch);
        if ($result !== false && $status > 0) return ['score'=>5,'message'=>'Verified TLS connection to the official host (HTTP ' . $status . '). Review the website separately.'];
        if (in_array($error, [CURLE_PEER_FAILED_VERIFICATION, CURLE_SSL_CONNECT_ERROR], true)) return ['score'=>1,'message'=>'TLS verification failed. Confirm manually before saving.'];
        return ['score'=>null,'message'=>'Connection unavailable or timed out. Check manually.'];
    }
}
