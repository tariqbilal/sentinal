# Installation Guide

## Prerequisites

- PHP 8.3 or higher
- Composer
- Git

## Installation Steps

### 1. Clone the Repository

```bash
git clone <repository-url>
cd sentinal
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Make the Auditor Executable

```bash
chmod +x bin/auditor
```

### 4. Test Installation

```bash
php bin/auditor list-vulnerabilities
```

## Usage Examples

### Basic Security Scan

```bash
# Scan a Laravel project
php bin/auditor scan /path/to/your/laravel/project

# Scan current directory
php bin/auditor scan .
```

### Advanced Scanning Options

```bash
# Generate detailed report
php bin/auditor scan . --report=detailed

# Export to JSON format
php bin/auditor scan . --format=json --output=security-report.json

# Scan specific vulnerability types only
php bin/auditor scan . --vulnerabilities=sql-injection,xss,csrf

# Exclude certain directories
php bin/auditor scan . --exclude=vendor,tests,storage
```

### Check Dependencies

```bash
# Check composer dependencies for vulnerabilities
php bin/auditor check-dependencies /path/to/laravel/project
```

### Generate Reports

```bash
# Generate JSON report
php bin/auditor generate-report . --format=json --output=report.json

# Generate HTML report
php bin/auditor generate-report . --format=html --output=report.html

# Generate CSV report
php bin/auditor generate-report . --format=csv --output=report.csv
```

## What the Auditor Detects

### High Priority Vulnerabilities
- **SQL Injection**: Raw SQL queries with user input
- **XSS**: Unescaped user input in views
- **CSRF**: Missing CSRF protection
- **Authentication Bypass**: Weak authentication checks

### Medium Priority Issues
- **File Upload Security**: Unsafe file upload practices
- **Configuration Security**: Debug mode, weak keys
- **Input Validation**: Missing validation rules

### Low Priority Issues
- **Code Quality**: Best practice violations
- **Deprecated Functions**: Usage of deprecated Laravel methods

## Output Formats

### Console Output
Real-time scanning results with color-coded severity levels.

### JSON Report
Machine-readable format for integration with CI/CD pipelines.

### HTML Report
Detailed web-based report with navigation and filtering.

### CSV Report
Spreadsheet-friendly format for analysis and reporting.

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

## Configuration

Create a `.env` file in the project root:

```env
# Scan settings
SCAN_DEPTH=3
MAX_FILE_SIZE=1048576
EXCLUDE_PATTERNS=vendor,tests,storage

# Report settings
REPORT_FORMAT=html
REPORT_OUTPUT_DIR=reports/

# Security settings
ENABLE_DEPENDENCY_CHECK=true
ENABLE_CVE_CHECK=true
```

## Troubleshooting

### Common Issues

1. **Permission Denied**: Make sure the auditor is executable
   ```bash
   chmod +x bin/auditor
   ```

2. **Missing Dependencies**: Install composer dependencies
   ```bash
   composer install
   ```

3. **PHP Version**: Ensure you're using PHP 8.3+
   ```bash
   php --version
   ```

### Getting Help

- Run `php bin/auditor --help` for command help
- Run `php bin/auditor list-vulnerabilities` to see supported vulnerability types
- Check the logs for detailed error messages

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests
5. Submit a pull request

## License

MIT License - see LICENSE file for details.
