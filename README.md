## Expense tracker project (API Project)
## Overview
Expense Tracker is a personal finance management API built with Laravel.
## Features
Manage categories
- view category list (fillter)
- create new category
- view category details
- update category
- delete category (if the category has no related transactions)
- Calculate total amount by category
Manage transactions
- view transaction list (fillter)
- create new transaction
- view transaction details
- update transaction
- delete transaction (soft delete)
- View soft-deleted transactions
- restore transaction
- force delete transaction
- Calculate total income and total expense
Use Laravel Policies to enforce authorization, ensuring that users can only view, update, and delete data that belongs to them.
## Tech stack
Laravel 12 
MYSQL 
Laravel Sanctum 
Scramble (API Documentation) 
## Installation 
- Download zip project or clone project 
- composer install 
- copy .env.example .env
- php artisan key:generate 
- php artisan migrate 
- php artisan db:seed 
- php artisan serve 
- Access http://localhost:8000/docs/api