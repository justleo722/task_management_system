# task_management_system
A simple Task Management System that allows users to create, view, update, and delete tasks easily.  
The system helps in organizing daily activities and improving productivity.

# Features
- Add new tasks  
- View all tasks in a list  
- Update or edit task details  
- Delete tasks  
- Responsive and clean user interface
  
# Setup and Installation Instructions
1. Clone the Repository
  https://github.com/justleo722/task_management_system.git
2. Install composer, xammp and nodejs in your computer
3. put a project folder inside a htdocs folder
4. In xammp control panel open localhost and MYSQL
5. Then open the project folder in any text editor
6. In the localhost in phpmyadmin create a database called "taskmanager"
7. In the terminal inside your project run a command "php artisan migrate" the "php artisan serve"
8. After open the url given in any browser and test the system

# Design Decisions and Approach
The system was developed using the Laravel framework due to its clean MVC architecture, built-in routing, and powerful database migration features, which simplify development and maintenance. The design focuses on simplicity, usability, and responsiveness, ensuring that users can easily manage their daily tasks with minimal effort. The Bootstrap framework was used for styling to provide a modern, mobile-friendly user interface. Tasks are managed through a centralized dashboard, allowing users to quickly add, edit, or delete records without navigating through multiple pages. Database interactions were handled efficiently through Laravel’s Eloquent ORM, ensuring smooth data management and reducing the need for manual SQL queries. Overall, the design balances functionality and user experience while maintaining scalability for future improvements.

