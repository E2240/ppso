# Production Planning Optimization System (PPOS)

A web-based linear programming optimization system designed to help small factories and industries determine the optimal number of units to produce for maximum profit, considering resource constraints.

## 🚀 Features

- **Real-time Optimization**: JavaScript LP solver for instant calculations
- **User Management**: Secure login/registration system
- **Data Management**: Add products, resources, and constraints
- **Visual Results**: Interactive charts and tables
- **Report Generation**: PDF/CSV export capabilities
- **Responsive Design**: Works on desktop and mobile devices

## 🛠️ Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Backend**: PHP 8+
- **Database**: MySQL
- **LP Solver**: javascript-lp-solver library
- **Charts**: Chart.js
- **Development**: VS Code + WAMP Server

## 📁 Project Structure

```
PPOS/
├── index.php                 # Home page with login/register
├── dashboard.php            # Main dashboard
├── config/
│   └── database.php         # Database configuration
├── includes/
│   └── functions.php        # Utility functions
├── auth/
│   ├── login.php           # Login handler
│   ├── register.php        # Registration handler
│   └── logout.php          # Logout handler
├── products/
│   ├── manage.php          # Product management
│   └── add.php             # Add product form
├── resources/
│   ├── manage.php          # Resource management
│   └── add.php             # Add resource form
├── constraints/
│   ├── manage.php          # Constraint management
│   └── add.php             # Add constraint form
├── optimize/
│   └── index.php           # Optimization page
├── results/
│   └── index.php           # Results visualization
├── reports/
│   └── index.php           # Report generation
├── api/
│   ├── get_optimization_data.php  # API for optimization data
│   └── save_results.php           # API for saving results
├── assets/
│   ├── css/
│   │   └── style.css        # Main stylesheet
│   └── js/
│       ├── main.js         # Main JavaScript utilities
│       └── lp-solver.js    # LP solver integration
└── database/
    └── schema.sql          # Database schema
```

## 🗄️ Database Schema

The system uses the following MySQL tables:

- **users**: User accounts and authentication
- **products**: Product information and profit per unit
- **resources**: Available resources and quantities
- **constraints**: Resource usage per product
- **results**: Optimization results storage
- **activity_logs**: User activity tracking
- **optimization_sessions**: Optimization session management

## 🚀 Installation & Setup

### Prerequisites

- WAMP Server (Windows) or XAMPP (Cross-platform)
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Modern web browser

### Installation Steps

1. **Clone/Download the project** to your WAMP `www` directory:
   ```
   C:\wamp64\www\PPOS\
   ```

2. **Start WAMP Server** and ensure Apache and MySQL are running

3. **Create the database**:
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `ppos_db`
   - Import the schema from `database/schema.sql`

4. **Configure database connection** (if needed):
   - Edit `config/database.php` to match your MySQL credentials
   - Default settings work with WAMP's default configuration

5. **Access the application**:
   - Open http://localhost/PPOS in your browser
   - Register a new account or use the default admin account:
     - Username: `admin`
     - Password: `password`

## 📖 Usage Guide

### 1. Getting Started

1. **Login** to your account
2. **Add Products**: Define products with profit per unit
3. **Add Resources**: Specify available resources and quantities
4. **Set Constraints**: Define how much of each resource each product uses
5. **Run Optimization**: Calculate optimal production quantities
6. **View Results**: Analyze the optimization results
7. **Generate Reports**: Export results for further analysis

### 2. Example Scenario

**Products:**
- Chair: K300 profit per unit
- Table: K500 profit per unit

**Resources:**
- Wood: 60 units available
- Labor: 40 hours available

**Constraints:**
- Chair uses 4 units of wood and 2 hours of labor
- Table uses 6 units of wood and 3 hours of labor

**Optimization Result:**
- Produce 6 chairs and 8 tables
- Maximum profit: K6,400

### 3. Linear Programming Model

The system solves the following LP problem:

```
Maximize: 300x₁ + 500x₂
Subject to:
  4x₁ + 6x₂ ≤ 60  (Wood constraint)
  2x₁ + 3x₂ ≤ 40  (Labor constraint)
  x₁, x₂ ≥ 0      (Non-negativity)
```

Where:
- x₁ = number of chairs to produce
- x₂ = number of tables to produce

## 🔧 API Endpoints

### GET `/api/get_optimization_data.php`
Returns products, resources, and constraints for optimization.

**Response:**
```json
{
  "success": true,
  "products": [...],
  "resources": [...],
  "constraints": [...]
}
```

### POST `/api/save_results.php`
Saves optimization results to the database.

**Request Body:**
```json
{
  "results": {
    "totalProfit": 6400,
    "products": [...],
    "resourceUtilization": {...}
  }
}
```

## 🎨 Customization

### Styling
- Edit `assets/css/style.css` for custom styling
- Bootstrap 5 classes are used throughout
- Responsive design for mobile compatibility

### JavaScript
- `assets/js/main.js`: Utility functions and common functionality
- `assets/js/lp-solver.js`: LP solver integration and optimization logic

### Database
- Modify `database/schema.sql` for additional fields
- Update `config/database.php` for different database configurations

## 🔒 Security Features

- **Password Hashing**: Uses PHP's `password_hash()` function
- **SQL Injection Prevention**: Prepared statements throughout
- **XSS Protection**: Input sanitization and output escaping
- **Session Management**: Secure PHP sessions
- **CSRF Protection**: Form tokens (can be implemented)

## 📊 Performance Considerations

- **Client-side Optimization**: LP solver runs in the browser
- **Database Indexing**: Optimized queries with proper indexes
- **Caching**: Session-based caching for user data
- **Responsive Design**: Optimized for various screen sizes

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection Error**:
   - Check WAMP/XAMPP is running
   - Verify database credentials in `config/database.php`
   - Ensure `ppos_db` database exists

2. **LP Solver Not Working**:
   - Check browser console for JavaScript errors
   - Ensure `javascript-lp-solver` library is loaded
   - Verify data is properly formatted

3. **Permission Errors**:
   - Check file permissions in WAMP directory
   - Ensure PHP has write access to session directory

### Debug Mode

Enable error reporting by adding to the top of PHP files:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is open source and available under the MIT License.

## 📞 Support

For support and questions:
- Create an issue in the repository
- Check the troubleshooting section
- Review the code comments for implementation details

## 🔮 Future Enhancements

- **Multi-objective Optimization**: Handle multiple objectives simultaneously
- **Sensitivity Analysis**: Analyze how changes in parameters affect results
- **Advanced Reporting**: More detailed analytics and visualizations
- **API Integration**: Connect with external ERP systems
- **Mobile App**: Native mobile application
- **Real-time Collaboration**: Multiple users working on the same optimization

---

**Built with ❤️ for efficient production planning and optimization**
