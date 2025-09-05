# Translation Service

This project is a **Laravel-based Translation Service**, built as part of the Laravel Senior Developer Code Test. The goal is to provide a scalable, performant, and secure API for managing translations across multiple locales and contexts.  

## Features
- **Translation Management**
  - Store translations for multiple locales (e.g., `en`, `fr`, `es`)  
  - Support for new locales  
  - Context-based tags (e.g., `mobile`, `desktop`, `web`)  
- **API Endpoints**
  - Create, update, view, and search translations by **tag**, **key**, or **content**  
  - Export translations via a **JSON endpoint** for frontend applications
- **Performance**
  - Seeder populates **150k+ translation records** for scalability testing  
  - All endpoints optimized with indexes and eager loading  
  - JSON export endpoint uses locale based **caching** for sub-500ms responses  
- **Caching**
  - Cache layer ensures **instant, up-to-date responses**  
  - **Model events** (`created`, `updated`, `deleted`) automatically refresh the cache  
- **Security**
  - Token-based authentication secures API endpoints  
- **Documentation**
  - Full API documentation with **Swagger/OpenAPI**  
- **Testing**
  - **Unit and feature tests** implemented  
  - Achieved **95%+ code coverage** (verified with PCOV)  

---

## Tech Stack
- **Backend:** Laravel 10, PHP 8.x  
- **Database:** MySQL / PostgreSQL  
- **Testing:** PHPUnit, PCOV (coverage ~95%)  
- **Docs:** Swagger (via `zircote/swagger-php`)

---

## 📂 Installation & Setup

### Prerequisites
- PHP 8.1+  
- Composer  
- MySQL / PostgreSQL

### Steps
1. Clone repository:  
   ```bash
   git clone <repo-url>
   cd translation-service
   ```

2. Install dependencies:  
   ```bash
   composer install
   ```

3. Setup `.env`:  
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Run migrations & seeders:  
   ```bash
   php artisan migrate --seed
   # Seeder will populate 150k+ translations
   ```
---

## Authentication
Use token-based authentication for all API requests.  
Include the token in headers:  
```http
Authorization: Bearer <token>
```

---

## API Documentation
Swagger docs are available at:  
```
/api/documentation
```

---

## Commands
- **Run tests with coverage**:  
  ```bash
  php artisan test --coverage
  ```
- **Generate Swagger docs**:  
  ```bash
  php artisan l5-swagger:generate
  ```

---

## Design Choices
- **Scalable Schema**: Translation keys & values normalized for efficiency.  
- **Caching Strategy**: Ensures fast JSON exports while keeping translations always fresh.  
- **Model Events**: Used to keep cache updated automatically.  
- **Seeder**: Designed to stress-test scalability with >150k records.  
- **PSR-12 & SOLID Principles**: Code structured for maintainability.  
- **Testing First**: Ensured correctness, performance, and reliability through unit & feature tests.  

---

## Evaluation Criteria (Covered)
- Code quality & PSR-12 
- Scalability & performance
- API design & functionality
- Security best practices
- Tests with >95% coverage