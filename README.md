# Knowledge Base System

**Graduation Project – Information Engineering**

---

## Overview

**Knowledge Base** is a full-stack web application designed to store, organize, and manage organizational knowledge in a centralized digital platform. The system allows users to create, manage, and share knowledge articles, documents, and wiki content in a structured and collaborative environment.

The platform aims to improve information accessibility, knowledge sharing, and internal documentation management within organizations.

This project was developed as a graduation project for the Bachelor's degree in Information Engineering (Software Applications Development).

---

## Key Features

### Knowledge Management
- Create and manage wiki articles  
- Organize content using wiki categories  
- Structured documentation storage  

### Collaboration
- Comment system for knowledge articles  
- Like system for user interaction  
- Community-driven knowledge contribution  

### File Management
- Upload and manage wiki attachments  
- Document storage and access  

### User Management
- User authentication system  
- Password reset functionality  
- Role-based access to platform resources  

### Administrative Features
- Admin dashboard for managing content  
- User activity tracking  
- Content moderation  

---

## Technology Stack

**Backend**  
- PHP  
- Laravel Framework  
- RESTful API Architecture  

**Frontend**  
- Blade Template Engine  
- HTML5, CSS3, Bootstrap  
- JavaScript  

**Database**  
- MySQL  

**Development Tools**  
- Git  
- Composer  
- Laravel Artisan  
- phpMyAdmin  

---

## System Architecture

The platform follows the **Model-View-Controller (MVC)** architecture using Laravel:

- **Model Layer:** Handles database logic and relationships  
- **View Layer:** Blade templates for rendering UI  
- **Controller Layer:** Manages business logic and request handling  

This architecture improves maintainability, scalability, and separation of concerns.

---

## Database Design

The database is designed to support structured knowledge management with relationships between users, posts, comments, files, and wiki categories.  

**Main tables:**
- `users`  
- `kb_posts`  
- `kb_comments`  
- `kb_likes`  
- `kb_wikis`  
- `kb_wiki_categories`  
- `kb_wiki_files`  

**Entity Relationship Diagram**  
*(Illustrates relationships between knowledge articles, users, comments, likes, and categories.)*

---

## Project Structure
app/
controllers/
models/
resources/
views/
routes/
database/
migrations/

The project follows Laravel’s standard structure to maintain scalability and modularity.

---

## Installation

1. **Clone the repository:**
```bash
git clone https://github.com/yourusername/knowledge-base.git
```

2.**Navigate to project folder:**
```bash
cd knowledge-base
```

3.**Install dependencies:**
```bash
composer install
```

4.**Create environment file:**
```bash
cp .env.example .env
```
5.**Generate application key:**
```bash
php artisan key:generate
```
6.**Run migrations:**
```bash
php artisan migrate
```
7.**Start development server:**
```bash
php artisan serve
```
## Project Objectives

- `Build a centralized knowledge management platform`

- `Implement software engineering best practices`

- `Design a scalable relational database`

- `Develop a secure and maintainable web application`

- `Apply full-stack development using modern web technologies`

  ## Future Improvements
  
- `Advanced search functionality `
- `Knowledge tagging system `
- `Notification system`
- `Role-based permission management`
- `API integration for external systems `

  ## Author

**Maher Kheder**
Software Engineer | Full-Stack Web Developer
[GitHub](https://github.com/Maherkheder1)
[LinkedIn](https://www.linkedin.com/in/maher-kheder-026996357/)

## License

This project was developed for educational and research purposes.
