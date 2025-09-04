<?php

namespace App\Controllers;

use CodeIgniter\API\ResponseTrait;

class MapTiles extends BaseController
{
    use ResponseTrait;

    /**
     * POST /tax-mapping/tiles/session
     * Create (or return cached) Map Tiles API session token.
     *
     * Accepts JSON body with fields per Google Map Tiles API createSession:
     * - mapType: roadmap|satellite|terrain|streetview (default: roadmap)
     * - language: IETF tag like en-US (default: from Accept-Language or en-US)
     * - region: CLDR region like PH (default: PH)
     * Optional:
     * - imageFormat: jpeg|png
     * - scale: scaleFactor1x|scaleFactor2x|scaleFactor4x
     * - highDpi: bool
     * - overlay: bool
     * - layerTypes: array of layerRoadmap|layerStreetview|layerTraffic
     * - styles: array (valid only for roadmap)
     * - forceRefresh: bool to bypass cache
     */
    public function createSession()
    {
        $input = $this->request->getJSON(true) ?? [];

        $allowedMapTypes = ['roadmap', 'satellite', 'terrain', 'streetview'];
        $mapType = strtolower($input['mapType'] ?? 'roadmap');
        if (!in_array($mapType, $allowedMapTypes, true)) {
            return $this->failValidationErrors('Invalid mapType. Allowed: roadmap, satellite, terrain, streetview');
        }

        $language = $input['language'] ?? ($this->request->getHeaderLine('Accept-Language') ?: 'en-US');
        $region = strtoupper($input['region'] ?? 'PH');

        $sessionRequest = [
            'mapType'  => $mapType,
            'language' => $language,
            'region'   => $region,
        ];

        // Optional simple flags/values
        foreach (['imageFormat', 'scale', 'highDpi', 'overlay'] as $k) {
            if (array_key_exists($k, $input)) {
                $sessionRequest[$k] = $input[$k];
            }
        }
        // Optional arrays
        if (!empty($input['layerTypes']) && is_array($input['layerTypes'])) {
            $sessionRequest['layerTypes'] = array_values($input['layerTypes']);
        }
        if (!empty($input['styles']) && is_array($input['styles'])) {
            $sessionRequest['styles'] = $input['styles'];
        }

        // If terrain, layerRoadmap is required
        if ($mapType === 'terrain') {
            $lt = $sessionRequest['layerTypes'] ?? [];
            if (!in_array('layerRoadmap', $lt, true)) {
                $lt[] = 'layerRoadmap';
                $sessionRequest['layerTypes'] = $lt;
            }
        }

        // Cache by fingerprint of request options
        $fingerprint = 'tiles_session_' . md5(json_encode($sessionRequest));
        $forceRefresh = filter_var($input['forceRefresh'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $cache = \Config\Services::cache();
        if ($cache && !$forceRefresh) {
            $cached = $cache->get($fingerprint);
            if (is_array($cached) && !empty($cached['expiry'])) {
                // If expiry is at least 60s in the future, reuse
                if ((int) $cached['expiry'] > (time() + 60)) {
                    return $this->respond($cached);
                }
            }
        }

        // API key from environment (.env)
        $apiKey = getenv('GOOGLE_MAPS_API_KEY') ?: '';
        if (!$apiKey) {
            return $this->failServerError('Missing GOOGLE_MAPS_API_KEY. Set it in your environment or App config.');
        }

        $url = 'https://tile.googleapis.com/v1/createSession?key=' . rawurlencode($apiKey);

        $client = \Config\Services::curlrequest([
            'timeout' => 10,
        ]);

        $attempts = 0;
        $delay = 0.25; // seconds
        $lastError = null;

        while ($attempts < 3) {
            try {
                $response = $client->post($url, [
                    'headers' => ['Content-Type' => 'application/json'],
                    'json'    => $sessionRequest,
                ]);
                $status = $response->getStatusCode();
                $body   = $response->getBody();
                $data   = json_decode($body, true) ?? [];

                if ($status >= 200 && $status < 300 && !isset($data['error'])) {
                    // Cache until expiry (minus 60s) with an upper bound
                    $ttl = 86400; // default 1 day
                    if (!empty($data['expiry'])) {
                        $ttl = max(0, ((int) $data['expiry']) - time() - 60);
                        // Safety cap at ~13 days
                        $ttl = min($ttl, 60 * 60 * 24 * 13);
                    }
                    // Include convenience fields for clients
                    $data['mapType'] = $mapType;
                    $data['tileUrl'] = 'https://tile.googleapis.com/v1/2d/tiles';
                    if ($cache && $ttl > 0) {
                        $cache->save($fingerprint, $data, $ttl);
                    }
                    return $this->respond($data);
                }

                // Upstream error payload
                if (isset($data['error'])) {
                    $code = (int) ($data['error']['code'] ?? $status);
                    $msg  = (string) ($data['error']['message'] ?? 'Upstream error');
                    return $this->fail($msg, $code, 'GOOGLE_ERROR');
                }

                $lastError = new \RuntimeException('Unexpected response from Google: HTTP ' . $status);
            } catch (\Throwable $e) {
                $lastError = $e;
            }

            // exponential backoff
            usleep((int) ($delay * 1e6));
            $delay *= 2;
            $attempts++;
        }

        $detail = $lastError ? (' Detail: ' . $lastError->getMessage()) : '';
        return $this->failServerError('Failed to create Google Map Tiles session.' . $detail);
    }
}
