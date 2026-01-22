        </main>
        
        <footer class="main-footer">
            <p>&copy; <?= date('Y') ?> Enrollment Management System</p>
        </footer>
    </div>
    
    <!-- Modal backdrop -->
    <div class="modal-backdrop" style="display:none;">
        <div class="modal" role="dialog" aria-modal="true">
            <h3><i class="fas fa-exclamation-triangle"></i> Confirm Action</h3>
            <p>Are you sure you want to proceed? This action cannot be undone.</p>
            <div class="modal-actions">
                <button class="btn confirm"><i class="fas fa-check"></i> Yes, Continue</button>
                <button class="btn cancel secondary"><i class="fas fa-times"></i> Cancel</button>
            </div>
        </div>
    </div>
</div>

<script>
// Sidebar toggle functionality
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    
    // Desktop toggle
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        });
    }
    
    // Mobile toggle
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            sidebar.classList.toggle('mobile-open');
        });
    }
    
    // Restore sidebar state
    if (localStorage.getItem('sidebarCollapsed') === 'true') {
        sidebar.classList.add('collapsed');
    }
    
    // Close mobile menu when clicking outside
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768) {
            if (!sidebar.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
                sidebar.classList.remove('mobile-open');
            }
        }
    });
});
</script>
</body>
</html>
