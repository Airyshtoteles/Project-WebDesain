            </div> <!-- End page-content -->
            
            <footer class="mt-5">
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p>2025 &copy; Toko iPhone</p>
                    </div>
                    <div class="float-end">
                        <p>Crafted with <span class="text-danger"><i class="bi bi-heart"></i></span> by <a href="#">Admin</a></p>
                    </div>
                </div>
            </footer>
        </div> <!-- End main -->
    </div> <!-- End app -->

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Dark Mode Toggle Logic
        const toggleDark = document.getElementById('toggle-dark');
        const html = document.documentElement;

        // Check local storage
        if (localStorage.getItem('theme') === 'dark') {
            html.setAttribute('data-bs-theme', 'dark');
            if(toggleDark) toggleDark.checked = true;
        }

        if(toggleDark) {
            toggleDark.addEventListener('change', function() {
                if (this.checked) {
                    html.setAttribute('data-bs-theme', 'dark');
                    localStorage.setItem('theme', 'dark');
                } else {
                    html.setAttribute('data-bs-theme', 'light');
                    localStorage.setItem('theme', 'light');
                }
            });
        }

        // Active Link Handler
        $(document).ready(function() {
            var currentPath = window.location.pathname;
            $('.sidebar-link').each(function() {
                var linkPath = $(this).attr('href');
                if(currentPath.includes(linkPath)) {
                    $(this).addClass('active');
                }
            });

            // Mobile Sidebar Toggle
            $('.burger-btn').click(function(e) {
                e.preventDefault();
                $('#sidebar').toggleClass('active');
            });
        });
    </script>
    
    <!-- Custom Page Scripts -->
    <?php if(isset($extra_js)) echo $extra_js; ?>
</body>
</html>