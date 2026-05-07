# Pluggable Outbound Channel

A Laravel-based outbound messaging system demonstrating clean architecture, provider abstraction, asynchronous processing, retry-safe queues, idempotency, and configuration-driven integrations.

---

# Features

- Authenticated API endpoints using Laravel Sanctum
- Outbound message dispatching
- Asynchronous queue processing
- Multiple provider implementations
- Config-driven provider switching
- Retry-safe queued jobs
- Idempotent message delivery
- Centralized logging for provider interactions
- Request validation using Form Requests
- API Resource responses
- Feature test coverage
- Clean service-oriented architecture

---

# Tech Stack

- PHP 8.2+
- Laravel 12
- PostgreSQL
- Laravel Sanctum
- Laravel Queues

---

# Architecture Overview

The application follows a clean and modular structure:

- Controllers are thin and only coordinate requests
- Business logic lives in service classes
- External providers are abstracted behind contracts
- Providers are interchangeable via configuration
- Background processing is handled using queues
- Side-effects are asynchronous and retry-safe
- Logging is centralized
- Idempotency prevents duplicate sends

---

# Project Structure

```txt
app/
├── Contracts/
│   └── MessageProvider.php
│
├── Services/
│   └── MessageDispatcher.php
│
├── Providers/
│   └── Messaging/
│       ├── MockSmsProvider.php
│       └── NullSmsProvider.php
│
├── Jobs/
│   └── SendMessageJob.php
│
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   └── MessageController.php
│   │
│   ├── Requests/
│   │   └── StoreMessageRequest.php
│   │
│   └── Resources/
│       └── MessageResource.php
│
├── Models/
│   └── Message.php
│
config/
└── messaging.php