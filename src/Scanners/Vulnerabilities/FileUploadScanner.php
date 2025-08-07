<?php

namespace Sentinal\Scanners\Vulnerabilities;

use Sentinal\Models\Vulnerability;
use Sentinal\Utils\CodeAnalyzer;

class FileUploadScanner
{
    private CodeAnalyzer $analyzer;
    private array $vulnerablePatterns = [
        // No file validation
        '/->store\s*\(\s*[\'"]\w+[\'"]\s*\)/',
        '/->move\s*\(\s*[\'"]\w+[\'"]\s*\)/',
        
        // Unsafe file operations
        '/file_put_contents\s*\(\s*\$request->file/',
        '/move_uploaded_file\s*\(\s*\$request->file/',
        
        // No file type checking
        '/->getClientOriginalExtension\s*\(\s*\)/',
        '/->getMimeType\s*\(\s*\)/',
        
        // Direct file access
        '/\$request->file\s*\(\s*[\'"]\w+[\'"]\s*\)->getRealPath\s*\(\s*\)/',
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
                        'file-upload',
                        'medium',
                        $file,
                        $lineNumber,
                        'Unsafe file upload practice',
                        trim($lineContent),
                        'Validate file type, size, and content before storing. Use Laravel\'s validation rules.',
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
