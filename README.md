# Xnuva Authentication Module

A reusable, framework-independent native PHP security library for web applications. MIT licensed.

## Initial implementation (0.1.0-dev)

The first independently versioned component is a session-bound arithmetic security challenge for login and registration. It provides random addition, subtraction and multiplication questions, a ten-minute lifetime, purpose separation and single-use validation on both success and failure. It requires PHP 8.1+ and an active server-side PHP session.

This is a supplemental anti-spam measure, not a reliable proof of human identity. Retain existing rate limits, CSRF controls, password verification, email verification and any stronger bot challenge already in use.

## Integration

```php
require_once '/path/to/src/ArithmeticChallenge.php';
use Xnuva\Authentication\ArithmeticChallenge;

// In the existing HTTPS session, after session_start():
$question = ArithmeticChallenge::issue('login');
// Render the escaped question in the form; never render its answer.
// During POST processing, after CSRF verification:
$humanVerified = ArithmeticChallenge::consume('login', $_POST['security_answer'] ?? null);
// Pass the boolean to the application's rate-limited login handler.
// Reject the attempt unless the challenge AND existing credentials are valid.
```

Use `registration` for a registration challenge. Issue only when rendering the corresponding form. Generating a new question replaces the previous question for that purpose in the same session; multiple tabs may require a refresh. Do not issue the challenge again before validating the submitted answer. The host application owns secure session initialization, cookie policy, authentication and all database actions. Do not use this module as a standalone account system.

Pin the module to a reviewed commit and vendor the exact source (or use a pinned dependency). Never fetch executable code at request time.

## Local qualification

```sh
php -l src/ArithmeticChallenge.php
php -l tests/arithmetic-challenge.php
php tests/arithmetic-challenge.php
```

Independent review and host-application integration qualification are still required before production acceptance.

## Roadmap

Reusable rate-limit adapters, CSRF helpers, password policy, email verification and secure session helpers may be developed separately. These are not implemented in this initial candidate. Applications retain their existing safeguards until independently qualified replacements exist.

No credentials, member records, database configuration or payment logic belong in this repository.

## AUTH-02 (0.2.0-dev)

UsernamePolicy, PasswordSecurity, RecoveryCodes and AttemptKeys are implemented as independent native primitives. See docs/identity-recovery.md. Persistent counters, account transactions and session invalidation remain the host application's responsibility. Run php tests/identity-recovery.php in addition to the existing arithmetic suite. No external authentication or email required.
