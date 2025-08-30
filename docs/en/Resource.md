# Resources

## Purpose
A **Resource** is a data presentation layer responsible for transforming raw objects (e.g., models, DTOs, or structures from external services) into a unified, convenient format for API responses.

### Core Idea
1. A controller receives "raw data" (a model, array, or object).  
2. A **Resource** transforms this data into a structured array.  
3. That array is then converted into a JSON response for the client.  

This way, business logic is **separated** from data representation.

---

## Example: JWTAuthLoginResource
A resource for handling the login response via JWT.

Create a file `resource/Auth/JWTAuthLoginResource.php` with the following code:

```php
<?php

namespace Resource\Auth;

use Wordpress\ThemeHeadlessMvc\Resource\Resource;

class JWTAuthLoginResource extends Resource {
    public function toArray(object $post): array {
        return [
            'token' => $post->token,
            'user_id' => $post->user['data']->ID,
            'email' => $post->user['data']->user_email,
            'name' => $post->user['data']->display_name,
        ];
    }
}
```

---

### What does this resource do?

It takes the `$post` object containing authentication information and transforms it into a structured array for the JSON response:

```json
{
  "token": "jwt-token-here",
  "user_id": 12,
  "email": "user@example.com",
  "name": "John Doe"
}
```

---

## Usage

Imagine a controller receives `$result` after a successful login.
Instead of returning raw data directly, wrap it in a **Resource**:

```php
return JWTAuthLoginResource::collection($result);
```

* If `$result` is an **object** → a single JSON response will be returned.
* If `$result` is an **array of objects** → an array of JSON responses will be returned.

---

## Why use Resources?

* **Clean architecture** — controllers don’t deal with data formatting.
* **Flexibility** — easily adjust response formats without touching business logic.
* **Consistency** — all API responses share the same style and structure.
* **Batch processing** — supports both single objects and collections.