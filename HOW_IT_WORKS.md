# How Sentinal Laravel Security Auditor Works

## Overview

Sentinal is a **standalone security auditing tool** (not a Laravel package) that can scan any Laravel application for security vulnerabilities. It's designed to be run from the command line and can analyze Laravel projects without requiring any modifications to the target application.

## Architecture

### Core Components

1. **SecurityScanner** - Main orchestrator that coordinates all vulnerability scanners
2. **Vulnerability Scanners** - Specialized classes for each vulnerability type:
   - `SqlInjectionScanner` - Detects SQL injection vulnerabilities
   - `XssScanner` - Detects cross-site scripting vulnerabilities
   - `CsrfScanner` - Detects missing CSRF protection
   - `AuthenticationScanner` - Detects authentication bypass issues
   - `FileUploadScanner` - Detects unsafe file upload practices
   - `ConfigurationScanner` - Detects security configuration issues

3. **FileFinder** - Locates PHP files in Laravel projects
4. **CodeAnalyzer** - Provides pattern matching and code analysis utilities
5. **Models** - Data structures for vulnerabilities and scan results

## How It Works

### 1. File Discovery
```php
$fileFinder = new FileFinder($projectPath);
$files = $fileFinder->findPhpFiles();
```
- Scans the Laravel project directory
- Excludes vendor, tests, storage, and other non-application files
- Focuses on controllers, models, routes, and configuration files

### 2. Vulnerability Detection
Each scanner uses regex patterns to detect vulnerable code:

**SQL Injection Example:**
```php
// Pattern: /DB::select\s*\(\s*[\'"]?\s*\$\w+/
// Detects: DB::select("SELECT * FROM users WHERE name = '$userInput'")
```

**XSS Example:**
```php
// Pattern: /\{\{\s*\$[^}]+\s*\}\}/
// Detects: {{ $userData }} (unescaped output)
```

### 3. Report Generation
- Creates detailed reports with file paths and line numbers
- Categorizes vulnerabilities by severity (high, medium, low)
- Provides specific recommendations for fixes
- Supports multiple output formats (console, JSON, HTML, CSV)

## Usage Examples

### Basic Scan
```bash
# Scan a Laravel project
php bin/auditor scan /path/to/laravel/project

# Output:
🔴 sql-injection (high)
   File: app/Http/Controllers/UserController.php:18
   Description: Direct variable interpolation in SQL query
   Code: $users = DB::select("SELECT * FROM users WHERE name LIKE '%$searchTerm%'");
   Recommendation: Use parameterized queries or Eloquent ORM methods
```

### Advanced Options
```bash
# Generate JSON report
php bin/auditor scan . --format=json --output=security-report.json

# Scan specific vulnerability types
php bin/auditor scan . --vulnerabilities=sql-injection,xss

# Exclude directories
php bin/auditor scan . --exclude=vendor,tests,storage
```

### Check Dependencies
```bash
# Check composer dependencies for known vulnerabilities
php bin/auditor check-dependencies /path/to/laravel/project
```

## What It Detects

### High Priority Vulnerabilities
- **SQL Injection**: Raw SQL queries with user input
- **XSS**: Unescaped user input in views
- **CSRF**: Missing CSRF protection on forms/routes
- **Authentication Bypass**: Weak authentication checks

### Medium Priority Issues
- **File Upload Security**: No file type validation
- **Configuration Security**: Debug mode enabled, weak keys

### Low Priority Issues
- **Code Quality**: Best practice violations
- **Deprecated Functions**: Usage of deprecated Laravel methods

## Integration with CI/CD

### GitHub Actions Example
```yaml
name: Security Audit
on: [push, pull_request]
jobs:
  security-audit:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.3'
      - name: Install Composer
        run: composer install
      - name: Run Security Audit
        run: php bin/auditor scan . --format=json --output=security-report.json
      - name: Upload Report
        uses: actions/upload-artifact@v3
        with:
          name: security-report
          path: security-report.json
```

## Key Features

### 1. Non-Intrusive
- No need to modify the target Laravel application
- Can scan any Laravel project without installation
- Works with existing codebases

### 2. Comprehensive Coverage
- Scans all PHP files in the application
- Detects multiple vulnerability types
- Provides detailed context and recommendations

### 3. Multiple Output Formats
- **Console**: Real-time colored output
- **JSON**: Machine-readable for CI/CD integration
- **HTML**: Detailed web-based reports
- **CSV**: Spreadsheet-friendly format

### 4. Configurable
- Can focus on specific vulnerability types
- Exclude directories from scanning
- Customizable scan depth and file size limits

## Example Vulnerabilities Detected

### SQL Injection
```php
// VULNERABLE CODE
$search = $request->input('search');
$users = DB::select("SELECT * FROM users WHERE name LIKE '%$search%'");

// RECOMMENDED FIX
$users = DB::select("SELECT * FROM users WHERE name LIKE ?", ['%' . $search . '%']);
// OR
$users = User::where('name', 'like', '%' . $search . '%')->get();
```

### XSS Vulnerability
```php
// VULNERABLE CODE
return view('user.profile', ['userData' => $userData]);

// RECOMMENDED FIX
return view('user.profile', ['userData' => e($userData)]);
// OR use Laravel's built-in XSS protection
```

### Missing CSRF Protection
```php
// VULNERABLE CODE
Route::post('/update', [UserController::class, 'update']);

// RECOMMENDED FIX
Route::post('/update', [UserController::class, 'update'])->middleware('web');
// Add @csrf directive to forms
```

## Benefits

1. **Early Detection**: Find vulnerabilities before they reach production
2. **Comprehensive**: Covers multiple security aspects
3. **Actionable**: Provides specific recommendations for fixes
4. **Integrable**: Works with existing development workflows
5. **Educational**: Helps developers understand security best practices

## Getting Started

1. **Install**: `composer install`
2. **Test**: `php bin/auditor list-vulnerabilities`
3. **Scan**: `php bin/auditor scan /path/to/laravel/project`
4. **Report**: `php bin/auditor scan . --format=json --output=report.json`

The auditor is now ready to help secure your Laravel applications!
