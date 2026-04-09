# CO-PO-PSO Mapping and Gap Analysis System

A comprehensive web-based system for managing Course Outcomes (CO), Program Outcomes (PO), and Program Specific Outcomes (PSO) mapping with AI-powered analysis and gap identification.

## Features

- **Role-based Access Control**: Admin, HOD, and Teacher dashboards
- **AI-Powered Mapping**: ChatGPT API integration with fallback logic
- **Comprehensive Analysis**: CO-PO and CO-PSO mapping with visual representation
- **Gap Analysis**: Identify and address gaps in curriculum coverage
- **Reporting System**: Generate detailed reports for accreditation purposes
- **Beginner-Friendly**: Simple PHP/MySQL implementation suitable for college projects

## Technology Stack

- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript
- **Backend**: PHP 7.4+ with MySQLi
- **Database**: MySQL 5.7+
- **AI Integration**: OpenAI ChatGPT API
- **Server**: Apache (XAMPP recommended)

## Installation Guide

### Prerequisites

1. **XAMPP Server**: Download and install XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. **PHP Version**: 7.4 or higher
3. **MySQL**: 5.7 or higher
4. **Web Browser**: Chrome, Firefox, or Safari

### Step 1: Setup XAMPP

1. Download XAMPP for Windows from the official website
2. Run the installer with default settings
3. Start XAMPP Control Panel
4. Start Apache and MySQL services

### Step 2: Database Setup

1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Create a new database named `co_po_mapping`
3. Import the database schema:
   - Click on the `co_po_mapping` database
   - Click "Import" tab
   - Browse and select `config/database_schema.sql`
   - Click "Go"

4. Import sample data (optional):
   - Click "Import" tab again
   - Browse and select `config/sample_data.sql`
   - Click "Go"

### Step 3: Project Setup

1. Extract the project files to `C:\xampp\htdocs\co_po_mapping\`
2. Configure database connection:
   - Open `config/db_config.php`
   - Update database credentials if needed:
     ```php
     <?php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'co_po_mapping');
     ?>
     ```

3. Configure ChatGPT API (optional):
   - Open `services/ai/mapping_service.php`
   - Add your OpenAI API key:
     ```php
     $apiKey = 'your-openai-api-key-here';
     ```

### Step 4: Access the Application

1. Open your web browser
2. Navigate to: http://localhost/co_po_mapping/
3. Login with default credentials:
   - **Admin**: username: `admin`, password: `admin123`
   - **HOD**: username: `hod`, password: `hod123`
   - **Teacher**: username: `teacher`, password: `teacher123`

## User Guide

### Admin Dashboard

- **User Management**: Create and manage user accounts
- **PO Management**: Define Program Outcomes (PO1-PO12 as per NBA)
- **System Configuration**: Manage system settings

### HOD Dashboard

- **PSO Management**: Define Program Specific Outcomes
- **Branch Management**: Manage academic branches
- **Overview**: View mapping status across departments

### Teacher Dashboard

- **CO Management**: Define Course Outcomes for subjects
- **Syllabus Management**: Upload and manage syllabus
- **Mapping**: Create CO-PO and CO-PSO mappings
- **Gap Analysis**: Identify and address curriculum gaps
- **Reports**: Generate accreditation reports

## Testing Plan

### 1. Authentication Testing

| Test Case           | Expected Result                  | Status |
| ------------------- | -------------------------------- | ------ |
| Valid login         | Redirect to respective dashboard | ✅     |
| Invalid credentials | Show error message               | ✅     |
| Session timeout     | Redirect to login page           | ✅     |
| Role-based access   | Restrict unauthorized access     | ✅     |

### 2. Functional Testing

#### Admin Module

- Create new users
- Manage PO definitions
- View system statistics

#### HOD Module

- Create PSOs for branches
- View branch-wise mapping
- Generate department reports

#### Teacher Module

- Create COs for subjects
- Perform AI-powered mapping
- Analyze gaps and generate reports

### 3. Database Testing

- Verify all tables are created correctly
- Check data integrity with sample data
- Test CRUD operations for all entities

### 4. AI Integration Testing

- Test ChatGPT API integration (with valid API key)
- Verify fallback keyword-based mapping
- Test mapping accuracy and suggestions

## Project Structure

```
co_po_mapping/
├── admin/                  # Admin modules
│   ├── dashboard.php
│   ├── users.php
│   ├── po_management.php
│   └── includes/           # Admin layout files
├── hod/                    # HOD modules
│   ├── dashboard.php
│   ├── pso_management.php
│   └── includes/           # HOD layout files
├── teacher/                # Teacher modules
│   ├── dashboard.php
│   ├── co_management.php
│   ├── syllabus.php
│   ├── gap_analysis.php
│   ├── view_mappings.php
│   ├── reports.php
│   └── includes/           # Teacher layout files
├── config/                 # Configuration files
│   ├── db_config.php       # Database configuration
│   ├── database_schema.sql # Database structure
│   └── sample_data.sql     # Sample data
├── includes/               # Common files
│   ├── session.php         # Session management
│   ├── db.php             # Database helper
│   ├── header.php         # Public header
│   └── footer.php         # Public footer
├── services/               # Business logic
│   └── ai/
│       └── mapping_service.php # AI mapping service
├── assets/                 # Static files
│   ├── css/
│   ├── js/
│   └── images/
├── modules/                # Feature modules
├── uploads/                # File uploads
├── index.php              # Homepage
├── login.php              # Login page
├── logout.php             # Logout page
└── README.md              # This file
```

## Hosting Guide

### Local Hosting (XAMPP)

1. Place project files in `C:\xampp\htdocs\co_po_mapping\`
2. Start Apache and MySQL services
3. Access via: http://localhost/co_po_mapping/

### Web Hosting

1. **Choose a Hosting Provider**: Select a PHP/MySQL hosting provider
2. **Upload Files**: Use FTP or cPanel File Manager to upload project files
3. **Create Database**: Use cPanel to create MySQL database
4. **Import Schema**: Import `config/database_schema.sql` via phpMyAdmin
5. **Update Configuration**: Modify `config/db_config.php` with hosting database credentials
6. **Set Permissions**: Ensure write permissions for `uploads/` directory

### Common Hosting Issues

1. **File Permissions**: Set 755 for directories and 644 for files
2. **PHP Version**: Ensure PHP 7.4+ is available
3. **Database Connection**: Verify database credentials and host
4. **Session Issues**: Check session save path permissions

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify MySQL service is running
   - Check database credentials in `config/db_config.php`
   - Ensure database exists and user has privileges

2. **Session Not Working**
   - Check PHP session configuration
   - Verify session save directory permissions
   - Clear browser cookies and cache

3. **File Upload Issues**
   - Check `uploads/` directory permissions (755)
   - Verify PHP file upload settings in `php.ini`
   - Check file size limits

4. **AI Integration Not Working**
   - Verify OpenAI API key is valid
   - Check internet connection
   - Verify cURL is enabled in PHP

### Error Messages

- "Access Denied": Check user role and permissions
- "Database Error": Verify database connection and table structure
- "File Upload Failed": Check file permissions and size limits
- "API Error": Verify API key and internet connection

## Viva Preparation

### Key Concepts to Explain

1. **System Architecture**: 3-tier architecture with role-based access
2. **Database Design**: Normalized schema with proper relationships
3. **Mapping Logic**: AI-powered with keyword-based fallback
4. **Gap Analysis**: Algorithm for identifying curriculum gaps
5. **Security**: Session management and input validation

### Demonstration Points

1. **Login Process**: Show different dashboards for each role
2. **PO Management**: Demonstrate creating and managing POs
3. **CO-PO Mapping**: Show manual and AI-powered mapping
4. **Gap Analysis**: Explain gap identification and suggestions
5. **Report Generation**: Demonstrate report creation and export

### Technical Questions

1. **Why PHP/MySQL?** - Beginner-friendly, widely available, suitable for college projects
2. **How does AI mapping work?** - Uses ChatGPT API with keyword-based fallback
3. **How is data secured?** - Session management, input validation, prepared statements
4. **Can the system handle multiple branches?** - Yes, designed for multi-department use
5. **How to extend the system?** - Modular structure allows easy feature addition

## Future Enhancements

1. **Advanced Analytics**: More sophisticated gap analysis algorithms
2. **Mobile App**: React Native mobile application
3. **Export Formats**: PDF, Excel, and Word report exports
4. **Notification System**: Email/SMS alerts for deadlines
5. **Integration**: LMS and ERP system integration

## Support

For technical support or questions:

- Check the troubleshooting section
- Review the testing plan
- Verify all installation steps are completed

---

**Note**: This project is designed for educational purposes and college project demonstrations. It follows best practices for security and coding standards suitable for academic environments.
