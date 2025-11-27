    </main>

    <!-- Footer -->
    <footer class="mt-5">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-book text-primary me-2" style="font-size: 1.5rem;"></i>
                        <h5 class="mb-0 fw-bold"><?php echo APP_NAME; ?></h5>
                    </div>
                    <p class="text-muted mb-3">Your modern digital library management solution. Discover, explore, and manage your digital library with ease.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-decoration-none" title="Facebook">
                            <i class="bi bi-facebook text-primary" style="font-size: 1.25rem;"></i>
                        </a>
                        <a href="#" class="text-decoration-none" title="Twitter">
                            <i class="bi bi-twitter text-primary" style="font-size: 1.25rem;"></i>
                        </a>
                        <a href="#" class="text-decoration-none" title="Instagram">
                            <i class="bi bi-instagram text-primary" style="font-size: 1.25rem;"></i>
                        </a>
                        <a href="#" class="text-decoration-none" title="LinkedIn">
                            <i class="bi bi-linkedin text-primary" style="font-size: 1.25rem;"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>" class="text-decoration-none text-muted">
                                <i class="bi bi-house me-1"></i> Home
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>catalog.php" class="text-decoration-none text-muted">
                                <i class="bi bi-book-half me-1"></i> Browse Books
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>about.php" class="text-decoration-none text-muted">
                                <i class="bi bi-info-circle me-1"></i> About
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>contact.php" class="text-decoration-none text-muted">
                                <i class="bi bi-envelope me-1"></i> Contact
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold mb-3">Account</h6>
                    <ul class="list-unstyled">
                        <?php if (isLoggedIn()): ?>
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>user/profile.php" class="text-decoration-none text-muted">
                                <i class="bi bi-person me-1"></i> My Profile
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>user/reservations.php" class="text-decoration-none text-muted">
                                <i class="bi bi-bookmark me-1"></i> My Reservations
                            </a>
                        </li>
                        <?php if (isAdmin()): ?>
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="text-decoration-none text-muted">
                                <i class="bi bi-gear me-1"></i> Admin Panel
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>logout.php" class="text-decoration-none text-muted">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </a>
                        </li>
                        <?php else: ?>
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>login.php" class="text-decoration-none text-muted">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>register.php" class="text-decoration-none text-muted">
                                <i class="bi bi-person-plus me-1"></i> Register
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold mb-3">Support</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>help.php" class="text-decoration-none text-muted">
                                <i class="bi bi-question-circle me-1"></i> Help Center
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>faq.php" class="text-decoration-none text-muted">
                                <i class="bi bi-chat-dots me-1"></i> FAQ
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>privacy.php" class="text-decoration-none text-muted">
                                <i class="bi bi-shield-check me-1"></i> Privacy Policy
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo BASE_URL; ?>terms.php" class="text-decoration-none text-muted">
                                <i class="bi bi-file-text me-1"></i> Terms of Service
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-shield-check text-success me-2"></i>
                        <small class="text-muted">Secure & Reliable Library Management System</small>
                    </div>
                </div>
                <div class="col-md-6 text-md-end">
                    <small class="text-muted">Version <?php echo APP_VERSION; ?></small>
                </div>
            </div>
            
            <hr class="my-3">
            
            <!-- Copyright Section -->
            <div class="text-center my-2">
                <div>
                    <span>© 2025 . </span>
                    <span class="text-muted">Developed by </span>
                    <a href="https://rivertheme.com" class="fw-semibold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

