</main>
            
            <!-- Footer halaman admin -->
            <footer class="bg-white p-4 border-t ml-64">
                <div class="container mx-auto text-center text-gray-500 text-sm">
                    <p>&copy; <?php echo date('Y'); ?>  AC. All rights reserved.</p>
                </div>
            </footer>
        </div>
    </div>
</body>

<!-- Script interaktif untuk dropdown dan menu mobile -->
<script>
    // Toggle dropdown user saat diklik
    const userMenuButton = document.getElementById('user-menu');
    const userDropdown = document.getElementById('user-dropdown');
    
    userMenuButton.addEventListener('click', function() {
        const isExpanded = this.getAttribute('aria-expanded') === 'true';
        this.setAttribute('aria-expanded', !isExpanded);
        userDropdown.classList.toggle('hidden');
    });

    // Tutup dropdown jika klik di luar elemen
    document.addEventListener('click', function(event) {
        if (!userMenuButton.contains(event.target) && !userDropdown.contains(event.target)) {
            userMenuButton.setAttribute('aria-expanded', 'false');
            userDropdown.classList.add('hidden');
        }
    });

    // Toggle menu navigasi mobile
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    
    mobileMenuButton.addEventListener('click', function() {
        const isExpanded = this.getAttribute('aria-expanded') === 'true';
        this.setAttribute('aria-expanded', !isExpanded);
        mobileMenu.classList.toggle('hidden');
    });
</script>

</html>
