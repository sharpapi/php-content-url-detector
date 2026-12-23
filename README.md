![SharpAPI GitHub cover](https://sharpapi.com/sharpapi-github-laravel-bg.jpg "SharpAPI PHP Client")

# Content Url Detector API for PHP

## 📝 Detect URLs in text using AI - extracts and validates URLs

[![Latest Version on Packagist](https://img.shields.io/packagist/v/sharpapi/php-content-url-detector.svg?style=flat-square)](https://packagist.org/packages/sharpapi/php-content-url-detector)
[![Total Downloads](https://img.shields.io/packagist/dt/sharpapi/php-content-url-detector.svg?style=flat-square)](https://packagist.org/packages/sharpapi/php-content-url-detector)

Check the full documentation on the [Content Url Detector API for PHP API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/urls-detector) page.

---

## Quick Links

| Resource | Link |
|----------|------|
| **Main API Documentation** | [Authorization, Webhooks, Polling & More](https://documenter.getpostman.com/view/31106842/2s9Ye8faUp) |
| **Postman Documentation** | [View Docs](https://documenter.getpostman.com/view/31106842/2sBXVeGsVn) |
| **Product Details** | [SharpAPI.com](https://sharpapi.com/en/catalog/ai/content-marketing-automation/urls-detector) |
| **SDK Libraries** | [GitHub - SharpAPI SDKs](https://github.com/sharpapi) |

---

## Requirements

- PHP >= 8.0

---

## Installation

### Step 1. Install the package via Composer:

```bash
composer require sharpapi/php-content-url-detector
```

### Step 2. Visit [SharpAPI](https://sharpapi.com/) to get your API key.

---
## Laravel Integration

Building a Laravel application? Check the Laravel package version for better integration.

---

## What it does

Detect URLs in text using AI - extracts and validates URLs

---

## Usage
```php
<?php

require __DIR__ . '/vendor/autoload.php';

use SharpAPI\ContentUrl\UrlDetectorClient;
use GuzzleHttp\Exception\GuzzleException;

$apiKey = 'your_api_key_here';
$client = new UrlDetectorClient(apiKey: $apiKey);

try {
    $statusUrl = $client->detectUrls(
        content: 'Your text content here',
        language: 'English'
    );

    // Optional: Configure polling
    $client->setApiJobStatusPollingInterval(10);
    $client->setApiJobStatusPollingWait(180);

    // Fetch results (polls automatically)
    $result = $client->fetchResults($statusUrl);
    $resultData = $result->getResultJson();

    echo $resultData;
} catch (GuzzleException $e) {
    echo "API error: " . $e->getMessage();
}
```

---

## Example Response
```json

{
    "data": {
        "type": "api_job_result",
        "id": "4b9035d5-27ad-401a-ab15-46d398ca7025",
        "attributes": {
            "status": "success",
            "type": "content_detect_urls",
            "result": [
                {
                    "url": "http://example.com",
                    "protocol": "http"
                },
                {
                    "url": "https://example.com",
                    "protocol": "https"
                },
                {
                    "url": "ftp://example.com",
                    "protocol": "ftp"
                },
                {
                    "url": "sftp://example.com",
                    "protocol": "sftp"
                },
                {
                    "url": "ftps://example.com",
                    "protocol": "ftps"
                },
                {
                    "url": "mailto:someone@example.com",
                    "protocol": "mailto"
                },
                {
                    "url": "tel:+1234567890",
                    "protocol": "tel"
                },
                {
                    "url": "file:///C:/path/to/file",
                    "protocol": "file"
                },
                {
                    "url": "ws://example.com",
                    "protocol": "ws"
                },
                {
                    "url": "wss://example.com",
                    "protocol": "wss"
                },
                {
                    "url": "gopher://example.com",
                    "protocol": "gopher"
                },
                {
                    "url": "irc://irc.example.com",
                    "protocol": "irc"
                },
                {
                    "url": "ircs://irc.example.com",
                    "protocol": "ircs"
                },
                {
                    "url": "magnet:?xt=urn:btih:...",
                    "protocol": "magnet"
                },
                {
                    "url": "smb://example.com/share",
                    "protocol": "smb"
                },
                {
                    "url": "nfs://example.com/path",
                    "protocol": "nfs"
                },
                {
                    "url": "ssh://user@example.com",
                    "protocol": "ssh"
                },
                {
                    "url": "rtsp://example.com",
                    "protocol": "rtsp"
                },
                {
                    "url": "vpn://example.com",
                    "protocol": "vpn"
                },
                {
                    "url": "about:blank",
                    "protocol": "about"
                },
                {
                    "url": "chrome://settings",
                    "protocol": "chrome"
                },
                {
                    "url": "edge://settings",
                    "protocol": "edge"
                },
                {
                    "url": "javascript:alert('Hello');",
                    "protocol": "javascript"
                },
                {
                    "url": "ldap://example.com",
                    "protocol": "ldap"
                },
                {
                    "url": "ldaps://example.com",
                    "protocol": "ldaps"
                },
                {
                    "url": "urn:isbn:0451450523",
                    "protocol": "urn"
                },
                {
                    "url": "gemini://example.com",
                    "protocol": "gemini"
                },
                {
                    "url": "sip:user@example.com",
                    "protocol": "sip"
                },
                {
                    "url": "sips:user@example.com",
                    "protocol": "sips"
                },
                {
                    "url": "callto://+1234567890",
                    "protocol": "callto"
                },
                {
                    "url": "web+myapp://example",
                    "protocol": "web+"
                },
                {
                    "url": "ms-word:ofe|u|https://example.com/doc.docx",
                    "protocol": "ms-word"
                },
                {
                    "url": "zoommtg://zoom.us/join?confno=123456789",
                    "protocol": "zoom"
                },
                {
                    "url": "msteams://example.com",
                    "protocol": "msteams"
                },
                {
                    "url": "slack://open?team=example",
                    "protocol": "slack"
                },
                {
                    "url": "itms://itunes.apple.com/...",
                    "protocol": "itms"
                },
                {
                    "url": "maps://?q=1600+Amphitheatre+Parkway",
                    "protocol": "maps"
                },
                {
                    "url": "ms-web://example.com",
                    "protocol": "ms-web"
                },
                {
                    "url": "news:comp.lang.python",
                    "protocol": "news"
                },
                {
                    "url": "nntp://news.example.com",
                    "protocol": "nntp"
                },
                {
                    "url": "intent://scan/#Intent;...",
                    "protocol": "android"
                },
                {
                    "url": "paypal://",
                    "protocol": "paypal"
                },
                {
                    "url": "vnc://example.com",
                    "protocol": "vnc"
                },
                {
                    "url": "tor://example.onion",
                    "protocol": "tor"
                },
                {
                    "url": "ed2k://|file|...",
                    "protocol": "ed2k"
                },
                {
                    "url": "secondlife://Region/128/128/0",
                    "protocol": "second-life"
                },
                {
                    "url": "aaa://",
                    "protocol": "aaas"
                }
            ]
        }
    }
}

```
---

## Links

The endpoint behind this package is retired on 2027-06-16. Learn more about [SharpAPI Content & Marketing Automation APIs](https://sharpapi.com/en/catalog/ai/content-marketing-automation) on SharpAPI.com.

Related APIs on SharpAPI.com:

- [Address Detector API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/address-detector)
- [Spam Detector API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/spam-detector)
- [AI Content Detector API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/ai-content-detector)

SharpAPI is a product of [A2Z WEB PTE. LTD.](https://a2zweb.co/).

---

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

---

## Credits

- [A2Z WEB LTD](https://github.com/a2zwebltd)
- [Dawid Makowski](https://github.com/makowskid)
- Boost your [PHP AI](https://sharpapi.com/) capabilities!

---

## License

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE.md)

> **Deprecated:** the SharpAPI endpoint behind this package stops working on **2027-06-16**. Until then `detectUrls()` keeps working and raises an `E_USER_DEPRECATED` notice. Plan a replacement before that date.

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

---

## Social Media

🚀 For the latest news, tutorials, and case studies, don't forget to follow us on:
- [SharpAPI X (formerly Twitter)](https://x.com/SharpAPI)
- [SharpAPI YouTube](https://www.youtube.com/@SharpAPI)
- [SharpAPI Vimeo](https://vimeo.com/SharpAPI)
- [SharpAPI LinkedIn](https://www.linkedin.com/products/a2z-web-ltd-sharpapicom-automate-with-aipowered-api/)
- [SharpAPI Facebook](https://www.facebook.com/profile.php?id=61554115896974)
