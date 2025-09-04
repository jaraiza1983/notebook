# Notebook App

A robust web-based notebook application built with PHP 8, MySQL, and Bootstrap. Users can create folders, notebooks, and pages with rich content blocks including text and images.

## Features

### 🗂️ Folder Management
- Create, edit, and delete folders
- Organize notebooks within folders
- View folder statistics (number of notebooks)

### 📚 Notebook Management
- Create, edit, and delete notebooks within folders
- Add descriptions to notebooks
- View notebook statistics (number of pages)

### 📄 Page Management
- Create, edit, and delete pages within notebooks
- Rich text editing with Summernote WYSIWYG editor
- Image support with URL-based images
- Content block system for flexible layouts

### ✍️ Content Blocks
- **Text Blocks**: Rich text editing with formatting options
- **Image Blocks**: Add images via URL with preview functionality
- Drag and drop reordering of content blocks
- Auto-save functionality

### 🔐 User Authentication
- User registration and login system
- Secure password hashing
- Session management
- User-specific content isolation

### 🎨 Modern UI
- Responsive Bootstrap 5 design
- Font Awesome icons
- Clean and intuitive interface
- Mobile-friendly layout

## Requirements

- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache web server
- Modern web browser

## Installation

### 1. Database Setup

1. Create a MySQL database named `notebook_app`
2. Import the database schema:
   ```sql
   mysql -u root -p notebook_app < database/schema.sql
   ```
   Or run the SQL commands in `database/schema.sql` directly in your MySQL client.

### 2. Configuration

1. Update the database configuration in `config/database.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'notebook_app');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   ```

### 3. File Permissions

Ensure the web server has read/write permissions to the application directory.

### 4. Web Server Configuration

Make sure your Apache server is configured to serve PHP files and has mod_rewrite enabled if you plan to use URL rewriting.

## Default Login

After installation, you can log in with the default admin account:
- **Username**: admin
- **Password**: admin123

## Usage

### Getting Started

1. **Login**: Visit `login.php` and sign in with your credentials
2. **Create Folders**: Start by creating folders to organize your notebooks
3. **Add Notebooks**: Create notebooks within folders for different topics
4. **Create Pages**: Add pages to notebooks for your content
5. **Add Content**: Use text and image blocks to create rich content

### Content Management

#### Text Blocks
- Click "Add Text" to create a new text block
- Use the rich text editor for formatting
- Content auto-saves as you type

#### Image Blocks
- Click "Add Image" to create a new image block
- Enter an image URL (supports any publicly accessible image)
- Preview the image before adding

#### Content Organization
- Use the up/down arrows to reorder content blocks
- Delete blocks using the trash icon
- All changes are automatically saved

## File Structure

```
notebook-app/
├── index.php              # Main dashboard
├── login.php              # Login page
├── register.php           # Registration page
├── logout.php             # Logout handler
├── folder.php             # Folder view
├── notebook.php            # Notebook view
├── page.php               # Page editor
├── config/
│   └── database.php       # Database configuration
├── includes/
│   └── functions.php      # Core functions
├── actions/               # Form handlers
│   ├── create_folder.php
│   ├── update_folder.php
│   ├── delete_folder.php
│   ├── create_notebook.php
│   ├── update_notebook.php
│   ├── delete_notebook.php
│   ├── create_page.php
│   ├── update_page.php
│   └── delete_page.php
├── api/
│   └── content_blocks.php # AJAX API for content blocks
├── assets/
│   ├── css/
│   │   └── style.css      # Custom styles
│   └── js/
│       ├── script.js      # Main JavaScript
│       └── page-editor.js # Page editor JavaScript
└── database/
    └── schema.sql         # Database schema
```

## Security Features

- **SQL Injection Protection**: All database queries use prepared statements
- **XSS Protection**: Input sanitization and output escaping
- **CSRF Protection**: Form validation and session management
- **Password Security**: Bcrypt password hashing
- **User Isolation**: Users can only access their own content

## Customization

### Styling
- Modify `assets/css/style.css` to customize the appearance
- The application uses Bootstrap 5 classes for layout and components

### Functionality
- Add new content block types in `includes/functions.php`
- Extend the API in `api/content_blocks.php`
- Modify form handlers in the `actions/` directory

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify database credentials in `config/database.php`
   - Ensure MySQL service is running
   - Check database exists and schema is imported

2. **Permission Errors**
   - Ensure web server has read/write access to the application directory
   - Check file permissions on uploaded content

3. **JavaScript Errors**
   - Ensure all required libraries are loaded (Bootstrap, jQuery, Summernote)
   - Check browser console for specific error messages

### Debug Mode

To enable debug mode, add this to the top of any PHP file:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source and available under the MIT License.

## Support

For support or questions, please create an issue in the repository or contact the development team.

---

**Note**: This application is designed for educational and personal use. For production deployment, consider additional security measures such as HTTPS, rate limiting, and regular security updates.
