<?php
include 'header.php';
?>
<h2><i class="fas fa-info-circle"></i> About the System</h2>

<div style="background: var(--bg-secondary); padding: var(--spacing-xl); border-radius: var(--radius-xl); box-shadow: var(--shadow-md); margin-bottom: var(--spacing-lg);">
    <h3 style="color: var(--primary-color); margin-bottom: var(--spacing-md);">
        <i class="fas fa-graduation-cap"></i> Course Information
    </h3>
    <ul style="list-style: none; padding: 0;">
        <li style="padding: var(--spacing-sm) 0; border-bottom: 1px solid var(--border-color);">
            <i class="fas fa-book" style="color: var(--primary-color); margin-left: var(--spacing-sm);"></i>
            <strong>Course:</strong> SWER353 –WEB TECHNOLOGIES
        </li>
        <li style="padding: var(--spacing-sm) 0; border-bottom: 1px solid var(--border-color);">
            <i class="fas fa-university" style="color: var(--primary-color); margin-left: var(--spacing-sm);"></i>
            <strong>Department:</strong> Bethlehem University – Technology Department
        </li>
    </ul>
</div>

<div style="background: var(--bg-secondary); padding: var(--spacing-xl); border-radius: var(--radius-xl); box-shadow: var(--shadow-md); margin-bottom: var(--spacing-lg);">
    <h3 style="color: var(--primary-color); margin-bottom: var(--spacing-md);">
        <i class="fas fa-users"></i> Development Team
    </h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--spacing-lg);">
        <div style="padding: var(--spacing-lg); background: var(--bg-primary); border-radius: var(--radius-lg); border-left: 4px solid var(--primary-color);">
            <h4 style="color: var(--text-primary); margin-bottom: var(--spacing-sm);">
                <i class="fas fa-user" style="color: var(--primary-color);"></i> Sami
            </h4>
            <p style="margin: var(--spacing-xs) 0; color: var(--text-secondary);">
                <i class="fas fa-envelope" style="color: var(--primary-color); margin-left: var(--spacing-xs);"></i>
                <a href="mailto:202404240@bethlehem.edu" style="color: var(--primary-color); text-decoration: none;">202404240@bethlehem.edu</a>
            </p>
            <p style="margin: var(--spacing-xs) 0; color: var(--text-secondary);">
                <i class="fas fa-user-tag" style="color: var(--primary-color); margin-left: var(--spacing-xs);"></i>
                Student Developer
            </p>
        </div>
        <div style="padding: var(--spacing-lg); background: var(--bg-primary); border-radius: var(--radius-lg); border-left: 4px solid var(--secondary-color);">
            <h4 style="color: var(--text-primary); margin-bottom: var(--spacing-sm);">
                <i class="fas fa-user" style="color: var(--secondary-color);"></i> Malik
            </h4>
            <p style="margin: var(--spacing-xs) 0; color: var(--text-secondary);">
                <i class="fas fa-envelope" style="color: var(--secondary-color); margin-left: var(--spacing-xs);"></i>
                <a href="mailto:202303998@bethlehem.edu" style="color: var(--secondary-color); text-decoration: none;">202303998@bethlehem.edu</a>
            </p>
            <p style="margin: var(--spacing-xs) 0; color: var(--text-secondary);">
                <i class="fas fa-user-tag" style="color: var(--secondary-color); margin-left: var(--spacing-xs);"></i>
                Student Developer
            </p>
        </div>
        <div style="padding: var(--spacing-lg); background: var(--bg-primary); border-radius: var(--radius-lg); border-left: 4px solid var(--info-color);">
            <h4 style="color: var(--text-primary); margin-bottom: var(--spacing-sm);">
                <i class="fas fa-user" style="color: var(--info-color);"></i> Anas
            </h4>
            <p style="margin: var(--spacing-xs) 0; color: var(--text-secondary);">
                <i class="fas fa-envelope" style="color: var(--info-color); margin-left: var(--spacing-xs);"></i>
                <a href="mailto:202404126@bethlehem.edu" style="color: var(--info-color); text-decoration: none;">202404126@bethlehem.edu</a>
            </p>
            <p style="margin: var(--spacing-xs) 0; color: var(--text-secondary);">
                <i class="fas fa-user-tag" style="color: var(--info-color); margin-left: var(--spacing-xs);"></i>
                Student Developer
            </p>
        </div>
    </div>
</div>

<div style="background: var(--bg-secondary); padding: var(--spacing-xl); border-radius: var(--radius-xl); box-shadow: var(--shadow-md);">
    <h3 style="color: var(--primary-color); margin-bottom: var(--spacing-md);">
        <i class="fas fa-star"></i> System Features
    </h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: var(--spacing-md);">
        <div style="padding: var(--spacing-md); background: var(--bg-primary); border-radius: var(--radius-md);">
            <i class="fas fa-shield-alt" style="color: var(--success-color); font-size: 1.5rem; margin-bottom: var(--spacing-sm);"></i>
            <strong>Secure Authentication</strong>
            <p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: var(--spacing-xs);">
                Login & Signup with password hashing
            </p>
        </div>
        <div style="padding: var(--spacing-md); background: var(--bg-primary); border-radius: var(--radius-md);">
            <i class="fas fa-user-shield" style="color: var(--info-color); font-size: 1.5rem; margin-bottom: var(--spacing-sm);"></i>
            <strong>Role-Based Access</strong>
            <p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: var(--spacing-xs);">
                Admin, Staff, and Student roles
            </p>
        </div>
        <div style="padding: var(--spacing-md); background: var(--bg-primary); border-radius: var(--radius-md);">
            <i class="fas fa-database" style="color: var(--primary-color); font-size: 1.5rem; margin-bottom: var(--spacing-sm);"></i>
            <strong>Full CRUD Operations</strong>
            <p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: var(--spacing-xs);">
                Complete data management on all tables
            </p>
        </div>
        <div style="padding: var(--spacing-md); background: var(--bg-primary); border-radius: var(--radius-md);">
            <i class="fas fa-search" style="color: var(--warning-color); font-size: 1.5rem; margin-bottom: var(--spacing-sm);"></i>
            <strong>Search & Filtering</strong>
            <p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: var(--spacing-xs);">
                Advanced search capabilities
            </p>
        </div>
        <div style="padding: var(--spacing-md); background: var(--bg-primary); border-radius: var(--radius-md);">
            <i class="fas fa-chart-line" style="color: var(--secondary-color); font-size: 1.5rem; margin-bottom: var(--spacing-sm);"></i>
            <strong>Reports & Analytics</strong>
            <p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: var(--spacing-xs);">
                SQL-based reports and views
            </p>
        </div>
        <div style="padding: var(--spacing-md); background: var(--bg-primary); border-radius: var(--radius-md);">
            <i class="fas fa-mobile-alt" style="color: var(--accent-color); font-size: 1.5rem; margin-bottom: var(--spacing-sm);"></i>
            <strong>Responsive Design</strong>
            <p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: var(--spacing-xs);">
                Works on all devices
            </p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>