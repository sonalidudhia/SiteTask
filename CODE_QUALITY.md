# Code Quality Standards

## Overview

This project follows strict code quality standards to ensure maintainability, type safety, and comprehensive test coverage.

## Tools & Configuration

### 1. **Laravel Pint** - Code Style Formatter
- **Config**: `pint.json`
- **Rules**: PSR-12 with Laravel preset + strict types declaration
- **Commands**:
  ```bash
  composer lint          # Fix code style issues
  composer lint:check    # Check code style without fixing
  ```

### 2. **PHPStan** - Static Analysis
- **Config**: `phpstan.neon`
- **Level**: 6 (strict)
- **Commands**:
  ```bash
  composer analyse           # Run static analysis
  composer analyse:baseline  # Generate baseline for ignoring known issues
  ```

### 3. **PHPUnit** - Testing Framework
- **Config**: `phpunit.xml`
- **Suites**: Unit Tests, Feature Tests, Integration Tests
- **Commands**:
  ```bash
  composer test           # Run all tests
  composer test:unit      # Run unit tests only
  composer test:feature   # Run feature tests only
  ```

## Code Standards

### Type Safety Requirements

All PHP files must include:

```php
<?php

declare(strict_types=1);

namespace App\...;
```

### Type Hints

1. **All method parameters** must have type hints:
   ```php
   public function process(string $title, int $priority): void
   ```

2. **All method return types** must be declared:
   ```php
   public function getData(): array
   public function getUser(): ?User
   ```

3. **All properties** must have documented types in docblocks or modern PHP types:
   ```php
   private string $name;
   private ?Project $project;
   private array $data;
   ```

### PSR-12 Compliance

- 4 spaces for indentation
- Single quotes for strings (unless interpolation needed)
- Proper spacing around operators
- One statement per line
- Proper brace placement

## Running Quality Checks

### Check All Quality Metrics
```bash
composer quality
```

This runs:
1. Linting check (code style)
2. Static analysis (type safety)
3. All tests (functionality)

### Auto-Fix Issues
```bash
composer fix
```

This runs:
1. Linting with auto-fix
2. All tests

### Step by Step

```bash
# Check code style
composer lint:check

# Check type safety
composer analyse

# Run tests
composer test
```

## Pre-Commit Hook (Optional)

To automatically run checks before committing, create `.git/hooks/pre-commit`:

```bash
#!/bin/bash
set -e

composer lint:check || {
    echo "Linting failed. Run 'composer lint' to fix."
    exit 1
}

composer analyse || {
    echo "Static analysis failed."
    exit 1
}

composer test || {
    echo "Tests failed."
    exit 1
}
```

Make it executable:
```bash
chmod +x .git/hooks/pre-commit
```

## Testing Guidelines

### Test Structure
- **Unit Tests**: Test individual methods/classes in isolation (`tests/Unit/`)
- **Feature Tests**: Test full request/response cycles (`tests/Feature/`)
- **Integration Tests**: Test multiple components together

### Test Naming Convention
```php
// Unit test for model validation
class UserModelTest extends TestCase { }

// Feature test for controller action
class CreateTaskControllerTest extends TestCase { }

// Policy authorization test
class TaskPolicyTest extends TestCase { }
```

### Test Coverage Expectations

All public methods should have test coverage:
- ✅ Happy path scenarios
- ✅ Error/exception scenarios
- ✅ Edge cases
- ✅ Authorization/permission checks

## CI/CD Integration

Tests and linting should run on:
- Pre-commit (optional local hook)
- Pull requests (GitHub Actions)
- Before deployment

## Common Issues & Solutions

### Issue: "Undefined method 'user'" in static analysis
**Solution**: Ensure relationships are properly typed in models:
```php
public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}
```

### Issue: Type mismatch errors
**Solution**: Add proper return type hints and use nullable types:
```php
public function find(int $id): ?Task
{
    return Task::find($id);
}
```

### Issue: Code style mismatch
**Solution**: Run `composer lint` to auto-fix
```bash
composer lint
```

## Resources

- [Laravel Pint Documentation](https://laravel.com/docs/pint)
- [PHPStan Documentation](https://phpstan.org/)
- [PHPUnit Documentation](https://phpunit.de/)
- [PSR-12 Coding Standard](https://www.php-fig.org/psr/psr-12/)

## Next Steps

1. ✅ Code quality tools configured
2. ⏳ Add strict types to all models
3. ⏳ Add type hints to all controllers
4. ⏳ Create comprehensive test suite
5. ⏳ Set up CI/CD pipelines
