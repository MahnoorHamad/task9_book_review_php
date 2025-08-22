🚀 Features
1. Book Management
Add a new book (title, author, genre, description, ISBN)
Update book details
Delete a book
Fetch all books or filter by genre/author

2. User Reviews
Submit a review with rating (1–5 stars) + comment
Edit or delete own reviews
Get all reviews for a specific book
Calculate and return average rating per book

3. Authentication
User registration & login
JWT-based authentication
Only logged-in users can create/edit/delete reviews

4. Example Endpoints
POST   /auth/register
POST   /auth/login
POST   /books
GET    /books
GET    /books/:id
PUT    /books/:id
DELETE /books/:id
POST   /books/:id/reviews
GET    /books/:id/reviews
PUT    /reviews/:reviewId
DELETE /reviews/:reviewId

🛠 Tech Stack
Backend: PHP (procedural + OOP mix, mini router in index.php)
Database: MySQL
Auth: JWT (JSON Web Tokens)
Frontend Tester: client/index.html (vanilla JS)

📂 Project Structure
task9_book_review_php/
│
├── api/
│   ├── config.php          # DB connection
│   ├── helpers.php         # JWT & input sanitization
│   ├── middleware.php      # Auth middleware
│   ├── controllers/        # Core logic
│   │   ├── AuthController.php
│   │   ├── BookController.php
│   │   └── ReviewController.php
│   ├── index.php           # Router
│   └── schema.sql          # Database schema
│
├── client/
│   └── index.html          # Basic web tester
│
├── postman_collection.json # Ready to import Postman requests
└── README.md

⚡ Setup Instructions
Copy project to your XAMPP htdocs folder:
C:\xampp\htdocs\task9_book_review_php
Import api/schema.sql into phpMyAdmin (creates book_review_db + seed data).
Update DB credentials in api/config.php if needed.
Start Apache & MySQL in XAMPP.

Access client tester:

http://localhost/task9_book_review_php/client/index.html


Import postman_collection.json into Postman.
Set {{base}} = http://localhost/task9_book_review_php/api

🔑 Default User

When you import the schema, one default admin user is seeded:
Email: admin@example.com
Password: admin123