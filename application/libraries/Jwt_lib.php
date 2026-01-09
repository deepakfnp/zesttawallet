<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jwt_lib {
    
    private $secret = '';
    private $algo = 'HS256';
    
    public function __construct() {
        $this->secret = JWT_SECRET;
    }
    
    /**
     * Encode JWT Token
     */
    public function encode($data, $expiry = JWT_EXPIRY) {
        $header = [
            'alg' => $this->algo,
            'typ' => 'JWT'
        ];
        
        $payload = array_merge($data, [
            'iat' => time(),
            'exp' => time() + $expiry
        ]);
        
        $header_encoded = $this->base64UrlEncode(json_encode($header));
        $payload_encoded = $this->base64UrlEncode(json_encode($payload));
        
        $signature = hash_hmac(
            'sha256',
            $header_encoded . '.' . $payload_encoded,
            $this->secret,
            true
        );
        
        $signature_encoded = $this->base64UrlEncode($signature);
        
        return $header_encoded . '.' . $payload_encoded . '.' . $signature_encoded;
    }
    
    /**
     * Decode JWT Token
     */
    public function decode($token) {
        try {
            $parts = explode('.', $token);
            
            if (count($parts) != 3) {
                return FALSE;
            }
            
            $header = json_decode($this->base64UrlDecode($parts[0]), true);
            $payload = json_decode($this->base64UrlDecode($parts[1]), true);
            $signature = $this->base64UrlDecode($parts[2]);
            
            // Verify signature
            $valid_signature = hash_hmac(
                'sha256',
                $parts[0] . '.' . $parts[1],
                $this->secret,
                true
            );
            
            if ($signature !== $valid_signature) {
                return FALSE;
            }
            
            // Check expiry
            if (isset($payload['exp']) && $payload['exp'] < time()) {
                return FALSE;
            }
            
            return $payload;
            
        } catch (Exception $e) {
            return FALSE;
        }
    }
    
    /**
     * Verify Token Format & Expiry
     */
    public function verify($token) {
        return $this->decode($token) !== FALSE;
    }
    
    /**
     * Get Payload without signature verification
     */
    public function getPayload($token) {
        try {
            $parts = explode('.', $token);
            if (count($parts) != 3) return FALSE;
            return json_decode($this->base64UrlDecode($parts[1]), true);
        } catch (Exception $e) {
            return FALSE;
        }
    }
    
    private function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    
    private function base64UrlDecode($data) {
        return base64_decode(strtr($data, '-_', '+/') . str_repeat('=', 3 - (3 + strlen($data)) % 4));
    }
}
?>