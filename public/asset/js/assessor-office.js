/**
 * City Assessor's Office - External Services JavaScript
 * Handles all functionality for the City Assessor's Office interface
 */

class AssessorOffice {
    constructor() {
        this.currentSection = 'dashboard-section';
        this.currentTheme = 'light';
        this.baseUrl = window.baseUrl || '';
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.initializeClock();
        this.showWelcomeNotification();
        this.updateUserStatus();
    }

    setupEventListeners() {
        // Close dropdowns when clicking outside
        document.addEventListener('click', (event) => {
            const dropdown = document.getElementById('profileDropdownMenu');
            const profile = document.querySelector('.user-profile');
            
            if (profile && !profile.contains(event.target)) {
                if (dropdown) {
                    dropdown.style.display = 'none';
                }
            }
        });

        // Handle mobile navigation
        document.querySelectorAll('.mobile-nav-item').forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                const section = item.getAttribute('onclick')?.match(/showSection\('([^']+)'\)/)?.[1];
                if (section) {
                    this.showSection(section);
                }
            });
        });
    }

    // Section Management
    showSection(sectionName) {
        // Hide all sections
        document.querySelectorAll('.content-section').forEach(section => {
            section.classList.remove('active');
        });

        // Show selected section
        const targetSection = document.getElementById(sectionName);
        if (targetSection) {
            targetSection.classList.add('active');
        }

        // Update navigation
        document.querySelectorAll('.nav-link, .mobile-nav-item').forEach(link => {
            link.classList.remove('active');
        });

        document.querySelectorAll(`[onclick*="showSection('${sectionName}')"]`).forEach(link => {
            link.classList.add('active');
        });

        this.currentSection = sectionName;
        this.updatePageTitle(sectionName);
    }

    updatePageTitle(sectionName) {
        const titles = {
            'dashboard-section': 'Dashboard',
            'transactions-section': 'Active Transactions',
            'appointments-section': 'Appointments',
            'documents-section': 'Document Verification',
            'assessments-section': 'Property Assessments',
            'reports-section': 'Reports & Analytics'
        };
        
        const title = titles[sectionName] || 'City Assessor Office';
        document.title = `Office of the City Assessor - ${title} - iAssess`;
    }



    // Notification System
    showAdvancedNotification(title, message, type = 'info', duration = 5000) {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                <strong style="color: #333;">${title}</strong>
                <button onclick="this.parentElement.parentElement.remove()" 
                        style="background: none; border: none; font-size: 1.2rem; cursor: pointer; margin-left: auto;">&times;</button>
            </div>
            <p style="margin: 0; color: #666;">${message}</p>
        `;

        const container = document.getElementById('notificationCenter');
        if (container) {
            container.appendChild(notification);

            // Show notification
            setTimeout(() => {
                notification.classList.add('show');
            }, 100);

            // Auto-remove
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 300);
            }, duration);
        }
    }

    // Clock Management
    initializeClock() {
        this.updateHeaderClock();
        setInterval(() => this.updateHeaderClock(), 1000);
    }

    updateHeaderClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', {
            hour12: true,
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        const dateString = now.toLocaleDateString('en-US', {
            weekday: 'short',
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });

        const clockElement = document.getElementById('headerClock');
        if (clockElement) {
            clockElement.innerHTML = `${timeString}<br><small>${dateString}</small>`;
        }
    }

    // User Status Management
    updateUserStatus() {
        const statusElement = document.getElementById('userStatus');
        if (statusElement) {
            statusElement.className = 'user-status online';
        }
    }

    // Theme Management
    toggleTheme() {
        this.currentTheme = this.currentTheme === 'light' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', this.currentTheme);
        
        const themeIcon = document.getElementById('themeIcon');
        if (themeIcon) {
            themeIcon.className = this.currentTheme === 'light' ? 'fas fa-moon' : 'fas fa-sun';
        }
        
        this.showAdvancedNotification(
            'Theme Changed', 
            `Switched to ${this.currentTheme} mode`, 
            'success', 
            2000
        );
    }

    // Profile Dropdown
    toggleProfileDropdown() {
        const dropdown = document.getElementById('profileDropdownMenu');
        if (dropdown) {
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        }
    }

    // Modal Management
    openModal(modalId) {
        this.showAdvancedNotification(
            'Feature Coming Soon', 
            `${modalId} functionality will be available in the next update.`, 
            'info'
        );
    }

    closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'none';
        }
    }

    // Help and Support
    showHelp() {
        this.showAdvancedNotification(
            'Help & Support', 
            'Help documentation will open in a new window.', 
            'info'
        );
    }

    // Logout
    logout() {
        this.showAdvancedNotification(
            'Logging out...', 
            'Please wait while we securely log you out.', 
            'info', 
            2000
        );

        // Clear storage
        localStorage.clear();
        sessionStorage.clear();

        // Redirect after delay
        setTimeout(() => {
            window.location.href = `${this.baseUrl}auth/logout`;
        }, 1000);
    }

    // Notification Management
    toggleNotificationDropdown() {
        const dropdown = document.getElementById('notificationDropdownMenu');
        if (dropdown) {
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        }
    }

    markAllAsRead() {
        this.showAdvancedNotification(
            'Notifications', 
            'All notifications marked as read.', 
            'success'
        );
    }

    viewAllNotifications() {
        this.showAdvancedNotification(
            'View All Notifications', 
            'Opening notification center...', 
            'info'
        );
    }

    // Welcome Notification
    showWelcomeNotification() {
        setTimeout(() => {
            this.showAdvancedNotification(
                'Welcome to City Assessor Office', 
                'iAssess system loaded successfully. All services operational.', 
                'success', 
                4000
            );
        }, 1000);
    }

    // Search Functionality
    searchServices(query) {
        if (query.length > 2) {
            const serviceCards = document.querySelectorAll('.service-card');
            serviceCards.forEach(card => {
                const title = card.querySelector('.service-title')?.textContent.toLowerCase() || '';
                const code = card.querySelector('.service-code')?.textContent.toLowerCase() || '';
                const description = card.querySelector('.service-description')?.textContent.toLowerCase() || '';
                
                const matches = title.includes(query.toLowerCase()) || 
                              code.includes(query.toLowerCase()) || 
                              description.includes(query.toLowerCase());
                
                card.style.display = matches ? 'block' : 'none';
            });
        }
    }

    // Utility Functions
    formatCurrency(amount) {
        return new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP'
        }).format(amount);
    }

    formatDate(date) {
        return new Intl.DateTimeFormat('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        }).format(new Date(date));
    }

    // Error Handling
    handleError(error, context = '') {
        console.error(`Error in ${context}:`, error);
        this.showAdvancedNotification(
            'Error', 
            'An error occurred. Please try again.', 
            'error'
        );
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.assessorOffice = new AssessorOffice();
});

// Global functions for onclick handlers
function showSection(sectionName) {
    if (window.assessorOffice) {
        window.assessorOffice.showSection(sectionName);
    }
}



function toggleTheme() {
    if (window.assessorOffice) {
        window.assessorOffice.toggleTheme();
    }
}

function toggleProfileDropdown() {
    if (window.assessorOffice) {
        window.assessorOffice.toggleProfileDropdown();
    }
}

function toggleNotificationDropdown() {
    if (window.assessorOffice) {
        window.assessorOffice.toggleNotificationDropdown();
    }
}

function markAllAsRead() {
    if (window.assessorOffice) {
        window.assessorOffice.markAllAsRead();
    }
}

function viewAllNotifications() {
    if (window.assessorOffice) {
        window.assessorOffice.viewAllNotifications();
    }
}

function openModal(modalId) {
    if (window.assessorOffice) {
        window.assessorOffice.openModal(modalId);
    }
}

function showHelp() {
    if (window.assessorOffice) {
        window.assessorOffice.showHelp();
    }
}

function logout() {
    if (window.assessorOffice) {
        window.assessorOffice.logout();
    }
} 

// Document Verification Functions
window.previewDocument = function(documentId) {
    showAdvancedNotification('Document Preview', `Opening preview for document ID: ${documentId}`, 'info');
    // TODO: Implement document preview modal
};

window.downloadDocument = function(documentId) {
    showAdvancedNotification('Downloading Document', `Starting download for document ID: ${documentId}`, 'info');
    // TODO: Implement document download
};

window.verifyDocument = function(documentId) {
    showAdvancedNotification('Document Verification', `Verifying document ID: ${documentId}`, 'success');
    // TODO: Implement document verification
};

window.rejectDocument = function(documentId) {
    showAdvancedNotification('Document Rejection', `Rejecting document ID: ${documentId}`, 'warning');
    // TODO: Implement document rejection with reason modal
};

window.requestRevision = function(documentId) {
    showAdvancedNotification('Revision Request', `Requesting revision for document ID: ${documentId}`, 'info');
    // TODO: Implement revision request modal
};

window.viewVerificationDetails = function(documentId) {
    showAdvancedNotification('Verification Details', `Loading verification details for document ID: ${documentId}`, 'info');
    // TODO: Implement verification details modal
};

window.viewRejectionReason = function(documentId) {
    showAdvancedNotification('Rejection Reason', `Loading rejection reason for document ID: ${documentId}`, 'info');
    // TODO: Implement rejection reason modal
};

window.viewDocumentHistory = function(documentId) {
    showAdvancedNotification('Document History', `Loading history for document ID: ${documentId}`, 'info');
    // TODO: Implement document history modal
};

window.bulkVerify = function() {
    showAdvancedNotification('Bulk Verification', 'Opening bulk verification interface...', 'info');
    // TODO: Implement bulk verification interface
};

    // Tool Filtering Functions
    window.filterTools = function(category) {
        const toolCards = document.querySelectorAll('.tool-card');
        const categoryButtons = document.querySelectorAll('.tool-categories .btn');
        
        // Update active button
        categoryButtons.forEach(btn => btn.classList.remove('active', 'btn-primary'));
        categoryButtons.forEach(btn => {
            if (btn.textContent.toLowerCase().includes(category) || (category === 'all' && btn.textContent.includes('All'))) {
                btn.classList.add('active', 'btn-primary');
            }
        });
        
        // Filter tools
        toolCards.forEach(card => {
            if (category === 'all' || card.dataset.category === category) {
                card.style.display = 'block';
                card.style.animation = 'fadeInUp 0.3s ease';
            } else {
                card.style.display = 'none';
            }
        });
    };

    // Specialized Tool Functions
    window.openTaxCalculator = function() {
        showAdvancedNotification('Tax Calculator', 'Opening tax computation tool...', 'info');
        // TODO: Implement tax calculator modal
    };

    window.openDataBackup = function() {
        showAdvancedNotification('Data Backup', 'Initiating data backup process...', 'warning');
        // TODO: Implement data backup functionality
    };

    window.runSystemDiagnostics = function() {
        showAdvancedNotification('System Diagnostics', 'Running system diagnostics...', 'info');
        // TODO: Implement system diagnostics
    };

    window.viewAuditTrail = function() {
        showAdvancedNotification('Audit Trail', 'Loading audit trail data...', 'info');
        // TODO: Implement audit trail viewer
    };

    // Property Owners Table Functions
    window.applyOwnerFilters = function() {
        const statusFilter = document.getElementById('statusFilter').value;
        const propertyTypeFilter = document.getElementById('propertyTypeFilter').value;
        const barangayFilter = document.getElementById('barangayFilter').value;
        
        showAdvancedNotification('Filters Applied', `Filtering by Status: ${statusFilter}, Type: ${propertyTypeFilter}, Barangay: ${barangayFilter}`, 'info');
        // TODO: Implement actual filtering logic
    };

    window.viewOwnerDetails = function(ownerId) {
        showAdvancedNotification('Owner Details', `Loading details for owner ID: ${ownerId}`, 'info');
        // TODO: Open owner details modal
        openOwnerDetailsModal(ownerId);
    };

    window.viewOwnerProperties = function(ownerId) {
        showAdvancedNotification('Owner Properties', `Loading properties for owner ID: ${ownerId}`, 'info');
        // TODO: Open owner properties modal
        openOwnerPropertiesModal(ownerId);
    };

    window.contactOwner = function(ownerId) {
        showAdvancedNotification('Contact Owner', `Opening contact options for owner ID: ${ownerId}`, 'info');
        // TODO: Open contact modal
        openContactModal(ownerId);
    };

    window.editOwner = function(ownerId) {
        showAdvancedNotification('Edit Owner', `Opening edit form for owner ID: ${ownerId}`, 'info');
        // TODO: Open edit owner modal
        openEditOwnerModal(ownerId);
    };

    // Modal Functions
    function openOwnerDetailsModal(ownerId) {
        // TODO: Implement owner details modal
        console.log('Opening owner details modal for ID:', ownerId);
    }

    function openOwnerPropertiesModal(ownerId) {
        // TODO: Implement owner properties modal
        console.log('Opening owner properties modal for ID:', ownerId);
    }

    function openContactModal(ownerId) {
        // TODO: Implement contact modal
        console.log('Opening contact modal for ID:', ownerId);
    }

    function openEditOwnerModal(ownerId) {
        // TODO: Implement edit owner modal
        console.log('Opening edit owner modal for ID:', ownerId);
    }

    // Search Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('ownerSearch');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const tableRows = document.querySelectorAll('#ownersTable tbody tr');
                
                tableRows.forEach(row => {
                    const ownerName = row.querySelector('.owner-name').textContent.toLowerCase();
                    const ownerEmail = row.querySelector('.contact-item span').textContent.toLowerCase();
                    const ownerAddress = row.querySelector('.owner-address').textContent.toLowerCase();
                    
                    if (ownerName.includes(searchTerm) || ownerEmail.includes(searchTerm) || ownerAddress.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
    });

    // Mobile sidebar toggle
    window.toggleSidebar = function() {
        const sidebar = document.querySelector('.assessor-sidebar');
        sidebar.classList.toggle('show');
    }; 

