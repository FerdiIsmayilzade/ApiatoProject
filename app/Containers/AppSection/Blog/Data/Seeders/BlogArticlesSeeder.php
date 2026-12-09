<?php

namespace App\Containers\AppSection\Blog\Data\Seeders;

use App\Containers\AppSection\Blog\Models\Blog;
use App\Ship\Parents\Seeders\Seeder;

final class BlogArticlesSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Understanding Modular Monolith Architecture in Laravel',
                'slug' => 'understanding-modular-monolith-architecture-laravel',
                'category' => 'Software Architecture',
                'excerpt' => 'Learn how modular monolith architecture helps organize Laravel applications into independent, maintainable modules without the complexity of microservices.',
                'body' => <<<'MARKDOWN'
## Introduction to Modular Monolith Architecture

A modular monolith is a single application that is divided into clear business modules. The application is deployed as one unit, while each module owns a focused part of the domain and exposes a deliberate interface to the rest of the system. This gives a team a simpler deployment model without allowing the codebase to become one undifferentiated block.

The word *modular* describes the internal boundaries. The word *monolith* describes how the application is built and run. Both parts matter: modules should be meaningful, and the application should remain straightforward to develop and operate.

## Monolith vs Microservices

A traditional monolith can be fast to start, but unrelated features often become tightly coupled. A small change in one area may require developers to understand several others. Microservices address some organizational and scaling needs by separating services and deployments, but they also introduce network calls, service discovery, distributed tracing, independent data ownership, and more operational work.

A modular monolith keeps one deployable application while making internal boundaries explicit. It is often a practical choice for a product whose domain is still evolving or whose team does not need independent service deployments. It does not prevent a later extraction: a well-defined module is easier to separate than code that has no boundaries.

## Benefits of Modular Architecture

Clear modules make ownership easier to understand. A feature can keep its routes, requests, actions, tasks, models, and tests close together. Developers can make changes in a smaller area, and code review can focus on the module's contract. Modules also make it easier to test business behavior without booting unrelated parts of the application.

These benefits depend on discipline. If every module reads and writes every other module's tables, the folder structure is only cosmetic. A useful boundary controls dependencies, names the data it owns, and exposes the operations other modules are allowed to call.

## Organizing Laravel Applications into Modules

Laravel's default `app/` directory works well for many applications. As the domain grows, teams can group code by business capability rather than by technical type alone. For example, a Laravel application might organize a sales feature as follows:

```text
app/Containers/AppSection/Orders/
  Actions/
  Data/Repositories/
  Models/
  Tasks/
  UI/API/Controllers/
  UI/API/Requests/
  UI/API/Routes/
```

The order module should own order rules and persistence. A reporting module can request order data through a repository or an explicit query service instead of reaching into implementation details everywhere. Shared concepts should be extracted only when more than one module has a real need for them.

## Practical Examples

Consider an application with accounts, projects, and activity history. The Projects module can validate project changes and call an Activity operation after a successful update. The Activity module owns its event records and display rules. The project code does not need to know how activity rows are formatted, and the activity display does not need to update project data.

In Laravel, form requests can validate input, actions can express a use case, and repositories can provide focused persistence operations. These are tools for enforcing boundaries, not requirements to add a class for every line of code. Keep the design proportional to the domain.

## Conclusion

A modular monolith offers a useful middle ground: one application to deploy, with internal structure that can grow alongside the product. Start by grouping code around real business capabilities, keep data ownership clear, and make cross-module calls intentional. When independent scaling or deployment becomes a proven need, those boundaries provide a sound basis for deciding whether a service should be extracted.
MARKDOWN,
                'published_at' => '2026-12-03 10:00:00',
            ],
            [
                'title' => 'Building REST APIs with Laravel',
                'slug' => 'building-rest-apis-with-laravel',
                'category' => 'Backend Development',
                'excerpt' => 'Explore the fundamentals of building structured REST APIs with Laravel, including routing, controllers, validation, authentication, and API resources.',
                'body' => <<<'MARKDOWN'
## Introduction to REST APIs

A REST API lets clients work with resources through predictable HTTP requests. A web app, mobile client, or another service can request data without sharing Laravel's internal implementation. A useful API has consistent URLs, clear status codes, validated input, and responses that clients can rely on.

Before writing endpoints, identify the resources and the actions clients need. For a project tracker, resources might include projects and tasks. The API should describe those resources rather than expose a separate endpoint for every screen button.

## HTTP Methods

Common methods communicate intent. `GET` reads data, `POST` creates a resource, `PUT` replaces a resource, `PATCH` updates selected fields, and `DELETE` removes a resource. Use status codes consistently: `200` for a successful read or update, `201` for a created resource, `204` when a successful response has no body, `404` for a missing resource, and `422` for validation failures.

An endpoint such as `GET /api/projects/12` is easier to understand when its method and status code match the operation. Clients should not need to infer success from a message string alone.

## Routing and Controllers

Laravel routes connect HTTP methods and URLs to controllers. Keep controllers focused on the request and response. Move a business use case into an action or service when it has meaningful rules, and keep persistence behind the application's chosen repository or model boundary.

```php
Route::get('/projects', [ProjectController::class, 'index']);
Route::post('/projects', [ProjectController::class, 'store']);
Route::get('/projects/{project}', [ProjectController::class, 'show']);
```

Use route model binding or an explicit repository lookup so missing records return a consistent `404`. Group related routes and apply authentication or authorization middleware where required.

## Request Validation

Never treat client input as trusted. A Laravel form request can define rules close to the endpoint and return a standard `422` response when input is invalid. Validate required fields, maximum lengths, unique slugs, foreign keys, and file uploads according to the domain. Validate authorization separately: valid data does not automatically mean the current user is allowed to change it.

Validation errors should identify the affected field so a web or mobile client can correct the request without guessing.

## API Resources

API resources or transformers define which fields are public. They prevent database columns from leaking into a response when a model changes. A response should include stable identifiers, the fields a client needs, and relationships only when they are part of the endpoint's contract.

Keep internal notes, password hashes, tokens, and administrative-only attributes out of public resources. Version the API when a breaking response change would affect existing clients.

## Authentication with Sanctum

Laravel Sanctum can authenticate first-party SPA sessions and personal access tokens. For a first-party web app, cookie-based session authentication with CSRF protection is usually the right fit. For a token-based client, issue tokens with limited abilities and revoke them when access is no longer needed. The client type and threat model should guide the setup.

Authentication establishes who is making a request; authorization checks what that person may do. Protect each resource operation with policies or explicit permission checks rather than relying only on a successful login.

## REST API Best Practices

Use consistent naming, paginate large collections, filter only through documented parameters, and avoid returning unbounded data. Make write operations safe against accidental repetition where possible. Log failures with enough context to investigate while keeping credentials and personal data out of logs. Add tests for success, validation, missing records, and unauthorized access.

Document request fields, response shapes, and status codes. Good documentation reduces guesswork for every client that integrates with the API.

## Conclusion

Laravel provides routing, validation, authentication, and resource tools that make REST APIs straightforward to build. The quality of the API still comes from its contract: predictable URLs, careful input checks, explicit authorization, stable responses, and tests around edge cases. Begin with a small resource surface and expand it as real client needs emerge.
MARKDOWN,
                'published_at' => '2026-12-02 10:00:00',
            ],
            [
                'title' => 'Understanding OAuth 2.0 Authentication',
                'slug' => 'understanding-oauth-2-authentication',
                'category' => 'Authentication',
                'excerpt' => 'An introduction to OAuth 2.0, explaining access tokens, refresh tokens, authorization flows, and how secure authentication works in modern applications.',
                'body' => <<<'MARKDOWN'
## What Is OAuth 2.0?

OAuth 2.0 is an authorization framework. It lets a client obtain limited access to a resource on behalf of a user or as itself, without giving the client the resource owner's password. OAuth describes how authorization is delegated; by itself, it is not a sign-in protocol. OpenID Connect adds an identity layer when an application needs to authenticate a user.

The distinction matters. A token that permits an API action is not automatically proof of a user's identity, and an application should not treat every access token as an identity token.

## Authorization Server

The authorization server authenticates the resource owner when required, obtains consent where appropriate, and issues tokens to a client. It also validates client requests, applies grant and scope rules, and may provide a token revocation or introspection endpoint. A resource server protects the API and verifies that a presented token is valid for the requested operation.

These responsibilities can be implemented by separate services or by components in one application. What matters is that token issuance and protected resource access have clear, secure rules.

## Client and Resource Owner

The resource owner is the person or system whose data is protected. The client is the application requesting access. A client can be confidential, because it can keep credentials on a trusted server, or public, because a browser or mobile app cannot safely hide a secret from its user. Public clients need protections such as PKCE rather than a client secret embedded in shipped code.

## Access Tokens

An access token is presented to a resource server to authorize a request. Tokens should be limited by audience, scope, and lifetime. A resource server should check the token's signature or validity, expiration, issuer, and permissions before returning protected data. Avoid putting sensitive information in a token unless the format and handling explicitly protect it.

Bearer tokens grant access to whoever possesses them. Send them over HTTPS, keep them out of URLs and logs, store them carefully on clients, and revoke them when appropriate.

## Refresh Tokens

A refresh token can be exchanged for a new access token without repeating the original authorization interaction. It is more powerful and usually longer-lived, so it needs stronger storage and rotation controls. Refresh-token rotation can detect reuse: when an old token is presented again, the server can revoke the related token family.

Do not issue refresh tokens to every client by default. Choose lifetimes and revocation behavior based on the client type and the sensitivity of the resource.

## Authorization Flows

The Authorization Code flow with PKCE is the recommended pattern for browser and native public clients. The user is redirected to the authorization server, signs in there, and the client exchanges a short-lived code plus a one-time verifier for tokens. The verifier prevents an intercepted code from being redeemed by another party.

Client Credentials is for machine-to-machine access where no user is acting. It should use a dedicated service identity and narrowly scoped permissions. OpenID Connect builds on the authorization code flow when a client also needs a signed identity assertion.

## Password Grant Limitations

The Resource Owner Password Credentials grant asks an application to collect the user's password directly. This couples the client to the credential system, trains users to enter passwords into third-party clients, and prevents modern multi-factor and federated sign-in experiences from working cleanly. It is not recommended for new applications and was removed from the OAuth 2.1 direction.

An installed token endpoint or registered route does not prove that a grant is enabled, correctly secured, or suitable for production. Verify the actual configuration and client flow before making claims about support.

## Modern Authentication Alternatives

For a first-party Laravel web application, secure session cookies and CSRF protection are often simpler than an OAuth token flow. Sanctum can support first-party SPA sessions and personal access tokens. When an application needs delegated access across services or identity federation, use an OAuth/OIDC provider and a flow designed for that client type.

## Conclusion

OAuth 2.0 provides a flexible way to delegate limited authorization, but its security depends on selecting the right flow, protecting tokens, validating scopes, and understanding each client's trust boundary. Use sessions for straightforward first-party web access, and use OAuth/OIDC when the product requirements genuinely call for delegated or federated access.
MARKDOWN,
                'published_at' => '2026-12-01 10:00:00',
            ],
        ];

        foreach ($articles as $article) {
            Blog::query()->updateOrCreate(
                ['slug' => $article['slug']],
                [...$article, 'is_published' => true],
            );
        }
    }
}
