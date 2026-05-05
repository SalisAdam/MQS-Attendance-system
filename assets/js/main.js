/**
 * MQS-ATT: Primary School Attendance Management System
 * Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    initSidebar();
    initAttendanceToggle();
    initConfirmDialogs();
    initSearch();
    initDatePicker();
    initTableLabels();
    initMobileTableCardView();
    initTableScrollIndicators();
});

function initSidebar() {
    const menuItems = document.querySelectorAll('.sidebar-menu .menu-item');
    const currentPage = window.location.pathname.split('/').pop();

    menuItems.forEach(item => {
        const href = item.getAttribute('href');
        if (href && href === currentPage) {
            item.classList.add('active');
        }
    });

    const toggleBtn = document.querySelector('.sidebar-toggle');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            document.querySelector('.sidebar').classList.toggle('active');
        });
    }
}

function initAttendanceToggle() {
    const attendanceItems = document.querySelectorAll('.attendance-item');

    attendanceItems.forEach(item => {
        item.addEventListener('click', function() {
            const parent = this.closest('.attendance-item');
            const allItems = parent.parentElement.querySelectorAll('.attendance-item');

            allItems.forEach(i => {
                i.classList.remove('selected', 'present', 'absent', 'late');
            });

            parent.classList.remove('present', 'absent', 'late');

            if (parent.dataset.status === 'present') {
                parent.classList.add('present');
                updateStatus(parent, 'present');
            } else if (parent.dataset.status === 'absent') {
                parent.classList.add('absent');
                updateStatus(parent, 'absent');
            } else if (parent.dataset.status === 'late') {
                parent.classList.add('late');
                updateStatus(parent, 'late');
            } else {
                const currentStatus = parent.dataset.currentStatus || 'present';
                parent.classList.add(currentStatus);
                updateStatus(parent, currentStatus);
            }
        });
    });
}

function updateStatus(element, status) {
    const statusLabel = element.querySelector('.status-label');
    const input = element.querySelector('input[type="hidden"]');

    element.dataset.currentStatus = status;
    element.classList.add('selected');

    if (status === 'present') {
        statusLabel.textContent = 'Present';
        element.classList.remove('absent', 'late');
        element.classList.add('present');
    } else if (status === 'absent') {
        statusLabel.textContent = 'Absent';
        element.classList.remove('present', 'late');
        element.classList.add('absent');
    } else if (status === 'late') {
        statusLabel.textContent = 'Late';
        element.classList.remove('present', 'absent');
        element.classList.add('late');
    }

    if (input) {
        input.value = status;
    }
}

function initConfirmDialogs() {
    const deleteButtons = document.querySelectorAll('[data-confirm]');

    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            const message = this.dataset.confirm || 'Are you sure you want to delete this item?';
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    });
}

function initSearch() {
    const searchInputs = document.querySelectorAll('[data-search]');

    searchInputs.forEach(input => {
        input.addEventListener('keyup', function() {
            const target = this.dataset.search;
            const term = this.value.toLowerCase();

            if (target) {
                const rows = document.querySelectorAll(target);
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(term)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
        });
    });
}

function initDatePicker() {
    const datePickers = document.querySelectorAll('[type="date"]');

    datePickers.forEach(picker => {
        if (picker.value === '') {
            const today = new Date().toISOString().split('T')[0];
            picker.value = today;
        }
    });
}

function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert-custom ${type} fade-in`;
    alertDiv.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-circle' : 'info-circle'}"></i>
        <span>${message}</span>
    `;

    const container = document.querySelector('.page-content');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);

        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
}

function showLoading() {
    const overlay = document.createElement('div');
    overlay.className = 'loading-overlay';
    overlay.innerHTML = '<div class="spinner"></div>';
    document.body.appendChild(overlay);
}

function hideLoading() {
    const overlay = document.querySelector('.loading-overlay');
    if (overlay) {
        overlay.remove();
    }
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

function formatTime(timeString) {
    const [hours, minutes] = timeString.split(':');
    const date = new Date();
    date.setHours(parseInt(hours));
    date.setMinutes(parseInt(minutes));

    return date.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit'
    });
}

function validateForm(form) {
    const inputs = form.querySelectorAll('[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });

    return isValid;
}

document.addEventListener('submit', function(e) {
    const form = e.target;
    if (form.dataset.validate === 'true') {
        if (!validateForm(form)) {
            e.preventDefault();
            showAlert('Please fill in all required fields', 'danger');
        }
    }
});

const tabs = document.querySelectorAll('[data-tab]');

tabs.forEach(tab => {
    tab.addEventListener('click', function() {
        const target = this.dataset.tab;
        const parent = this.closest('.tabs-container');

        parent.querySelectorAll('[data-tab]').forEach(t => t.classList.remove('active'));
        parent.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));

        this.classList.add('active');
        parent.querySelector(`#${target}`).classList.add('active');
    });
});

function exportToCSV(data, filename) {
    const csv = data.map(row => row.join(',')).join('\n');
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    a.click();
    window.URL.revokeObjectURL(url);
}

function printElement(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        const printWindow = window.open('', '', 'height=600,width=800');
        printWindow.document.write('<html><head><title>Print</title>');
        printWindow.document.write('<link rel="stylesheet" href="assets/css/style.css">');
        printWindow.document.write('</head><body>');
        printWindow.document.write(element.innerHTML);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        printWindow.print();
    }
}

function initTableLabels() {
    const tables = document.querySelectorAll('.table-custom:not(.card-view)');
    
    tables.forEach(table => {
        const headers = table.querySelectorAll('thead th');
        const headerTexts = Array.from(headers).map(h => h.textContent.trim());
        
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            cells.forEach((cell, index) => {
                if (headerTexts[index]) {
                    cell.setAttribute('data-label', headerTexts[index]);
                }
            });
        });
    });
}

function initMobileTableCardView() {
    function checkViewport() {
        const tables = document.querySelectorAll('.table-custom');
        
        if (window.innerWidth <= 480) {
            tables.forEach(table => {
                if (!table.classList.contains('card-view')) {
                    table.classList.add('card-view');
                }
            });
        } else {
            tables.forEach(table => {
                table.classList.remove('card-view');
            });
        }
    }
    
    checkViewport();
    window.addEventListener('resize', checkViewport);
}

function initTableScrollIndicators() {
    const tableResponsiveDivs = document.querySelectorAll('.table-responsive');
    
    tableResponsiveDivs.forEach(div => {
        div.addEventListener('scroll', function() {
            if (this.scrollLeft > 0) {
                this.classList.add('scrolled');
            } else {
                this.classList.remove('scrolled');
            }
        });
    });
}