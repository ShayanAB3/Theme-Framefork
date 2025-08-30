# Introduction

**Theme Framework** is a PHP framework for WordPress that allows you to build themes using the **MVC architecture** while maintaining full compatibility with all WordPress functions and APIs.

The framework completely replaces the traditional theme development process in WP, providing developers with a flexible and modular structure similar to modern web frameworks (Laravel, Symfony), but adapted to WordPress specifics.

## Key Features

- **MVC Architecture** — separates code into Models, Views, and Controllers.  
- **Full WordPress Compatibility** — all standard functions, hooks, and filters are available.  
- **REST API Support** — seamless integration with the WP API.  
- **Flexible Routing** — define custom routes for both API and frontend.  
- **Built-in Authentication** — supports JWT and custom authentication drivers.  
- **Migrations & Models** — manage database schema and structure.  
- **Data Validation** — easy handling of forms and API requests.  

## When to Use

**Theme Framework** is useful if:  
- You want to write clean, structured code for WordPress.  
- You are not satisfied with the default WP theme structure.  
- You need integration with external services via APIs.  
- You require flexible logic not limited by the WP Loop.  
- You want faster development with reusable modules.  

## How It Works

The framework runs inside an active WordPress theme and intercepts request handling.  
Requests go through the **routing system**, reach the **controllers**, which interact with **models**, and then pass data to **views**.  

At the same time, all standard WP functions (`get_posts()`, `add_action()`, `add_filter()`, etc.) as well as plugin and theme hooks remain available.  

## Benefits for Developers

- Organized code that is easier to maintain.  
- Faster feature implementation and modification.  
- Greater flexibility and scalability for projects.  
- Clear separation of business logic and presentation.  

## Documentation

The full project documentation is located in the [`docs`](./docs) folder. 
It is available in two languages:
- 🇷🇺 [Russian version](./docs/ru/)
- 🇬🇧 [English version](./docs/en/)