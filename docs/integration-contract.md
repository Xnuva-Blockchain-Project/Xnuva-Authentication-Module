# Integration contract

- PHP 8.1+, active host-managed server-side session, HTTPS. Session identifiers and answers must never be exposed to client code.
- `ArithmeticChallenge::issue(string $purpose): string` accepts only login or registration and returns a displayable question.
- `ArithmeticChallenge::consume(string $purpose, mixed $response): bool` consumes the current challenge even for an invalid response; absent, expired, future-dated, malformed or incorrect responses fail closed.
- The host must escape the question, require CSRF protection, retain rate limits for failed attempts, reject false validation results before credential acceptance or email delivery, and issue a fresh question on rendering.
- Challenges of distinct purposes cannot consume one another. Sessions must not be shared across unrelated applications. PHP session locking should be retained through challenge consumption.
- No network access, external dependencies, database schema or credential storage.
- Do not confuse arithmetic challenges with protection against automated solvers. Keep layered anti-abuse measures.
- Version 0.1.0-dev is source-ready, not a production certification.
