<?php

namespace Sentinal\Scanners\Vulnerabilities;

use Sentinal\Models\Vulnerability;
use Sentinal\Utils\CodeAnalyzer;

class XssScanner
{
    private CodeAnalyzer $analyzer;
    private array $vulnerablePatterns = [
        // Direct output without escaping
        '/\{\{\s*\$[^}]+\s*\}\}/',
        '/\{\{\s*[^}]+\s*\}\}/',
        
        // Unescaped user input in views
        '/->with\s*\(\s*[\'"]\w+[\'"]\s*,\s*\$request->/',
        '/->with\s*\(\s*[\'"]\w+[\'"]\s*,\s*\$_\w+/',
        
        // Direct echo of user input
        '/echo\s+\$request->/',
        '/echo\s+\$_\w+/',
        
        // Unescaped in blade templates
        '/@\{\s*\$[^}]+\s*\}/',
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
                        'xss',
                        'high',
                        $file,
                        $lineNumber,
                        'Potential XSS vulnerability - unescaped user input',
                        trim($lineContent),
                        'Use Laravel\'s built-in XSS protection or escape output with e() helper',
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
        $excludePatterns = [
            '/vendor/',
            '/tests/',
            '/storage/',
            '/node_modules/',
            '/\.git/'
        ];

        foreach ($excludePatterns as $pattern) {
            if (preg_match($pattern, $file)) {
                return false;
            }
        }

        return pathinfo($file, PATHINFO_EXTENSION) === 'php';
    }

    private function findLineNumber(string $content, int $position): int
    {
        $before = substr($content, 0, $position);
        return substr_count($before, "\n") + 1;
    }
}
