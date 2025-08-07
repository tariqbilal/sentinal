<?php

namespace Sentinal\Utils;

class CodeAnalyzer
{
    public function findPatternMatches(string $content, string $pattern): array
    {
        $matches = [];
        preg_match_all($pattern, $content, $foundMatches, PREG_OFFSET_CAPTURE);
        
        if (!empty($foundMatches[0])) {
            foreach ($foundMatches[0] as $match) {
                $matches[] = [
                    'match' => $match[0],
                    'position' => $match[1]
                ];
            }
        }
        
        return $matches;
    }

    public function findFunctionCalls(string $content, string $functionName): array
    {
        $pattern = '/\b' . preg_quote($functionName) . '\s*\(/';
        return $this->findPatternMatches($content, $pattern);
    }

    public function findVariableUsage(string $content, string $variableName): array
    {
        $pattern = '/\$' . preg_quote($variableName) . '\b/';
        return $this->findPatternMatches($content, $pattern);
    }

    public function extractStringLiterals(string $content): array
    {
        $pattern = '/[\'"]([^\'"]*)[\'"]/';
        return $this->findPatternMatches($content, $pattern);
    }

    public function findClassUsage(string $content, string $className): array
    {
        $pattern = '/\b' . preg_quote($className) . '\b/';
        return $this->findPatternMatches($content, $pattern);
    }

    public function getLineContent(string $content, int $lineNumber): string
    {
        $lines = explode("\n", $content);
        return $lines[$lineNumber - 1] ?? '';
    }

    public function getContextLines(string $content, int $lineNumber, int $context = 3): array
    {
        $lines = explode("\n", $content);
        $start = max(0, $lineNumber - $context - 1);
        $end = min(count($lines), $lineNumber + $context);
        
        $contextLines = [];
        for ($i = $start; $i < $end; $i++) {
            $contextLines[$i + 1] = $lines[$i];
        }
        
        return $contextLines;
    }

    public function isInComment(string $content, int $position): bool
    {
        $before = substr($content, 0, $position);
        $lines = explode("\n", $before);
        $currentLine = end($lines);
        
        // Check for single line comment
        if (preg_match('/\/\/.*$/', $currentLine)) {
            return true;
        }
        
        // Check for multi-line comment
        $beforeContent = substr($content, 0, $position);
        $commentStart = strrpos($beforeContent, '/*');
        $commentEnd = strrpos($beforeContent, '*/');
        
        if ($commentStart !== false && ($commentEnd === false || $commentEnd < $commentStart)) {
            return true;
        }
        
        return false;
    }

    public function isInString(string $content, int $position): bool
    {
        $before = substr($content, 0, $position);
        $singleQuotes = substr_count($before, "'") - substr_count($before, "\\'");
        $doubleQuotes = substr_count($before, '"') - substr_count($before, '\\"');
        
        return ($singleQuotes % 2 === 1) || ($doubleQuotes % 2 === 1);
    }
}
