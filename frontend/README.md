# Kandura customer application

This directory contains the React customer experience for Kandura. It is a separate workspace from the Laravel application in the repository root and communicates with the customer API exposed by that application.

## Scope

The application currently provides a public landing page, customer authentication state, a protected customer dashboard, and a protected administrator showcase route. It uses React Router for navigation, Axios for API communication, and Tailwind-oriented component utilities for the interface.

| Route | Access | Purpose |
| --- | --- | --- |
| `/` | Public | Customer landing page and authentication entry point. |
| `/dashboard` | Protected | Customer dashboard. |
| `/admin/showcase` | Protected administrator route | Design/showcase experience for administrative users. |

> Route visibility in the browser is not server authorization. The Laravel API must continue to enforce authentication, permissions, and ownership for every protected operation.

## Prerequisites

| Requirement | Recommended version |
| --- | --- |
| Node.js | 20 LTS or later |
| npm | 10.x or later |
| Running Laravel API | Repository root, typically `http://localhost:8000` |

## Local setup

Install dependencies and create a local environment file.

```bash
cd frontend
npm install
cat > .env.local <<'EOF'
REACT_APP_API_URL=http://localhost:8000/api
REACT_APP_BACKEND_URL=http://localhost:8000
REACT_APP_GOOGLE_CLIENT_ID=replace-with-your-client-id
EOF
npm start
```

The development server commonly opens at `http://localhost:3000`. Start the Laravel application in a separate terminal from the repository root:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
composer run dev
```

## Environment variables

| Variable | Required | Description |
| --- | --- | --- |
| `REACT_APP_API_URL` | Yes | Backend API base URL. For local Laravel, use `http://localhost:8000/api`. |
| `REACT_APP_BACKEND_URL` | Recommended | Backend root URL used by client constants. |
| `REACT_APP_GOOGLE_CLIENT_ID` | Only for Google sign-in | OAuth client ID for the Google login component. |

Create React App exposes only variables prefixed with `REACT_APP_` to browser code. These values are public at build time; do **not** put secret keys, private credentials, payment secrets, or service-account data in this file. [1]

## API integration

The Axios client is defined in [`src/api/index.js`](./src/api/index.js). It resolves its base URL from `REACT_APP_API_URL`, falls back to `http://localhost:8000/api` for local development, and attaches a bearer token stored in browser local storage. Customer API endpoints are versioned beneath `/api/v1`; for example, the profile request resolves to:

```text
http://localhost:8000/api/v1/account/profile
```

The API client interprets a `401` response as an expired or invalid session, removes the local token, and redirects the user to the landing page. The Laravel backend remains responsible for returning accurate authentication and authorization outcomes. Consult the repository-level [API guide](../docs/API.md) before adding or changing calls.

## Commands

| Command | Purpose |
| --- | --- |
| `npm start` | Run the customer application in development mode. |
| `npm run build` | Produce an optimized production build. |
| `npm test` | Run the workspace test command. |

Run `npm run build` before opening a pull request that changes UI source, routing, dependencies, or configuration. A clean build catches unresolved imports and production compilation issues early.

## Project structure

```text
frontend/
├── src/
│   ├── api/           # Axios client and request helpers
│   ├── components/    # Reusable UI components
│   ├── contexts/      # Authentication and shared client state
│   ├── hooks/         # Dashboard and other reusable state hooks
│   ├── pages/         # Route-level pages
│   └── config/        # Client constants and formatting helpers
├── public/            # Static files
└── package.json       # Workspace dependencies and scripts
```

## Development standards

Keep route changes, API calls, and backend permissions aligned. When adding a protected workflow, implement the matching Laravel endpoint and permission rule first, then add the client call and UI state. Prefer typed or documented request/response models at module boundaries, display actionable validation errors, and avoid treating browser-only role checks as security controls.

Document new environment variables in this file and in the root README. Values needed only by the server belong in the Laravel `.env`, not in the React workspace.

## References

[1] [Create React App environment variables](https://create-react-app.dev/docs/adding-custom-environment-variables/)
[2] [React documentation](https://react.dev/)
[3] [React Router documentation](https://reactrouter.com/)
