<?php

namespace Sentinal\Scanners\Vulnerabilities;

use Sentinal\Models\Vulnerability;
use Sentinal\Utils\CodeAnalyzer;

class CsrfScanner
{
    private CodeAnalyzer $analyzer;
    private array $vulnerablePatterns = [
        // Missing CSRF token in forms
        '/<form[^>]*>(?!.*@csrf)/',
        '/<form[^>]*>(?!.*_token)/',
        
        // AJAX requests without CSRF token
        '/\$.ajax\s*\(\s*\{[^}]*url\s*:/',
        '/fetch\s*\(\s*[\'"]\w+[\'"]/',
        
        // Routes without CSRF protection
        '/Route::post\s*\(\s*[\'"]\w+[\'"]/',
        '/Route::put\s*\(\s*[\'"]\w+[\'"]/',
        '/Route::patch\s*\(\s*[\'"]\w+[\'"]/',
        '/Route::delete\s*\(\s*[\'"]\w+[\'"]/',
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
                        'csrf',
                        'high',
                        $file,
                        $lineNumber,
                        'Missing CSRF protection',
                        trim($lineContent),
                        'Add @csrf directive to forms or include CSRF token in AJAX requests',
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

        return in_array(pathinfo($file, PATHINFO_EXTENSION), ['php', 'blade.php']);
    }

    private function findLineNumber(string $content, int $position): int
    {
        $before = substr($content, 0, $position);
        return substr_count($before, "\n") + 1;
    }
}
