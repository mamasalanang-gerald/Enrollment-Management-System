// UI helpers - Enhanced with modern styling
function toast(msg, type = 'info', timeout = 3000) {
    const t = document.createElement('div');
    t.className = 'toast-notification';
    t.textContent = msg;
    
    // Add type styling
    const icons = {
        success: '✅',
        error: '❌',
        warning: '⚠️',
        info: 'ℹ️'
    };
    t.innerHTML = `<span class="toast-icon">${icons[type] || icons.info}</span><span class="toast-message">${msg}</span>`;
    
    t.style.cssText = `
        position: fixed;
        right: 24px;
        top: 24px;
        background: var(--bg-secondary, #fff);
        color: var(--text-primary, #0f172a);
        padding: 16px 20px;
        border-radius: var(--radius-md, 10px);
        box-shadow: var(--shadow-lg, 0 10px 15px -3px rgba(0,0,0,0.1));
        z-index: 1500;
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 300px;
        max-width: 500px;
        border-left: 4px solid var(--${type === 'error' ? 'danger' : type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'info'}, #06b6d4);
        animation: slideInRight 0.3s ease-out;
        font-size: 14px;
    `;
    
    document.body.appendChild(t);
    
    setTimeout(() => {
        t.style.transition = 'opacity 0.3s, transform 0.3s';
        t.style.opacity = '0';
        t.style.transform = 'translateX(100%)';
        setTimeout(() => t.remove(), 300);
    }, timeout);
}

// Add CSS animation for toast
if (!document.getElementById('toast-styles')) {
    const style = document.createElement('style');
    style.id = 'toast-styles';
    style.textContent = `
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        .toast-icon {
            font-size: 18px;
            flex-shrink: 0;
        }
        .toast-message {
            flex: 1;
        }
    `;
    document.head.appendChild(style);
}

function showModal(title, message, onConfirm, onCancel) {
    const backdrop = document.querySelector('.modal-backdrop');
    if (!backdrop) {
        console.error('Modal backdrop not found in DOM');
        return;
    }
    
    const modal = backdrop.querySelector('.modal');
    backdrop.style.display = 'flex';
    modal.querySelector('h3').textContent = title;
    modal.querySelector('p').innerHTML = message;
    
    const yes = modal.querySelector('.btn.confirm');
    const no = modal.querySelector('.btn.cancel');
    
    // Remove any existing listeners by cloning
    const newYes = yes.cloneNode(true);
    const newNo = no.cloneNode(true);
    yes.parentNode.replaceChild(newYes, yes);
    no.parentNode.replaceChild(newNo, no);
    
    function cleanup() {
        backdrop.style.display = 'none';
        newYes.removeEventListener('click', ok);
        newNo.removeEventListener('click', cancel);
        document.removeEventListener('keydown', handleEsc);
    }
    
    function ok() {
        cleanup();
        if (onConfirm) onConfirm();
    }
    
    function cancel() {
        cleanup();
        if (onCancel) onCancel();
    }
    
    function handleEsc(e) {
        if (e.key === 'Escape') {
            cancel();
        }
    }
    
    newYes.addEventListener('click', ok);
    newNo.addEventListener('click', cancel);
    document.addEventListener('keydown', handleEsc);
    
    // Focus on cancel button for accessibility
    newNo.focus();
}

function confirmDelete(url) {
    showModal(
        '⚠️ Confirm Delete',
        'Are you sure you want to delete this item? This action cannot be undone.',
        () => { window.location = url; }
    );
}

function openPrint(url) {
    window.open(url, '_blank', 'noopener,noreferrer');
}

// Enhanced table utilities
function makeTableInteractive(table) {
    if (!table) return;
    
    // Add sorting on th (only if no server-side sort links)
    const ths = table.querySelectorAll('th');
    ths.forEach((th, idx) => {
        // If the header contains a sort link, don't add client-side sorting
        if (th.querySelector('a[href*="sort="]')) {
            return;
        }
        
        th.style.cursor = 'pointer';
        th.setAttribute('title', 'Click to sort');
        th.addEventListener('click', () => {
            const tbody = table.tBodies[0];
            if (!tbody) return;
            
            const rows = Array.from(tbody.rows);
            const asc = !th.classList.contains('sort-asc');
            
            // Remove all sort classes
            ths.forEach(x => x.classList.remove('sort-asc', 'sort-desc'));
            th.classList.add(asc ? 'sort-asc' : 'sort-desc');
            
            rows.sort((a, b) => {
                const aText = a.cells[idx]?.textContent?.trim() ?? '';
                const bText = b.cells[idx]?.textContent?.trim() ?? '';
                
                // Try numeric sort first
                const aNum = parseFloat(aText.replace(/[^0-9.-]/g, ''));
                const bNum = parseFloat(bText.replace(/[^0-9.-]/g, ''));
                
                if (!isNaN(aNum) && !isNaN(bNum)) {
                    return (aNum - bNum) * (asc ? 1 : -1);
                }
                
                // String comparison
                return aText.localeCompare(bText, undefined, {numeric: true}) * (asc ? 1 : -1);
            });
            
            rows.forEach(r => tbody.appendChild(r));
        });
    });

    // Row hover effects
    table.querySelectorAll('tbody tr').forEach(row => {
        const edit = row.dataset.edit;
        if (edit) {
            row.style.cursor = 'pointer';
            row.setAttribute('title', 'Double-click to edit');
            row.addEventListener('dblclick', () => window.location = edit);
        }
    });

    // Bulk select
    const headerCheckbox = table.querySelector('thead th input[type=checkbox]');
    if (headerCheckbox) {
        headerCheckbox.addEventListener('change', () => {
            const checked = headerCheckbox.checked;
            table.querySelectorAll('tbody td input[type=checkbox]').forEach(cb => {
                cb.checked = checked;
            });
        });
    }
}

// Home page dashboard initializer
function home_init() {
    const tiles = document.querySelectorAll('.tile');
    if (!tiles || tiles.length === 0) return;
    
    // Show loading state
    tiles.forEach(t => {
        const countEl = t.querySelector('.tile-count');
        if (countEl) {
            countEl.textContent = '...';
            countEl.style.opacity = '0.5';
        }
    });
    
    fetch('healthcheck.php')
        .then(r => {
            if (!r.ok) throw new Error('Network response was not ok');
            return r.json();
        })
        .then(data => {
            tiles.forEach(t => {
                const key = t.dataset.key;
                const count = data[key] ?? data.counts?.[key] ?? null;
                const countEl = t.querySelector('.tile-count');
                if (countEl) {
                    countEl.textContent = (count === null) ? '—' : String(count);
                    countEl.style.opacity = '1';
                    // Add animation
                    countEl.style.transition = 'all 0.3s ease';
                }
            });
        })
        .catch(err => {
            console.error('Failed to load dashboard data:', err);
            tiles.forEach(t => {
                const countEl = t.querySelector('.tile-count');
                if (countEl) {
                    countEl.textContent = '—';
                    countEl.style.opacity = '0.5';
                }
            });
        });
}

// Table page initializer
function initTablePage() {
    document.querySelectorAll('table.interactive').forEach(t => makeTableInteractive(t));
    
    // Enhanced client-side search filter
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        // Add clear button
        if (!searchInput.parentElement.querySelector('.search-clear')) {
            const clearBtn = document.createElement('button');
            clearBtn.className = 'search-clear';
            clearBtn.innerHTML = '✕';
            clearBtn.setAttribute('aria-label', 'Clear search');
            clearBtn.style.cssText = `
                position: absolute;
                right: 8px;
                top: 50%;
                transform: translateY(-50%);
                background: none;
                border: none;
                cursor: pointer;
                padding: 4px 8px;
                opacity: 0.5;
                transition: opacity 0.2s;
            `;
            clearBtn.addEventListener('mouseenter', () => clearBtn.style.opacity = '1');
            clearBtn.addEventListener('mouseleave', () => clearBtn.style.opacity = '0.5');
            clearBtn.addEventListener('click', () => {
                searchInput.value = '';
                searchInput.dispatchEvent(new Event('input'));
                searchInput.focus();
            });
            
            const wrapper = document.createElement('div');
            wrapper.style.position = 'relative';
            wrapper.style.display = 'inline-block';
            searchInput.parentNode.insertBefore(wrapper, searchInput);
            wrapper.appendChild(searchInput);
            wrapper.appendChild(clearBtn);
        }
        
        searchInput.addEventListener('input', () => {
            const q = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;
            
            document.querySelectorAll('table.interactive tbody tr').forEach(tr => {
                const matches = tr.textContent.toLowerCase().includes(q);
                tr.style.display = matches ? '' : 'none';
                if (matches) visibleCount++;
            });
            
            // Show/hide "no results" message
            let noResults = document.getElementById('no-results-message');
            if (q && visibleCount === 0) {
                if (!noResults) {
                    noResults = document.createElement('div');
                    noResults.id = 'no-results-message';
                    noResults.className = 'no-results';
                    noResults.textContent = 'No results found';
                    noResults.style.cssText = `
                        padding: 20px;
                        text-align: center;
                        color: var(--text-muted, #94a3b8);
                        margin: 20px 0;
                    `;
                    const table = document.querySelector('table.interactive');
                    if (table && table.parentNode) {
                        table.parentNode.insertBefore(noResults, table.nextSibling);
                    }
                }
            } else if (noResults) {
                noResults.remove();
            }
        });
    }
}

// Page initialization map
const _pageMap = {
    home: home_init,
    students: initTablePage,
    departments: initTablePage,
    programs: initTablePage,
    courses: initTablePage,
    instructors: initTablePage,
    rooms: initTablePage,
    terms: initTablePage,
    prerequisites: initTablePage,
    sections: initTablePage,
    enrollments: initTablePage
};

// Unified initPage function
function initPage(name) {
    if (_pageMap[name]) {
        try {
            _pageMap[name]();
        } catch (e) {
            console.error(`Error initializing page ${name}:`, e);
        }
    }
}

// Enhanced form validation
document.addEventListener('DOMContentLoaded', () => {
    // Add validation feedback to forms
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', (e) => {
            const requiredInputs = form.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;
            
            requiredInputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = 'var(--danger, #ef4444)';
                    input.addEventListener('input', function() {
                        this.style.borderColor = '';
                    }, { once: true });
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                toast('Please fill in all required fields', 'warning');
            }
        });
    });
    
    // Progressive enhancement: add ARIA attributes
    document.querySelectorAll('table').forEach(t => {
        t.setAttribute('role', 'table');
        t.setAttribute('aria-label', t.querySelector('caption')?.textContent || 'Data table');
    });
    
    // Add loading states to buttons
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                const originalText = submitBtn.textContent;
                submitBtn.disabled = true;
                submitBtn.textContent = 'Saving...';
                submitBtn.style.opacity = '0.7';
                
                // Re-enable after 5 seconds as fallback (in case of navigation issues)
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                    submitBtn.style.opacity = '1';
                }, 5000);
            }
        });
    });
});

// Keyboard shortcuts
document.addEventListener('keydown', (e) => {
    // Focus search on '/' key (except when typing in input fields)
    if (e.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
        const searchInput = document.querySelector('.search-input');
        if (searchInput) {
            e.preventDefault();
            searchInput.focus();
            searchInput.select();
        }
    }
    
    // Escape key closes modal
    if (e.key === 'Escape') {
        const backdrop = document.querySelector('.modal-backdrop');
        if (backdrop && backdrop.style.display === 'flex') {
            const cancelBtn = backdrop.querySelector('.btn.cancel');
            if (cancelBtn) cancelBtn.click();
        }
    }
});

// Export functions for global use
window.toast = toast;
window.showModal = showModal;
window.confirmDelete = confirmDelete;
window.openPrint = openPrint;
window.initPage = initPage;

// Global dropdown state
let currentDropdown = null;

// Dropdown toggle function - FIXED POSITIONING
function toggleDropdown(btn) {
    console.log('=== DROPDOWN CLICKED ===');
    
    // Find the dropdown container
    const dropdown = btn.closest('.dropdown');
    if (!dropdown) {
        console.error('Dropdown container not found!');
        return;
    }
    
    // Find the menu inside
    const menu = dropdown.querySelector('.dropdown-menu');
    if (!menu) {
        console.error('Menu not found!');
        return;
    }
    
    // Close previous dropdown
    if (currentDropdown && currentDropdown !== menu) {
        currentDropdown.classList.remove('show');
    }
    
    // Check if this menu is already open
    const isOpen = menu.classList.contains('show');
    
    if (!isOpen) {
        // Get button position
        const rect = btn.getBoundingClientRect();
        
        // Calculate fixed position (accounting for scroll)
        const top = rect.bottom + window.scrollY + 4;  // 4px gap below button
        const left = rect.left + window.scrollX - 140;  // Align with button, adjust for menu width
        
        // Apply position
        menu.style.position = 'fixed';
        menu.style.top = top + 'px';
        menu.style.left = left + 'px';
        
        console.log('Button rect:', { top: rect.top, left: rect.left, bottom: rect.bottom, right: rect.right });
        console.log('Dropdown position:', { top: top, left: left });
        
        // Show menu
        menu.classList.add('show');
        currentDropdown = menu;
    } else {
        // Hide menu
        menu.classList.remove('show');
        currentDropdown = null;
    }
}

// Close dropdown on outside click
document.addEventListener('click', function(e) {
    // If clicking on a dropdown link, close after
    if (e.target.closest('.dropdown-menu a')) {
        if (currentDropdown) {
            currentDropdown.classList.remove('show');
            currentDropdown = null;
        }
        return;
    }
    
    // If clicking outside dropdown, close it
    if (!e.target.closest('.dropdown')) {
        if (currentDropdown) {
            currentDropdown.classList.remove('show');
            currentDropdown = null;
        }
    }
});

window.toggleDropdown = toggleDropdown;
console.log('Dropdown function loaded');
