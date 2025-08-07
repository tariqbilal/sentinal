<?php

namespace Sentinal\Scanners\Vulnerabilities;

use Sentinal\Models\Vulnerability;
use Sentinal\Utils\CodeAnalyzer;

class ConfigurationScanner
{
    private CodeAnalyzer $analyzer;
    private array $vulnerablePatterns = [
        // Debug mode enabled
        '/APP_DEBUG\s*=\s*true/',
        '/debug\s*=\s*true/',
        
        // Weak encryption keys
        '/APP_KEY\s*=\s*[\'"]base64:[\'"]/',
        '/APP_KEY\s*=\s*[\'"]\w{32}[\'"]/',
        
        // Exposed sensitive data
        '/DB_PASSWORD\s*=\s*[\'"]\w+[\'"]/',
        '/MAIL_PASSWORD\s*=\s*[\'"]\w+[\'"]/',
        
        // Insecure session configuration
        '/SESSION_DRIVER\s*=\s*[\'"]file[\'"]/',
        '/SESSION_SECURE_COOKIE\s*=\s*false/',
    ];

    public function __construct()
    {
        $this->analyzer = new CodeAnalyzer();
    }

    public function scan(array $files): array
    {
        $vulnerabilities = [];

        foreach ($files as $file) {
            if (!$this->shouldScanFile($file)) {
                continue;
            }

            $content = file_get_contents($file);
            $lines = explode("\n", $content);

            foreach ($this->vulnerablePatterns as $pattern) {
                $matches = $this->analyzer->findPatternMatches($content, $pattern);
                
                foreach ($matches as $match) {
                    $lineNumber = $this->findLineNumber($content, $match['position']);
                    $lineContent = $lines[$lineNumber - 1] ?? '';
                    
                    $vulnerabilities[] = new Vulnerability(
                        'configuration',
                        'medium',
                        $file,
                        $lineNumber,
                        'Security configuration issue',
                        trim($lineContent),
                        'Review and secure configuration settings',
                        [
                            'pattern' => $pattern,
                            'matched_code' => $match['match']
                        ]
                    );
                }
            }
        }

        return $vulnerabilities;
    }

    private function shouldScanFile(string $file): bool
    {
        $includePatterns = [
            '/\.env$/',
            '/config\/app\.php$/',
            '/config\/session\.php$/',
            '/config\/database\.php$/'
        ];

        foreach ($includePatterns as $pattern) {
            if (preg_match($pattern, $file)) {
                return true;
            }
        }

        return false;
    }

    private function findLineNumber(string $content, int $position): int
    {
        $before = substr($content, 0, $position);
        return substr_count($before, "\n") + 1;
    }
}
