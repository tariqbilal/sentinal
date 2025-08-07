<?php

namespace Sentinal\Scanners\Vulnerabilities;

use Sentinal\Models\Vulnerability;
use Sentinal\Utils\CodeAnalyzer;

class AuthenticationScanner
{
    private CodeAnalyzer $analyzer;
    private array $vulnerablePatterns = [
        // Weak authentication checks
        '/if\s*\(\s*\$request->input\s*\(\s*[\'"]is_admin[\'"]\s*\)\s*==\s*1\s*\)/',
        '/if\s*\(\s*\$request->get\s*\(\s*[\'"]admin[\'"]\s*\)\s*==\s*true\s*\)/',
        
        // Missing authentication middleware
        '/Route::get\s*\(\s*[\'"]admin[\'"]/',
        '/Route::post\s*\(\s*[\'"]admin[\'"]/',
        
        // Direct session manipulation
        '/Session::put\s*\(\s*[\'"]user_id[\'"]\s*,\s*\$request->/',
        '/session\s*\(\s*[\'"]user_id[\'"]\s*,\s*\$request->/',
        
        // Weak password validation
        '/->validate\s*\(\s*\$request\s*,\s*\[\s*[\'"]password[\'"]\s*=>\s*[\'"]required[\'"]\s*\]\s*\)/',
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
                        'authentication',
                        'high',
                        $file,
                        $lineNumber,
                        'Weak authentication or authorization check',
                        trim($lineContent),
                        'Use Laravel\'s built-in authentication system and middleware',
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
