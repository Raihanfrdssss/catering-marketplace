<laravel-boost-guidelines>
# AGENTS.md

## Project Overview
Kami Catering is a catering marketplace built with PHP Laravel.

## Required References
Before implementing any feature, read:
- PRD.md — Business and system requirements.
- designme.md — UI and UX guidelines.

## Technology Stack
- PHP Laravel
- MySQL
- Laravel Blade
- Bootstrap
- Vanilla JavaScript
- Laragon for local development
- Git and GitHub

## Mandatory Constraints
- Use Laravel as the primary framework.
- Do not use Filament, Nova, Backpack, or automated CRUD builders.
- Implement application features manually.
- Simulate payment gateway and third-party courier integrations.
- Do not introduce unauthorized dependencies or business rules.

## Architecture Standards
- Follow Laravel MVC and separation of concerns.
- Keep controllers lightweight.
- Implement business logic in service classes.
- Use Form Requests for validation.
- Use middleware and policies for authorization.
- Use Eloquent ORM, migrations, and seeders.
- Use database transactions for financial and quota operations.
- Create reusable Blade components.

## Development Workflow
- Inspect existing code before making changes.
- Follow the implementation sequence defined in PRD.md.
- Complete features end-to-end, not only their UI.
- Reuse existing components and services.
- Test each module before proceeding.
- Fix errors before marking tasks as completed.
- Continue independently unless a material decision or blocker
  requires user clarification.
- Do not ask questions already answered in the project documents.

## Security and Data Integrity
- Never hardcode credentials or secrets.
- Enforce authentication, RBAC, and record ownership.
- Validate all inputs on the server.
- Prevent duplicate payments and negative financial balances.
- Preserve historical transaction snapshots.
- Never reset or delete an existing database without approval.

## UI Standards
- Follow designme.md consistently.
- Use Indonesian for user-facing text.
- Ensure responsive and accessible interfaces.
- Do not create non-functional buttons, fake metrics,
  or placeholder functionality.

## Documentation
- Maintain README.md and CHANGELOG.md.
- Record implementation progress and important decisions.
- Keep database migrations and SQL export up to date.
- Document known limitations honestly.

## Definition of Done
A feature is complete only when:
- Business requirements are satisfied.
- Backend and frontend are integrated.
- Validation and authorization are implemented.
- Error handling is available.
- Relevant tests have passed.
- Documentation is updated.

# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

