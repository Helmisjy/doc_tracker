// Sidebar Toggle
        function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
        document.body.classList.toggle('overflow-hidden');
        }

        // Search Modal
        function openSearchModal() {
            document.getElementById('search-modal').classList.remove('hidden');
            document.getElementById('search-modal').classList.add('flex');
            document.getElementById('search-input').focus();
        }
        function closeSearchModal() {
            document.getElementById('search-modal').classList.add('hidden');
            document.getElementById('search-modal').classList.remove('flex');
        }

        // Page Not Found Modal
        function closePageNotFoundModal() {
            document.getElementById('page-not-found-modal').classList.add('hidden');
        }

        // Tab Switching Logic
        function switchTab(tabId) {
        // Update buttons
        const buttons = document.querySelectorAll('[id^="tab-"]');
        buttons.forEach(btn => {
            if (btn.id === `tab-${tabId}`) {
            btn.className = "px-6 py-2.5 rounded-xl bg-white text-foreground font-semibold shadow-sm transition-all duration-300 cursor-pointer whitespace-nowrap";
            } else {
            btn.className = "px-6 py-2.5 rounded-xl text-secondary font-medium hover:bg-white/50 transition-all duration-300 cursor-pointer whitespace-nowrap";
            }
        });

        // For demo purposes, we only have content for 'overview'. 
        // In a real app, you would toggle hidden classes on content divs.
        if (tabId !== 'overview') {
            // Show toast or message for demo
            alert("This tab content would be loaded here. For this demo, only the Overview tab is fully populated.");
            // Switch back visual state for better UX in demo
            setTimeout(() => switchTab('overview'), 500);
        }
        }

        // Initialize Charts
        document.addEventListener('DOMContentLoaded', function() {
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Revenue',
                data: [45000, 52000, 49000, 62000, 58000, 75000, 82000, 78000, 95000, 105000, 115000, 128000],
                borderColor: '#165DFF',
                backgroundColor: 'rgba(22, 93, 255, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointRadius: 0,
                pointHoverRadius: 6
            }]
            },
            options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                backgroundColor: '#080C1A',
                padding: 12,
                cornerRadius: 8,
                displayColors: false
                }
            },
            scales: {
                y: {
                beginAtZero: true,
                grid: { color: '#F3F4F3', borderDash: [5, 5] },
                ticks: { callback: function(value) { return '$' + value / 1000 + 'k'; }, font: { family: "'Lexend Deca', sans-serif", size: 11 }, color: '#6A7686' },
                border: { display: false }
                },
                x: {
                grid: { display: false },
                ticks: { font: { family: "'Lexend Deca', sans-serif", size: 11 }, color: '#6A7686' },
                border: { display: false }
                }
            }
            }
        });

        // Age Distribution Chart */
        const ageCtx = document.getElementById('ageChart').getContext('2d');
        new Chart(ageCtx, {
            type: 'doughnut',
            data: {
            labels: ['18-24', '25-34', '35+'],
            datasets: [{
                data: [30, 55, 15],
                backgroundColor: ['#82D9D7', '#165DFF', '#C9E6FC'],
                borderWidth: 0,
                hoverOffset: 4
            }]
            },
            options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: { display: false },
                tooltip: {
                enabled: false // Custom legend used instead
                }
            }
            }
        });


        // Chart Employee Department
        let employeeChart;

        function renderChart() {
            const ctx = document.getElementById('employeeChart').getContext('2d');

            // 🔥 destroy jika sudah ada
            if (employeeChart) {
                employeeChart.destroy();
            }

            employeeChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['HR', 'IT', 'Accounting', 'Marketing', 'Operations', 'Mechanic', 'Procurement', 'GA', 'HSE'],
                    datasets: [{
                        label: 'Total Employee',
                        data: [12, 25, 8, 15, 20, 50, 45, 30, 25],
                        backgroundColor: [
                            '#77abff',
                            '#53ecb9',
                            '#f5c36c',
                            '#ff7b7b',
                            '#b493ff'
                        ]
                    }]
                }
            });
        }

        renderChart();

    

        /* // Handle links */
        document.querySelectorAll('a[href="#"]').forEach(link => {
                link.addEventListener('click', function(e) {
                e.preventDefault();
                // Only show modal if it's not a tab or specific action
                if (!this.closest('.tab-btn')) {
                    document.getElementById('page-not-found-modal').classList.remove('hidden');
                }
                });
            });
        });

        // Accordion toggle (Sidebar)
        document.querySelectorAll('[data-accordion]').forEach(button => {
            button.addEventListener('click', function() {
            const targetId = this.dataset.accordion;
            const target = document.getElementById(targetId);
            const chevron = this.querySelector('[data-lucide="chevron-down"]');
            
            if (target.classList.contains('hidden')) {
                target.classList.remove('hidden');
                chevron.style.transform = 'rotate(180deg)';
                this.classList.add('bg-muted');
            } else {
                target.classList.add('hidden');
                chevron.style.transform = 'rotate(0deg)';
                this.classList.remove('bg-muted');
            }
            });
        });

        // upload file name display
        document.getElementById('invoiceAttachment')
        .addEventListener('change', function() {

            const fileName =
                this.files.length
                    ? this.files[0].name
                    : 'No file selected';

            document.getElementById(
                'selectedFileName'
            ).textContent = fileName;
        });
        

        

    