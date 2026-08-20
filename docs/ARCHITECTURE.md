# Kandura architecture guide

## Purpose and scope

This guide describes the architecture present in the `Kandura-16` release. It is intended to help contributors understand system boundaries before changing application behavior, integrations, or deployment configuration. It describes the repository as implemented and does not imply that every third-party integration is configured in every environment.

## System context

Kandura has three primary user-facing surfaces: the customer React application, the Laravel web portal for operational users, and a versioned Laravel customer API. The Laravel application is the source of truth for authorization, business operations, persistence, invoices, and external-service integrations.

```mermaid
flowchart TB
    Customer[Customer]
    Operator[Administrator / operator]
    SPA[React customer app]
    Portal[Laravel operations portal]
    API[Laravel customer API\n/api/v1]
    Domain[Laravel domain services\ncontrollers, policies, permissions]
    DB[(MySQL)]
    Files[Object storage]
    Stripe[Stripe]
    Firebase[Firebase / FCM]
    Queue[Queue worker]

    Customer --> SPA
    Operator --> Portal
    SPA --> API
    Portal --> Domain
    API --> Domain
    Domain --> DB
    Domain --> Files
    Domain --> Stripe
    Domain --> Firebase
    Domain --> Queue
```

| Layer | Main technologies | Responsibility |
| --- | --- | --- |
| Customer application | React 19, React Router, Axios, Tailwind utilities | Customer landing page, sign-in state, dashboard, and calls to the Laravel API. |
| Operations portal | Laravel Blade routes and Vite-built assets | Administrative workflows, reporting, and browser-based operations. |
| API layer | Laravel routes, controllers, Passport guard, throttling | Stable `/api/v1` contract for customer account and shop workflows. |
| Domain and authorization | Laravel, Spatie Permission | Application services, authorization checks, roles, and granular permissions. |
| Persistence and media | MySQL, Laravel filesystem, S3-compatible adapter | Relational application data and media/file storage. |
| Integrations | Stripe, Firebase, UltraMsg, PDF and spreadsheet packages | Payments, notifications, messaging, invoices, and exports. |

## Application boundaries

### Laravel backend

The Laravel application is rooted at the repository root. It serves both `web.php` routes for the operations portal and `api.php` routes for customer integrations. Database schema changes belong in `database/migrations`; baseline roles, accounts, locations, and design configuration are provisioned through `database/seeders`.

The backend distinguishes administrative browser access from customer API access. The `admin` and `web` guards serve administrative users, while `customer` and `api` guards use Laravel Passport for customer API workflows. Changes to authorization should be reviewed with the applicable middleware, permission enum, seeder definitions, and consuming UI together.

### Customer React application

The React application resides in [`../frontend`](../frontend) and owns client-side navigation and user-session state. Its API client receives the backend URL from `REACT_APP_API_URL`, attaches a bearer token from browser storage, and directs unauthenticated users back to the public experience when a `401` response is received.

The customer app currently exposes routes for `/`, `/dashboard`, and `/admin/showcase`. The latter two are protected client routes. Backend authorization remains authoritative: client-side protection is only a user-experience control and must not be treated as a replacement for API middleware.

### Operations portal

The operations portal is implemented inside the Laravel application. It centralizes workflows for analytics, sales, designs, design options, coupons, orders, invoices, customers, administrative users, wallets, roles, permissions, and notifications. These routes are protected by administrative middleware and should be managed as a distinct surface from the customer API.

## Request and identity flows

### Customer API request

```mermaid
sequenceDiagram
    participant U as Customer
    participant R as React app
    participant A as Laravel API
    participant P as Passport + permissions
    participant D as Database

    U->>R: Signs in or registers
    R->>A: POST /api/v1/auth/login
    A-->>R: Token and customer payload
    R->>A: Protected request with Bearer token
    A->>P: Authenticate customer and evaluate permission
    P->>D: Resolve identity / permission context
    D-->>P: Authorized resource context
    P-->>A: Allow or deny request
    A-->>R: API response
```

Public registration and login are rate-limited with the `auth_strict` throttle. Authenticated customer endpoints apply the `auth:customer` middleware and API throttling; individual operations then add permission middleware. Therefore, adding an endpoint requires a conscious decision about all three controls: authentication, rate limiting, and domain permission.

### Administrative web request

```mermaid
sequenceDiagram
    participant O as Operator
    participant W as Web browser
    participant L as Laravel web routes
    participant M as Admin middleware
    participant D as Database

    O->>W: Opens an operations page
    W->>L: Browser request and session cookie
    L->>M: Verify admin session and access
    M->>D: Load relevant state
    D-->>L: Authorized data
    L-->>W: Rendered portal view
```

## API ownership and versioning

Customer endpoints are versioned using the `/api/v1` prefix. Maintain backward compatibility within an existing major API version wherever practical. If an incompatible contract change is needed, document the migration path first and create a new versioned route group rather than silently changing behavior expected by mobile or browser clients.

| Endpoint group | Responsibility | Primary controls |
| --- | --- | --- |
| `/api/v1/auth` | Customer registration, login, and logout | Strict throttling; customer authentication for logout. |
| `/api/v1/account` | Profile, wallet, addresses, invoices, notifications | Customer guard, API throttle, resource permissions. |
| `/api/v1/shop` | Designs, orders, and reviews | Customer guard, API throttle, ownership/action permissions. |
| `/api/v1/fcm-token` | Device-token lifecycle | Customer guard and notification-device-token permission. |

Detailed endpoints are maintained in the [API guide](./API.md). The request collection under [`../storage/postman`](../storage/postman) is the practical companion for manual request verification.

## Data and integration boundaries

| Boundary | Data or event | Engineering expectation |
| --- | --- | --- |
| MySQL | Customers, administrators, roles, orders, designs, wallet and invoice records | Apply schema changes through migrations and provide safe data migration plans for production. |
| Object storage | Media and uploaded assets | Store only stable references in the database; scope bucket access to the application. |
| Stripe | Payment workflow data | Keep secret keys server-side; validate webhooks with signature verification before mutating order or payment state. |
| Firebase / FCM | Device tokens and push messages | Protect service credentials, remove stale tokens, and treat push payloads as non-sensitive by default. |
| Signed invoice download | Time-bound document URL | Do not publish or log signed URLs unnecessarily; preserve existing signing and throttle middleware. |
| Queue worker | Deferred background work | Run a supervised worker in non-local environments and monitor retries/failures. |

## Local development topology

A normal local environment runs a MySQL service, the Laravel HTTP server, a queue listener, Vite for Laravel assets, and optionally the React application. The root `composer run dev` script starts the Laravel server, queue listener, and root Vite process concurrently. The React workspace has its own dependency installation and process lifecycle.

| Process | Typical local command | Default purpose |
| --- | --- | --- |
| Laravel HTTP server | `php artisan serve` | Backend, API, and operations portal. |
| Queue listener | `php artisan queue:listen --tries=1` | Development processing of queued jobs. |
| Laravel Vite | `npm run dev` | Development compilation of root assets. |
| React app | `cd frontend && npm start` | Customer SPA development server. |

## Change-management checklist

A cross-cutting change should be planned through the following sequence rather than implemented in a single layer.

1. **Define the contract.** Identify portal, API, and client behavior and decide whether the API change remains compatible with `v1`.
2. **Update domain and data.** Add migrations, validation, services, controllers, and authorization requirements as needed.
3. **Update clients.** Adapt the React API client and portal views that consume the changed behavior.
4. **Exercise all applicable roles.** Include allowed and denied cases for customers and administrative users.
5. **Document and release.** Update the API guide, environment documentation, and deployment notes for material behavior or configuration changes.

## Security design principles

The system should retain server-side authority at all trust boundaries. Browser-provided roles, UI visibility, and local storage are not authorization controls. Prefer explicit permissions, ownership checks, signed URLs for temporary document access, secret injection through environment configuration, and least-privilege access to third-party credentials.

For production hardening, Laravel's deployment configuration, Passport token management, Firebase credential handling, and Stripe webhook-signing guidance should be followed. [1] [2] [3] [4]

## References

[1] [Laravel deployment documentation](https://laravel.com/docs/11.x/deployment)  
[2] [Laravel Passport documentation](https://laravel.com/docs/11.x/passport)  
[3] [Firebase Admin SDK setup](https://firebase.google.com/docs/admin/setup)  
[4] [Stripe webhook signature verification](https://docs.stripe.com/webhooks/signature)
