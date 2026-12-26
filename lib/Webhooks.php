<?php

namespace ParInfinity;

/** Handwritten; not changed by regenerating. */
class Webhooks
{
    /**
     * True when a webhook request really comes from PAR Infinity and is at most $tolerance seconds old.
     *
     * @param array  $headers e.g. getallheaders()
     * @param string $rawBody file_get_contents('php://input'), before parsing JSON
     *
     * Events can arrive more than once: ignore an event_id you already processed.
     */
    public static function verify(string $secret, array $headers, string $rawBody, int $tolerance = 300): bool
    {
        if ($secret === '') {
            throw new \InvalidArgumentException('secret is required');
        }
        $found = [];
        foreach ($headers as $name => $value) {
            $found[strtolower((string) $name)] = is_array($value) ? (string) reset($value) : (string) $value;
        }
        $timestamp = $found['x-webhook-timestamp'] ?? '';
        if (!preg_match('/^[0-9]{1,12}$/D', $timestamp) || abs(time() - (int) $timestamp) > $tolerance) {
            return false;
        }
        $expected = 'sha256=' . hash_hmac('sha256', $timestamp . '.' . $rawBody, $secret);
        return hash_equals($expected, $found['x-webhook-signature'] ?? '');
    }
}
