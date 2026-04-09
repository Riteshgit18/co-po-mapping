<?php
/**
 * Teacher Footer
 * 
 * Footer file for teacher panel pages.
 */
?>
        </main> <!-- Close teacher-main-content from header -->
        
        <!-- Bootstrap JS Bundle with Popper -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
        <!-- Custom Teacher JS -->
        <script>
            // Toggle sidebar on mobile
            document.getElementById('teacherSidebarToggle').addEventListener('click', function() {
                document.querySelector('.teacher-sidebar').classList.toggle('active');
            });
            
            // Auto-hide alerts after 5 seconds
            document.addEventListener('DOMContentLoaded', function() {
                const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
                alerts.forEach(alert => {
                    setTimeout(() => {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }, 5000);
                });
                
                // Highlight active nav link
                const currentPage = window.location.pathname.split('/').pop();
                document.querySelectorAll('.teacher-sidebar .nav-link').forEach(link => {
                    const linkPage = link.getAttribute('href');
                    if (linkPage === currentPage) {
                        link.classList.add('active');
                    }
                });
            });
            
            // Confirm before deleting
            function confirmDelete(message = 'Are you sure you want to delete this item? This action cannot be undone.') {
                return confirm(message);
            }
            
            // Show loading on form submission
            function showLoading(buttonId) {
                const button = document.getElementById(buttonId);
                if (button) {
                    const originalText = button.innerHTML;
                    button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Processing...';
                    button.disabled = true;
                    return originalText;
                }
                return null;
            }
            
            // Hide loading
            function hideLoading(buttonId, originalText) {
                const button = document.getElementById(buttonId);
                if (button && originalText) {
                    button.innerHTML = originalText;
                    button.disabled = false;
                }
            }
            
            // Function to validate CO form
            function validateCOForm() {
                const coCode = document.getElementById('co_code');
                const coDescription = document.getElementById('co_description');
                
                if (!coCode.value.trim()) {
                    alert('Please enter CO Code (e.g., CO1, CO2)');
                    coCode.focus();
                    return false;
                }
                
                if (!coDescription.value.trim()) {
                    alert('Please enter CO Description');
                    coDescription.focus();
                    return false;
                }
                
                return true;
            }
        </script>
    </body>
</html>