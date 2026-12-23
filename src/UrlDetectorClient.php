<?php

declare(strict_types=1);

namespace SharpAPI\ContentUrl;

use GuzzleHttp\Exception\GuzzleException;
use SharpAPI\Core\Client\SharpApiClient;

/**
 * Detect URLs in text using AI - extracts and validates URLs
 *
 * @package SharpAPI\ContentUrl
 * @api
 */
class UrlDetectorClient extends SharpApiClient
{
    public function __construct(
        string $apiKey,
        ?string $apiBaseUrl = 'https://sharpapi.com/api/v1',
        ?string $userAgent = 'SharpAPIPHPContentUrl/1.0.0'
    ) {
        parent::__construct($apiKey, $apiBaseUrl, $userAgent);
    }

    /**
     * Detect URLs in text using AI - extracts and validates URLs
     *
     * @param string $content The text content to process
     * @return string Status URL for polling the job result
     * @throws GuzzleException
     * @api
     *
     * @deprecated The SharpAPI /content/detect_urls endpoint stops working on 2027-06-16.
     */
    public function detectUrls(
        string $content
    ): string {
        trigger_error('detectUrls() is deprecated: the SharpAPI /content/detect_urls endpoint stops working on 2027-06-16.', E_USER_DEPRECATED);

        $response = $this->makeRequest('POST', '/content/detect_urls', array_filter([
            'content' => $content
        ], fn($v) => $v !== null));

        return $this->parseStatusUrl($response);
    }
}
