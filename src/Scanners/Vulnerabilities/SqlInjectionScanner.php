<?php

namespace Sentinal\Scanners\Vulnerabilities;

use Sentinal\Models\Vulnerability;
use Sentinal\Utils\CodeAnalyzer;

class SqlInjectionScanner
{
    private CodeAnalyzer $analyzer;
    private array $vulnerablePatterns = [
        // Raw SQL queries with user input
        '/DB::raw\s*\(\s*[\'"]?\s*\$\w+/',
        '/DB::select\s*\(\s*[\'"]?\s*\$\w+/',
        '/DB::update\s*\(\s*[\'"]?\s*\$\w+/',
        '/DB::delete\s*\(\s*[\'"]?\s*\$\w+/',
        '/DB::statement\s*\(\s*[\'"]?\s*\$\w+/',
        
        // Eloquent raw queries
        '/->whereRaw\s*\(\s*[\'"]?\s*\$\w+/',
        '/->orWhereRaw\s*\(\s*[\'"]?\s*\$\w+/',
        '/->havingRaw\s*\(\s*[\'"]?\s*\$\w+/',
        
        // Direct variable interpolation in SQL
        '/[\'"]\s*\.\s*\$\w+\s*\.\s*[\'"]/',
        
        // Common vulnerable patterns
        '/\$request->input\s*\(\s*[\'"]\w+[\'"]\s*\)\s*\.\s*[\'"]/',
        '/\$request->get\s*\(\s*[\'"]\w+[\'"]\s*\)\s*\.\s*[\'"]/',
        '/\$request->query\s*\(\s*[\'"]\w+[\'"]\s*\)\s*\.\s*[\'"]/',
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
                        'sql-injection',
                        'high',
                        $file,
                        $lineNumber,
                        'Potential SQL injection vulnerability detected',
                        trim($lineContent),
                        'Use parameterized queries or Eloquent ORM methods instead of raw SQL with user input',
                        [
                            'pattern' => $pattern,
                            'matched_code' => $match['match'],
                            'context' => $this->getContext($lines, $lineNumber)
                        ]
                    );
                }
            }

            // Check for specific Laravel patterns
            $this->checkLaravelSpecificPatterns($file, $content, $lines, $vulnerabilities);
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

    private function checkLaravelSpecificPatterns(string $file, string $content, array $lines, array &$vulnerabilities): void
    {
        // Check for vulnerable Eloquent patterns
        $eloquentPatterns = [
            '/->where\s*\(\s*[\'"]\w+[\'"]\s*,\s*\$request->/',
            '/->where\s*\(\s*[\'"]\w+[\'"]\s*,\s*\$_\w+/',
            '/->orWhere\s*\(\s*[\'"]\w+[\'"]\s*,\s*\$request->/',
        ];

        foreach ($eloquentPatterns as $pattern) {
            $matches = $this->analyzer->findPatternMatches($content, $pattern);
            
            foreach ($matches as $match) {
                $lineNumber = $this->findLineNumber($content, $match['position']);
                $lineContent = $lines[$lineNumber - 1] ?? '';
                
                $vulnerabilities[] = new Vulnerability(
                    'sql-injection',
                    'medium',
                    $file,
                    $lineNumber,
                    'Potential SQL injection in Eloquent query',
                    trim($lineContent),
                    'Use parameterized queries or validate input before using in queries',
                    [
                        'pattern' => $pattern,
                        'matched_code' => $match['match']
                    ]
                );
            }
        }
    }

    private function findLineNumber(string $content, int $position): int
    {
        $before = substr($content, 0, $position);
        return substr_count($before, "\n") + 1;
    }

    private function getContext(array $lines, int $lineNumber): array
    {
        $context = [];
        $start = max(0, $lineNumber - 3);
        $end = min(count($lines), $lineNumber + 2);

        for ($i = $start; $i < $end; $i++) {
            $context[$i + 1] = $lines[$i];
        }

        return $context;
    }
}
