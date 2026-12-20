# Payment simulation

Sign in with an existing teacher account, then open `/teacher/payment-simulation` or use the simulation link on the teacher dashboard.

The simulation runs only when APP_ENV is local (or testing). It never calls Ziina, collects card details, or moves money. Every course uses a fixed demonstration price of AED 100, unrelated to actual tuition.

Choose an unassigned course and simulate failure first: the course remains locked. Retry with a new attempt and choose success: the course is assigned to the current teacher and can be opened. Results are final per attempt; submitting twice does not duplicate enrollment.

Attempts are stored separately in simulated_payments. Successful simulations create actual course_user assignments in the local database. Use a test teacher account; remove test course assignments using the existing administrator assignment screen when finished. Existing assignments are never removed by a failed attempt.

For another local installation, run `php artisan migrate` before trying the page. No Ziina account, API key, or payment configuration is required. This feature is not a live payment integration.

Run checks with `php vendor/phpunit/phpunit/phpunit --filter PaymentSimulationTest --do-not-cache-result`.
