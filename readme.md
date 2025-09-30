# AuthAppProject

Task 52.6 — Authorization and Authentication.
Completed as a practical project in the **SkillFactory: PHPPRO** course (Fullstack Web Development in JavaScript and PHP).  

## Project Description

A simple PHP-based system for user registration and login using a login-password pair, with additional support for VK authorization.

Features include:
- CSRF-protected login and registration form
- Role-based access system:  
  - `regular user`  
  - `VK user`
- Protected page accessible only to authorized users:
  - Displays a paragraph of text to all logged-in users
  - Displays an image only to users with the `VK user` role
- Logging system that records all failed login attempts (login/password)

> Note: VK authorization is implemented as a mock version due to the author's lack of a VK account. The logic is present in code but not connected to the actual VK API.

## Author

**SofMik**  
Student web developer  
Completed as part of the SkillFactory PHPPRO course.

## Getting Started

Clone the repository or download the archive:

```bash
git clone https://github.com/SofMik/AuthAppProject.git
php -S localhost:8000
Visit http://localhost:8000/main.php

