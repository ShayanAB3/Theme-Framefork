````markdown
# Model

## Purpose
Models represent the data and business logic of the application.  
Each model is a wrapper around a database table and provides a convenient API for working with data through **Eloquent ORM**.

**A model:**
- corresponds to a database table (by default — the plural of the model name, e.g. `User → users`);  
- supports the **Active Record** pattern: each model instance represents a table row;  
- handles relationships, query building, attributes, and events.  

**Main properties:**
- `$table` — table name (if different from default);  
- `$primaryKey` — primary key (default: `id`);  
- `$fillable` — list of fields allowed for mass assignment;  
- `$hidden` — attributes hidden during serialization;  
- `$casts` — type casting (e.g., `created_at → datetime`).  

---

## Main Methods

### 🔑 Create a record:
```php
$user = User::create([
    'name' => 'Ivan',
    'email' => 'ivan@example.com',
]);
````

### 🔑 Find a record:

```php
$user = User::find(1); // find by ID
$user = User::where('email', 'ivan@example.com')->first(); // first match by condition
```

### 🔑 Update:

```php
$user = User::find(1);
$user->name = 'Peter';
$user->save();
```

### 🔑 Delete:

```php
$user = User::find(1);
$user->delete();
```

---

## Relationships

Eloquent supports all major relationship types:

* One to one (`hasOne`)
* One to many (`hasMany`)
* Many to one (`belongsTo`)
* Many to many (`belongsToMany`)
* Has many through (`hasManyThrough`)
* Polymorphic relations (`morphOne`, `morphMany`, `morphTo`)

**Example:**

```php
class Post extends Model {
    public function comments() {
        return $this->hasMany(Comment::class);
    }
}
```

---

## Example Usage

```php
use App\Models\User;

$user = User::create([
    'name' => 'Anna',
    'email' => 'anna@example.com',
]);

echo $user->id; // outputs the ID of the created user
```

## Exceptions

* **ModelNotFoundException** — thrown when using `findOrFail()` or `firstOrFail()` if no record is found.
* **QueryException** — thrown when an SQL query fails.