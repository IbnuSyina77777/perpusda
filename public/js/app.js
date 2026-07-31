/* ============================================
   Perpustakaan SMK Dharma Agung - App JavaScript
   ============================================ */

document.addEventListener('DOMContentLoaded', function () {
    initThemeToggle();
    initSidebar();
    initDropdowns();
    initToasts();
    initDeleteConfirmation();
    initFileUpload();
    initAnimations();
});

/* ============================================
   Theme Toggle (Dark/Light Mode)
   ============================================ */
function initThemeToggle() {
    const saved = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', saved);

    document.querySelectorAll('.theme-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const current = document.documentElement.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
        });
    });
}

/* ============================================
   Sidebar Toggle
   ============================================ */
function initSidebar() {
    const toggle = document.getElementById('sidebar-toggle');
    const body = document.body;
    const overlay = document.getElementById('mobile-overlay');

    if (toggle) {
        toggle.addEventListener('click', function () {
            if (window.innerWidth <= 768) {
                const sidebar = document.querySelector('.sidebar');
                sidebar.classList.toggle('mobile-open');
                if (overlay) overlay.classList.toggle('show');
            } else {
                body.classList.toggle('sidebar-collapsed');
                localStorage.setItem('sidebar-collapsed', body.classList.contains('sidebar-collapsed'));
            }
        });
    }

    if (overlay) {
        overlay.addEventListener('click', function () {
            document.querySelector('.sidebar').classList.remove('mobile-open');
            overlay.classList.remove('show');
        });
    }

    // Restore sidebar state
    if (window.innerWidth > 768 && localStorage.getItem('sidebar-collapsed') === 'true') {
        body.classList.add('sidebar-collapsed');
    }
}

/* ============================================
   Dropdowns
   ============================================ */
function initDropdowns() {
    document.querySelectorAll('.dropdown').forEach(function (dropdown) {
        const trigger = dropdown.querySelector('.dropdown-trigger');
        const menu = dropdown.querySelector('.dropdown-menu');

        if (trigger && menu) {
            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                // Close all other dropdowns
                document.querySelectorAll('.dropdown-menu.show').forEach(function (m) {
                    if (m !== menu) m.classList.remove('show');
                });
                menu.classList.toggle('show');
            });
        }
    });

    document.addEventListener('click', function () {
        document.querySelectorAll('.dropdown-menu.show').forEach(function (m) {
            m.classList.remove('show');
        });
    });
}

/* ============================================
   Toast Notification System
   ============================================ */
function initToasts() {
    // Auto-show toasts from session flash
    const container = document.getElementById('toast-container');
    if (!container) return;

    container.querySelectorAll('.toast').forEach(function (toast) {
        setTimeout(function () {
            toast.style.animation = 'fadeOut 0.3s ease forwards';
            setTimeout(function () { toast.remove(); }, 300);
        }, 4000);

        const close = toast.querySelector('.toast-close');
        if (close) {
            close.addEventListener('click', function () {
                toast.style.animation = 'fadeOut 0.3s ease forwards';
                setTimeout(function () { toast.remove(); }, 300);
            });
        }
    });
}

window.showToast = function (message, type) {
    type = type || 'success';
    var container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    var icons = {
        success: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
        error: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
        warning: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
        info: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>'
    };

    var toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.innerHTML = (icons[type] || icons.info) +
        '<span>' + message + '</span>' +
        '<button class="toast-close">' +
        '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>' +
        '</button>';

    container.appendChild(toast);

    toast.querySelector('.toast-close').addEventListener('click', function () {
        toast.style.animation = 'fadeOut 0.3s ease forwards';
        setTimeout(function () { toast.remove(); }, 300);
    });

    setTimeout(function () {
        toast.style.animation = 'fadeOut 0.3s ease forwards';
        setTimeout(function () { toast.remove(); }, 300);
    }, 4000);
};

/* ============================================
   Delete Confirmation
   ============================================ */
function initDeleteConfirmation() {
    document.querySelectorAll('.btn-delete').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });
}

/* ============================================
   File Upload Preview
   ============================================ */
function initFileUpload() {
    document.querySelectorAll('.file-upload').forEach(function (upload) {
        var input = upload.querySelector('input[type="file"]');
        if (!input) return;

        upload.addEventListener('click', function () { input.click(); });
        upload.addEventListener('dragover', function (e) {
            e.preventDefault();
            upload.classList.add('dragover');
        });
        upload.addEventListener('dragleave', function () {
            upload.classList.remove('dragover');
        });
        upload.addEventListener('drop', function (e) {
            e.preventDefault();
            upload.classList.remove('dragover');
            input.files = e.dataTransfer.files;
            handleFilePreview(input, upload);
        });
        input.addEventListener('change', function () {
            handleFilePreview(input, upload);
        });
    });
}

function handleFilePreview(input, upload) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            var preview = upload.querySelector('.file-preview');
            if (!preview) {
                preview = document.createElement('div');
                preview.className = 'file-preview';
                preview.style.cssText = 'margin-top:12px;';
                upload.appendChild(preview);
            }

            if (input.files[0].type.startsWith('image/')) {
                preview.innerHTML = '<img src="' + e.target.result + '" style="max-width:160px;max-height:200px;border-radius:8px;object-fit:cover;">';
            } else {
                preview.innerHTML = '<p style="font-size:12px;color:var(--text-secondary);">File: ' + input.files[0].name + '</p>';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

/* ============================================
   Scroll Animations
   ============================================ */
function initAnimations() {
    var cards = document.querySelectorAll('.stat-card, .card');
    cards.forEach(function (card, index) {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s ease ' + (index * 0.08) + 's, transform 0.5s ease ' + (index * 0.08) + 's';

        setTimeout(function () {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100);
    });
}
