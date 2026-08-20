# Kandura API guide

## Overview

The Kandura customer API is served by Laravel and versioned under the base URL below.

```text
{APP_URL}/api/v1
```

This guide documents the route groups currently defined in [`routes/api.php`](../routes/api.php). It is a contract overview, not a substitute for request validation rules or response schemas in the application code. The request collection located in [`storage/postman/`](../storage/postman) is the recommended starting point for manual integration testing.

## Conventions

| Topic | Convention |
| --- | --- |
| Content type | Send JSON for ordinary requests. Use `multipart/form-data` only where an endpoint accepts uploaded media. |
| Authentication | Send `Authorization: Bearer <access-token>` for protected customer endpoints. |
| Versioning | Customer routes are grouped below `/api/v1`; avoid unannounced breaking changes within this version. |
| Authorization | Protected operations require both a valid customer identity and the specific permission configured on the route. |
| Throttling | Login and registration use `auth_strict`; authenticated customer calls use the API throttle. |
| Resource routes | Laravel API resources expose conventional HTTP verbs for list, show, create, update, and delete operations where enabled. |

> A successfully authenticated request is not necessarily authorized. API consumers must handle `401 Unauthorized` and `403 Forbidden` as distinct outcomes: the former requires re-authentication, while the latter indicates an authenticated identity lacks the required permission or ownership.

## Authentication

Public endpoints are grouped under `/api/v1/auth` and are protected by strict authentication throttling.

| Method | Endpoint | Authentication | Purpose |
| --- | --- | --- | --- |
| `POST` | `/auth/register` | Public | Register a customer account. |
| `POST` | `/auth/login` | Public | Authenticate a customer and obtain the session/token payload. |
| `POST` | `/auth/logout` | Customer bearer token | End the authenticated customer session. |

Example login request:

```bash
curl --request POST "${APP_URL}/api/v1/auth/login" \
  --header "Accept: application/json" \
  --header "Content-Type: application/json" \
  --data '{
    "email": "customer@example.com",
    "password": "replace-with-a-secure-password"
  }'
```

Store access tokens only in an appropriate client-side mechanism for the selected platform. Do not expose a token in source control, screenshots, logs, or public issue reports. For browser clients, consider the documented trade-offs of client-side token storage and the application's security requirements. [1]

## Customer account

All customer-account endpoints require a valid customer bearer token and the corresponding permission.

### Profile

| Method | Endpoint | Required permission | Purpose |
| --- | --- | --- | --- |
| `GET` | `/account/profile` | `profile.view` | Retrieve the current customer profile. |
| `PUT` | `/account/profile` | `profile.update` | Update the current customer profile. |

### Wallet

| Method | Endpoint | Required permission | Purpose |
| --- | --- | --- | --- |
| `GET` | `/account/wallet/balance` | `wallet.view_balance` | Retrieve the current wallet balance. |
| `GET` | `/account/wallet/transactions` | `wallet.view_transactions` | Retrieve wallet transactions. |

### Addresses

| Method | Endpoint | Required permission | Purpose |
| --- | --- | --- | --- |
| `GET` | `/account/addresses` | `addresses.view_own` | List customer addresses. |
| `POST` | `/account/addresses` | `addresses.create` | Add a customer address. |
| `GET` | `/account/addresses/{address}` | `addresses.view_own` | Retrieve an address owned by the customer. |
| `PUT` or `PATCH` | `/account/addresses/{address}` | `addresses.update_own` | Update an owned address. |
| `DELETE` | `/account/addresses/{address}` | `addresses.delete_own` | Delete an owned address. |

### Invoices

| Method | Endpoint | Required permission | Purpose |
| --- | --- | --- | --- |
| `GET` | `/account/invoices` | `invoices.view_own` | List invoices available to the customer. |
| `GET` | `/account/invoices/{invoice}` | `invoices.view_own` | Retrieve an invoice. |
| `GET` | `/account/invoices/{id}/download` | `invoices.download_own` | Download a customer invoice. |
| `GET` | `/public/invoices/{order}/download` | Valid signed URL | Download an invoice through a signed, public URL. |

The public invoice endpoint also applies API throttling. Consumers must preserve all query parameters on a signed URL exactly; changing a parameter invalidates the signature. [2]

### Notifications

| Method | Endpoint | Required permission | Purpose |
| --- | --- | --- | --- |
| `GET` | `/account/notifications` | `notifications.view_own` | List notifications for the authenticated customer. |
| `PATCH` | `/account/notifications/read-all` | `notifications.manage_own` | Mark all customer notifications as read. |
| `PATCH` | `/account/notifications/{id}/read` | `notifications.manage_own` | Mark a notification as read. |
| `DELETE` | `/account/notifications/{id}` | `notifications.manage_own` | Delete a notification. |

## Shop

The shop namespace contains customer-facing resources for designs, orders, and reviews. All endpoints require customer authentication and API throttling.

### Designs

| Method | Endpoint | Required permission | Purpose |
| --- | --- | --- | --- |
| `GET` | `/shop/designs` | `designs.view` | List accessible designs. |
| `POST` | `/shop/designs` | `designs.create` | Create a design. |
| `GET` | `/shop/designs/{design}` | `designs.view` | Retrieve a design. |
| `PUT` or `PATCH` | `/shop/designs/{design}` | `designs.update_own` | Update an owned design. |
| `DELETE` | `/shop/designs/{design}` | `designs.delete_own` | Delete an owned design. |

### Orders

| Method | Endpoint | Required permission | Purpose |
| --- | --- | --- | --- |
| `GET` | `/shop/orders` | `orders.view_own` | List customer orders. |
| `POST` | `/shop/orders` | `orders.create` | Create an order. |
| `GET` | `/shop/orders/{order}` | `orders.track_own` | Retrieve or track an owned order. |
| `PUT` or `PATCH` | `/shop/orders/{order}` | `orders.reorder_own` | Perform the update/reorder action supported by the controller. |
| `DELETE` | `/shop/orders/{order}` | `orders.cancel_own` | Cancel an owned order. |

### Reviews

| Method | Endpoint | Required permission | Purpose |
| --- | --- | --- | --- |
| `POST` | `/shop/reviews` | `reviews.create_own` | Create a review. |
| `GET` | `/shop/reviews/{review}` | `reviews.view_own` | Retrieve an owned review. |
| `PUT` or `PATCH` | `/shop/reviews/{review}` | `reviews.update_own` | Update an owned review. |
| `DELETE` | `/shop/reviews/{review}` | `reviews.delete_own` | Delete an owned review. |

## Notifications and device tokens

Device tokens are linked to the authenticated customer and protected by notification device-token permissions.

| Method | Endpoint | Required permission | Purpose |
| --- | --- | --- | --- |
| `POST` | `/fcm-token` | `notifications.manage_device_token` | Register or update a Firebase Cloud Messaging device token. |
| `DELETE` | `/fcm-token` | `notifications.manage_device_token` | Remove a Firebase Cloud Messaging device token. |

Send only valid FCM registration tokens obtained from the relevant client SDK. The server credential used to send notifications must remain server-side. [3]

## API testing

The repository includes request files under [`storage/postman/Kandura`](../storage/postman/Kandura). Configure their base URL and a non-production test account before exercising mutations. Test both success cases and expected failures:

| Scenario | Expected outcome |
| --- | --- |
| Missing or expired bearer token | `401 Unauthorized` or application-defined authentication error. |
| Authenticated customer without permission | `403 Forbidden` or application-defined authorization error. |
| Malformed/invalid request data | `422 Unprocessable Entity` where Laravel validation applies. |
| Cross-customer resource access | Denied by permission/ownership controls. |
| Invalid or modified invoice signature | Signed route validation failure. |

## Contract-management guidance

API consumers should keep their configured base URL separate from endpoint paths and should not hard-code `localhost` outside local development. Server changes should preserve endpoint names, authorization expectations, and response fields during the life of `v1` unless a coordinated migration is released. If a front-end request and documented API route disagree, treat it as an integration defect to resolve before release rather than working around it with a silent server alias.

## References

[1] [Laravel Passport documentation](https://laravel.com/docs/11.x/passport)  
[2] [Laravel signed URLs documentation](https://laravel.com/docs/11.x/urls#signed-urls)  
[3] [Firebase Cloud Messaging client setup](https://firebase.google.com/docs/cloud-messaging)
