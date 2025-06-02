
        // Toggle Sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const toggleIcon = document.getElementById('toggle-icon');

            sidebar.classList.toggle('collapsed');
            toggleIcon.textContent = sidebar.classList.contains('collapsed') ? '›' : '‹';
        }

        // Show Section
        function showSection(sectionName) {
            // Hide all sections
            const sections = document.querySelectorAll('.content-section');
            sections.forEach(section => {
                section.style.display = 'none';
            });

            // Show selected section
            const targetSection = document.getElementById(sectionName + '-section');
            if (targetSection) {
                targetSection.style.display = 'block';
            }

            // Update active nav link
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.classList.remove('active');
            });
            event.target.closest('.nav-link').classList.add('active');
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Add any initialization code here
            console.log('Admin Dashboard loaded');
        });

        // Sample Blade-like functionality simulation
        function simulateBladeData() {
            // This would be replaced with actual Blade template data
            return {
                user: {
                    name: 'Admin User',
                    role: 'Administrateur',
                    avatar: 'AD'
                },
                stats: {
                    totalUsers: 1247,
                    activeEvents: 89,
                    totalRevenue: 45672,
                    ticketsSold: 3456
                }
            };
        }
    
