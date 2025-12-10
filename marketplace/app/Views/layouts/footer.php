    </div> <!-- Close container -->
    
    <script>
        // Mobile menu toggle
        const mobileToggle = document.getElementById('mobileToggle');
        const navMenu = document.getElementById('navMenu');
        const overlay = document.getElementById('overlay');
        
        // Toggle mobile menu
        mobileToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            overlay.classList.toggle('active');
        });
        
        // Close menu when clicking overlay
        overlay.addEventListener('click', () => {
            navMenu.classList.remove('active');
            overlay.classList.remove('active');
        });
        
        // Close menu when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 768) {
                if (!navMenu.contains(e.target) && !mobileToggle.contains(e.target)) {
                    navMenu.classList.remove('active');
                    overlay.classList.remove('active');
                }
            }
        });
        
        // Close menu when clicking a link on mobile
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    navMenu.classList.remove('active');
                    overlay.classList.remove('active');
                }
            });
        });
        
        // Close menu on window resize (if resized to desktop)
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                navMenu.classList.remove('active');
                overlay.classList.remove('active');
            }
        });
        
        // Add keyboard support (Escape to close)
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                navMenu.classList.remove('active');
                overlay.classList.remove('active');
            }
        });
        
        // Update notification badges (example - you can make this dynamic)
        function updateNotificationBadges() {
            // This is where you would fetch real notification counts
            // For now, using static examples
            const badges = {
                'purchases': 0,
                'sales': 0,
                'disputes': 0,
                'admin': 3
            };
            
            // Update each badge
            document.querySelectorAll('.nav-link').forEach(link => {
                const text = link.querySelector('span')?.textContent.toLowerCase();
                if (text && badges[text]) {
                    let badge = link.querySelector('.notification-badge');
                    if (!badge && badges[text] > 0) {
                        badge = document.createElement('span');
                        badge.className = 'notification-badge';
                        link.appendChild(badge);
                    }
                    if (badge) {
                        badge.textContent = badges[text];
                        badge.style.display = badges[text] > 0 ? 'flex' : 'none';
                    }
                }
            });
        }
        
        // Initialize notification badges
        document.addEventListener('DOMContentLoaded', updateNotificationBadges);
    </script>
</body>
</html>