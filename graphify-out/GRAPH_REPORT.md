# Graph Report - C:\laragon\www\ukk_web_kursus_2026  (2026-12-13)

## Corpus Check
- Corpus is ~15,727 words - fits in a single context window. You may not need a graph.

## Summary
- 281 nodes · 304 edges · 54 communities (49 shown, 5 thin omitted)
- Extraction: 97% EXTRACTED · 3% INFERRED · 0% AMBIGUOUS · INFERRED: 8 edges (avg confidence: 0.84)
- Token cost: unavailable (semantic extraction usage was not reported)

## Community Hubs (Navigation)
- Project Dependencies
- User Authentication Tests
- Laravel Framework Docs
- Application Controllers
- Course Data Models
- Frontend Dependencies
- Project Commands
- Database Seeders
- Course Catalog Logic
- Composer Plugins
- Application Provider
- User Factory
- PHPUnit Testing
- Frontend Interactions
- Crawler Access Rules

## God Nodes (most connected - your core abstractions)
1. `Laravel` - 14 edges
2. `CourseController` - 13 edges
3. `User` - 12 edges
4. `PortalController` - 11 edges
5. `JadwalKursus` - 10 edges
6. `Product` - 10 edges
7. `TestCase` - 10 edges
8. `require-dev` - 8 edges
9. `UserMiddlewareTest` - 8 edges
10. `scripts` - 6 edges

## Surprising Connections (you probably didn't know these)
- `CourseController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/CourseController.php → app/Http/Controllers/Controller.php
- `PortalController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/PortalController.php → app/Http/Controllers/Controller.php
- `ExampleTest` --inherits--> `TestCase`  [EXTRACTED]
  tests/Feature/ExampleTest.php → tests/TestCase.php
- `PublicCourseDetailTest` --inherits--> `TestCase`  [EXTRACTED]
  tests/Feature/PublicCourseDetailTest.php → tests/TestCase.php
- `UserMiddlewareTest` --inherits--> `TestCase`  [EXTRACTED]
  tests/Feature/UserMiddlewareTest.php → tests/TestCase.php

## Import Cycles
- None detected.

## Communities (54 total, 5 thin omitted)

### Community 0 - "Project Dependencies"
Cohesion: 0.06
Nodes (35): autoload, autoload-dev, psr-4, psr-4, dev-master, description, extra, branch-alias (+27 more)

### Community 1 - "User Authentication Tests"
Cohesion: 0.11
Nodes (11): User, Illuminate\Database\Eloquent\Relations\HasOne, Illuminate\Foundation\Auth\User, Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, Illuminate\Notifications\Notifiable, ExampleTest, PublicCourseDetailTest (+3 more)

### Community 2 - "Laravel Framework Docs"
Cohesion: 0.08
Nodes (24): Background Job Processing, Laravel Broadcasting Documentation, Laravel Cache Documentation, Cache Storage, Laravel Code of Conduct, Laravel Container Documentation, Laravel Contribution Guide, Dependency Injection Container (+16 more)

### Community 3 - "Application Controllers"
Cohesion: 0.12
Nodes (7): Controller, PortalController, RoleMiddleware, Closure, Illuminate\Http\Request, Illuminate\Support\Collection, Symfony\Component\HttpFoundation\Response

### Community 4 - "Course Data Models"
Cohesion: 0.17
Nodes (9): Instruktur, JadwalKursus, Product, Illuminate\Database\Eloquent\Builder, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\BelongsTo, Illuminate\Database\Eloquent\Relations\HasMany (+1 more)

### Community 5 - "Frontend Dependencies"
Cohesion: 0.11
Nodes (18): axios, concurrently, laravel-vite-plugin, devDependencies, axios, concurrently, laravel-vite-plugin, tailwindcss (+10 more)

### Community 6 - "Project Commands"
Cohesion: 0.13
Nodes (15): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, Composer\\Config::disableProcessTimeout, Illuminate\\Foundation\\ComposerScripts::postAutoloadDump (+7 more)

### Community 7 - "Database Seeders"
Cohesion: 0.21
Nodes (5): DatabaseSeeder, InstrukturSeeder, ProductSeeder, UserSeeder, Illuminate\Database\Seeder

### Community 9 - "Composer Plugins"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 24 - "Crawler Access Rules"
Cohesion: 1.00
Nodes (3): Allow All Crawlers, Empty Disallow Directive, Robots User-agent Wildcard

## Knowledge Gaps
- **65 isolated node(s):** `$schema`, `name`, `type`, `description`, `laravel` (+60 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **5 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Course Data Models` to `Course Catalog Logic`, `Application Controllers`?**
  _High betweenness centrality (0.040) - this node is a cross-community bridge._
- **Why does `JadwalKursus` connect `Course Data Models` to `Course Catalog Logic`, `Application Controllers`?**
  _High betweenness centrality (0.030) - this node is a cross-community bridge._
- **Why does `User` connect `User Authentication Tests` to `Course Data Models`, `Database Seeders`?**
  _High betweenness centrality (0.028) - this node is a cross-community bridge._
- **Are the 6 inferred relationships involving `User` (e.g. with `.run()` and `.test_logged_in_participant_can_open_checkout()`) actually correct?**
  _`User` has 6 INFERRED edges - model-reasoned connections that need verification._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _65 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Project Dependencies` be split into smaller, more focused modules?**
  _Cohesion score 0.05555555555555555 - nodes in this community are weakly interconnected._
- **Should `User Authentication Tests` be split into smaller, more focused modules?**
  _Cohesion score 0.10804597701149425 - nodes in this community are weakly interconnected._