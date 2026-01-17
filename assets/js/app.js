/**
 * Dashboard Manajemen Sekolah - Main JavaScript
 */

// DOM Ready
document.addEventListener('DOMContentLoaded', function() {
    initSidebar();
    initDropdowns();
    initModals();
});

/**
 * Sidebar Toggle Functionality
 */
function initSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mainWrapper = document.getElementById('mainWrapper');
    const sidebarToggle = document.getElementById('sidebarToggle');
    
    if (!sidebarToggle || !sidebar) return;
    
    // Load saved state
    const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    if (isCollapsed && window.innerWidth > 768) {
        sidebar.classList.add('collapsed');
        mainWrapper?.classList.add('sidebar-collapsed');
    }
    
    sidebarToggle.addEventListener('click', function() {
        if (window.innerWidth <= 768) {
            // Mobile: toggle mobile-open class
            sidebar.classList.toggle('mobile-open');
        } else {
            // Desktop: toggle collapsed class with animation
            sidebar.classList.toggle('collapsed');
            mainWrapper?.classList.toggle('sidebar-collapsed');
            
            // Add ripple effect to toggle button
            createRipple(this);
            
            // Save state
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        }
        
        // Reinitialize icons after toggle
        setTimeout(() => lucide.createIcons(), 100);
    });
    
    // Close mobile sidebar on outside click
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768 && 
            sidebar.classList.contains('mobile-open') &&
            !sidebar.contains(e.target) && 
            !sidebarToggle.contains(e.target)) {
            sidebar.classList.remove('mobile-open');
        }
    });
    
    // Add ripple effect to nav links
    initNavLinkEffects();
}

/**
 * Add ripple effects to navigation links
 */
function initNavLinkEffects() {
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Create ripple effect
            const ripple = document.createElement('span');
            ripple.style.cssText = `
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.3);
                transform: scale(0);
                animation: rippleEffect 0.6s ease-out;
                pointer-events: none;
            `;
            
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            
            this.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        });
        
        // Add hover glow effect
        link.addEventListener('mouseenter', function() {
            const icon = this.querySelector('.icon');
            if (icon && !this.classList.contains('active')) {
                icon.style.filter = 'drop-shadow(0 0 8px rgba(99, 102, 241, 0.6))';
            }
        });
        
        link.addEventListener('mouseleave', function() {
            const icon = this.querySelector('.icon');
            if (icon && !this.classList.contains('active')) {
                icon.style.filter = '';
            }
        });
    });
}

/**
 * Create ripple effect on element
 */
function createRipple(element) {
    const ripple = document.createElement('span');
    ripple.style.cssText = `
        position: absolute;
        border-radius: 50%;
        background: rgba(99, 102, 241, 0.5);
        width: 100px;
        height: 100px;
        margin-top: -50px;
        margin-left: -50px;
        top: 50%;
        left: 50%;
        transform: scale(0);
        animation: rippleEffect 0.6s ease-out;
        pointer-events: none;
    `;
    
    element.style.position = 'relative';
    element.appendChild(ripple);
    
    setTimeout(() => ripple.remove(), 600);
}

// Add ripple animation to CSS dynamically
if (!document.querySelector('#ripple-animation')) {
    const style = document.createElement('style');
    style.id = 'ripple-animation';
    style.textContent = `
        @keyframes rippleEffect {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
}

/**
 * Dropdown Functionality
 */
function initDropdowns() {
    // Submenu toggles in sidebar
    document.querySelectorAll('.nav-item.has-submenu > .nav-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const parent = this.closest('.nav-item');
            parent.classList.toggle('open');
        });
    });
    
    // User dropdown
    const userDropdownBtn = document.getElementById('userDropdownBtn');
    if (userDropdownBtn) {
        userDropdownBtn.addEventListener('click', function() {
            // TODO: Implement dropdown menu
            console.log('User dropdown clicked');
        });
    }
}

/**
 * Modal Functionality
 */
function initModals() {
    // Close modal on overlay click
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal(this.id);
            }
        });
    });
    
    // Close modal on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.active').forEach(modal => {
                closeModal(modal.id);
            });
        }
    });
}

/**
 * Open Modal
 */
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

/**
 * Close Modal
 */
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

/**
 * Toast Notification
 */
function showToast(message, type = 'info', duration = 4000) {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const icons = {
        success: 'check-circle',
        error: 'x-circle',
        warning: 'alert-triangle',
        info: 'info'
    };
    
    toast.innerHTML = `
        <i data-lucide="${icons[type] || icons.info}" width="20" height="20" style="color: var(--${type === 'error' ? 'danger' : type})"></i>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()" style="margin-left: auto; opacity: 0.6;">
            <i data-lucide="x" width="16" height="16"></i>
        </button>
    `;
    
    container.appendChild(toast);
    lucide.createIcons();
    
    // Auto dismiss
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease forwards';
        setTimeout(() => toast.remove(), 300);
    }, duration);
}

/**
 * Confirm Dialog
 */
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

/**
 * AJAX Helper with CSRF
 */
async function fetchData(url, options = {}) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    
    const defaultOptions = {
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken || ''
        }
    };
    
    const response = await fetch(url, { ...defaultOptions, ...options });
    
    if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
    }
    
    return response.json();
}

/**
 * Form Validation Helper
 */
function validateForm(formElement) {
    let isValid = true;
    const inputs = formElement.querySelectorAll('[required]');
    
    inputs.forEach(input => {
        const formGroup = input.closest('.form-group');
        const errorEl = formGroup?.querySelector('.form-error');
        
        if (!input.value.trim()) {
            isValid = false;
            input.classList.add('is-invalid');
            if (errorEl) errorEl.textContent = 'Field ini wajib diisi';
        } else {
            input.classList.remove('is-invalid');
            if (errorEl) errorEl.textContent = '';
        }
    });
    
    return isValid;
}

/**
 * Debounce Function for Search
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Format Number with Thousand Separator
 */
function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}

/**
 * Format Date to Indonesian
 */
function formatDate(dateStr) {
    const options = { day: 'numeric', month: 'long', year: 'numeric' };
    return new Date(dateStr).toLocaleDateString('id-ID', options);
}

/**
 * Export to PDF using Print
 */
function exportToPDF(elementId, filename = 'Laporan') {
    const element = document.getElementById(elementId);
    if (!element) {
        console.error('Element not found:', elementId);
        return;
    }
    
    // Store original title
    const originalTitle = document.title;
    
    // Set title for PDF
    document.title = filename;
    
    // Print
    window.print();
    
    // Restore title
    setTimeout(() => {
        document.title = originalTitle;
    }, 100);
}

/**
 * Export Table to CSV
 */
function exportToCSV(tableId, filename = 'export') {
    const table = document.getElementById(tableId);
    if (!table) {
        console.error('Table not found:', tableId);
        return;
    }
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        let rowData = [];
        const cols = row.querySelectorAll('td, th');
        
        cols.forEach(col => {
            // Get text content and clean it
            let data = col.textContent.trim();
            // Escape quotes and wrap in quotes
            data = '"' + data.replace(/"/g, '""') + '"';
            rowData.push(data);
        });
        
        csv.push(rowData.join(','));
    });
    
    // Create CSV string
    const csvContent = csv.join('\n');
    
    // Add BOM for UTF-8 Excel compatibility
    const BOM = '\uFEFF';
    const blob = new Blob([BOM + csvContent], { type: 'text/csv;charset=utf-8;' });
    
    // Create download link
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', filename + '.csv');
    link.style.display = 'none';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    // Show success message
    if (typeof showToast === 'function') {
        showToast('File CSV berhasil diunduh', 'success');
    }
}

/**
 * Export Table to Excel (Alternative using HTML table)
 */
function exportToExcel(tableId, filename = 'export') {
    const table = document.getElementById(tableId);
    if (!table) {
        console.error('Table not found:', tableId);
        return;
    }
    
    // Clone table
    const clonedTable = table.cloneNode(true);
    
    // Remove action buttons/columns if any
    clonedTable.querySelectorAll('.action-column, .btn, button').forEach(el => el.remove());
    
    // Create HTML with table
    const html = `
        <html xmlns:x="urn:schemas-microsoft-com:office:excel">
        <head>
            <meta charset="UTF-8">
            <style>
                table { border-collapse: collapse; width: 100%; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; font-weight: bold; }
            </style>
        </head>
        <body>${clonedTable.outerHTML}</body>
        </html>
    `;
    
    // Create blob and download
    const blob = new Blob(['\uFEFF' + html], { type: 'application/vnd.ms-excel' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = filename + '.xls';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    if (typeof showToast === 'function') {
        showToast('File Excel berhasil diunduh', 'success');
    }
}