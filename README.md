# blogTask
# 📝 Blog System – Laravel Project

## ✅ Project Completion Report

### **Project Title:** Blog System (Posts & Comments Management)

I have successfully completed the **Blog System** task using **PHP 8**, **Laravel 9**, and **MySQL**.  
The project allows users to register, log in, create posts, add comments, and receive email notifications when a new comment is added to their post.

---

## 🗄️ 1. Database Design

The following tables were created using Laravel migrations:

- **Users:** Stores user information (name, email, password).  
- **Posts:** Stores blog posts (title, content, user_id).  
- **Comments:** Stores comments (content, user_id, post_id).  

### **Eloquent Relationships**
- A user can have many posts and comments.  
- A post can have many comments.  

---

## 🔐 2. User Authentication

User registration and login were implemented using **Laravel’s built-in authentication** features.  
All sensitive routes are secured so that only authenticated users can create, edit, or delete their own posts and comments.

---

## ⚙️ 3. CRUD Operations

### **Posts**
- **Create:** Authenticated users can create new posts.  
- **Read:** All posts are displayed on the home page, with an option to view individual posts.  
- **Update:** Users can edit their own posts only.  
- **Delete:** Users can delete their own posts only.  

### **Comments**
- **Create:** Users can add comments to any post.  
- **Delete:** Users can delete their own comments.  

---

## ✉️ 4. Email Notifications (External Service Integration)

Email notifications were implemented using **Brevo (formerly Sendinblue)**.  
When a new comment is added to a post, an automatic email is sent to the post author.

The service was configured in the `.env` file using the following key:

```env
SENDINBLUE_API_KEY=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


##🔗 5. API Endpoints & Testing

RESTful API endpoints were created for posts and comments.
All API functionalities (Create, Read, Update, Delete) were tested using Postman.
API authentication was also verified.

🧰 6. Tools and Technologies Used
Tool / Technology	Version / Description
PHP	8.x
Laravel	9.x
Database	MySQL
Mail Service	Brevo (Sendinblue)
Authentication	Laravel’s built-in authentication
API Testing	Postman:https://drive.google.com/file/d/1W3IH_aBiBpTFj-R-1aGt4_7TcHBxGdD8/view?usp=drive_link
Version Control	Git
🧾 7. Summary

All required features have been successfully implemented, tested, and verified.
The system is fully functional, including authentication, CRUD operations, API endpoints, and email notifications.

🧩 8. How to Run the Project

Follow these steps to run the project locally:

Clone the repository

git clone https://github.com/YourUsername/YourRepositoryName.git
cd YourRepositoryName


Install dependencies

composer install
npm install
npm run dev


Create the .env file

cp .env.example .env


Set up your database credentials in the .env file.

Generate the application key

php artisan key:generate


Run migrations

php artisan migrate


Set up the mail configuration
Add this line inside your .env file:

SENDINBLUE_API_KEY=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


Start the local server

php artisan serve


Open your browser and visit:
👉 http://127.0.0.1:8000

🔗 9. Project Repository

The complete source code for this project is available on GitHub:
👉 View Repository on GitHub

🚀 Notes

Don’t forget to set the API key for Brevo in your .env file to enable email notifications.

All APIs were tested successfully using Postman.

Authentication, CRUD, and email services are fully working.
