<?php
if (!defined('IN_TRACONE_SITE')) {
    exit('Accès direct interdit');
}
?>
    </main>
    
    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <!-- Colonne 1: Présentation -->
                <div class="footer-col">
                    <div class="footer-logo">
                        <img src="images/logo.png" alt="TRACONE SARL" width="160">
                    </div>
                    <p class="footer-description">
                        Votre partenaire de confiance pour des solutions d'ingénierie innovantes 
                        et durables au Cameroun. Excellence, sécurité et satisfaction garanties.
                    </p>
                    <div class="social-links">
                        <a href="<?php echo $social_links['facebook']; ?>" target="_blank" aria-label="Facebook" class="social-icon">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        
                        <a href="<?php echo $social_links['linkedin']; ?>" target="_blank" aria-label="LinkedIn" class="social-icon">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                        
                        <a href="<?php echo $social_links['whatsapp']; ?>" target="_blank" aria-label="WhatsApp" class="social-icon">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.5 3.5A12.1 12.1 0 0 0 12 0C5.4 0 0 5.4 0 12c0 2.1.6 4.1 1.6 5.8L0 24l6.3-1.6c1.7 1 3.7 1.6 5.7 1.6 6.6 0 12-5.4 12-12 0-3.2-1.3-6.2-3.5-8.5zM12 21.8c-1.9 0-3.8-.5-5.4-1.5l-.4-.2-3.8 1 1-3.7-.2-.4A9.8 9.8 0 0 1 2.2 12c0-5.4 4.4-9.8 9.8-9.8 2.6 0 5.1 1 6.9 2.9 1.9 1.9 2.9 4.4 2.9 6.9 0 5.4-4.4 9.8-9.8 9.8zm5.4-7.4c-.3-.1-1.8-.9-2.1-1-.3-.1-.5-.1-.7.1-.2.3-.9 1-1.1 1.2-.2.2-.4.3-.7.1-.6-.3-1.1-.5-1.9-1.4-.7-.6-1.2-1.4-1.3-1.6-.1-.2 0-.4.1-.5.1-.1.2-.2.3-.3.1-.1.2-.2.3-.2.1-.1.2-.2.3-.2.1-.1.1-.3 0-.4-.1-.1-.5-1.2-.7-1.7-.2-.4-.4-.4-.5-.4h-.5c-.2 0-.5.2-.6.3-.6.6-1 1.3-1 2.1 0 .8.3 1.6.9 2.2.6.7 2.7 2.6 6.5 3.6.9.2 1.6.3 2.2.3.9 0 1.7-.2 2.4-.5.7-.3 1.2-.8 1.6-1.4.4-.6.7-1.3.8-2 .1-.7 0-1.3-.2-1.9-.2-.6-.6-1-1-1.3-.4-.3-.9-.5-1.4-.6z"/>
                            </svg>
                        </a>
                        
                        <a href="<?php echo $social_links['instagram']; ?>" target="_blank" aria-label="Instagram" class="social-icon">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                    </div>
                </div>
                
                <!-- Colonne 2: Liens rapides -->
                <div class="footer-col">
                    <h3>Liens Rapides</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="services.php">Nos Services</a></li>
                        <li><a href="realisations.php">Nos Réalisations</a></li>
                        <li><a href="about.php">À Propos</a></li>
                        <li><a href="contact.php">Contact & Devis</a></li>
                    </ul>
                </div>
                
                <!-- Colonne 3: Services -->
                <div class="footer-col">
                    <h3>Nos Services</h3>
                    <ul class="footer-links">
                        <li><a href="services.php#civil">Génie Civil & BTP</a></li>
                        <li><a href="services.php#electrique">Génie Électrique</a></li>
                        <li><a href="services.php#mecanique">Génie Mécanique & HVAC</a></li>
                        <li><a href="services.php#etudes">Études & Conception</a></li>
                        <li><a href="services.php">Tous les services →</a></li>
                    </ul>
                </div>
                
                <!-- Colonne 4: Contact -->
                <div class="footer-col">
                    <h3>Contactez-nous</h3>
                    <address class="footer-contact">
                        <div class="contact-item">
                            <strong>📍 Adresse:</strong>
                            <p><?php echo $company_info['address']; ?></p>
                        </div>
                        
                        <div class="contact-item">
                            <strong>📞 Téléphone:</strong>
                            <p>
                                <?php foreach ($company_info['phones'] as $phone): ?>
                                <a href="<?php echo get_phone_url($phone); ?>"><?php echo $phone; ?></a><br>
                                <?php endforeach; ?>
                            </p>
                        </div>
                        
                        <div class="contact-item">
                            <strong>✉️ Email:</strong>
                            <p>
                                <a href="<?php echo get_email_url($company_info['email']); ?>">
                                    <?php echo $company_info['email']; ?>
                                </a>
                            </p>
                        </div>
                        
                        <div class="contact-item">
                            <strong>🕐 Horaires:</strong>
                            <p><?php echo $company_info['work_hours']; ?></p>
                            <?php if ($company_info['emergency']): ?>
                            <small style="color: var(--secondary);">🚨 Urgences techniques 7j/7</small>
                            <?php endif; ?>
                        </div>
                    </address>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="footer-bottom">
                <div class="copyright">
                    © <?php echo CURRENT_YEAR; ?> <strong><?php echo SITE_NAME; ?></strong>. Tous droits réservés.
                </div>
                <div class="footer-actions">
                    <a href="#top" class="back-to-top">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 12a.5.5 0 0 0 .5-.5V5.707l2.146 2.147a.5.5 0 0 0 .708-.708l-3-3a.5.5 0 0 0-.708 0l-3 3a.5.5 0 1 0 .708.708L7.5 5.707V11.5a.5.5 0 0 0 .5.5z"/>
                        </svg>
                        Retour en haut
                    </a>
                </div>
                <div class="legal-links">
                    <a href="mentions-legales.php">Mentions légales</a> | 
                    <a href="confidentialite.php">Politique de confidentialité</a>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- CSS du Footer -->
    <style>
    /* ===== FOOTER STYLES ===== */
    .main-footer {
        background: linear-gradient(135deg, var(--darker), var(--dark));
        color: white;
        padding: 70px 0 25px;
        position: relative;
        overflow: hidden;
    }
    
    .main-footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
    }
    
    .footer-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 40px;
        margin-bottom: 50px;
    }
    
    .footer-col h3 {
        color: var(--secondary);
        margin-bottom: 25px;
        font-size: 1.2rem;
        font-weight: 700;
        position: relative;
        padding-bottom: 12px;
    }
    
    .footer-col h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 2px;
        background: var(--accent);
    }
    
    .footer-logo img {
        margin-bottom: 20px;
        filter: brightness(0) invert(1);
    }
    
    .footer-description {
        margin: 15px 0 25px;
        opacity: 0.85;
        font-size: 0.95rem;
        line-height: 1.6;
    }
    
    .social-links {
        display: flex;
        gap: 12px;
        margin-top: 25px;
    }
    
    .social-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-decoration: none;
        transition: var(--transition);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .social-icon:hover {
        background: var(--secondary);
        transform: translateY(-3px) rotate(5deg);
        box-shadow: 0 5px 15px rgba(255, 140, 0, 0.3);
    }
    
    .footer-links {
        list-style: none;
    }
    
    .footer-links li {
        margin-bottom: 14px;
    }
    
    .footer-links a,
    .footer-links li {
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        transition: var(--transition);
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .footer-links a::before {
        content: '→';
        opacity: 0;
        transform: translateX(-5px);
        transition: var(--transition);
        color: var(--accent);
    }
    
    .footer-links a:hover {
        color: var(--secondary);
        padding-left: 5px;
    }
    
    .footer-links a:hover::before {
        opacity: 1;
        transform: translateX(0);
    }
    
    .contact-item {
        margin-bottom: 22px;
        position: relative;
        padding-left: 25px;
    }
    
    .contact-item strong {
        color: var(--accent);
        display: block;
        margin-bottom: 6px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .contact-item p {
        color: rgba(255, 255, 255, 0.85);
        font-size: 0.95rem;
        line-height: 1.5;
    }
    
    .contact-item a {
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        transition: var(--transition);
    }
    
    .contact-item a:hover {
        color: var(--secondary);
    }
    
    /* Footer Bottom */
    .footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .copyright {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
    }
    
    .footer-actions {
        display: flex;
        gap: 20px;
        align-items: center;
    }
    
    .back-to-top {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        text-decoration: none;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .back-to-top:hover {
        background: var(--secondary);
        transform: translateY(-2px);
    }
    
    .legal-links a {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        font-size: 0.85rem;
        transition: var(--transition);
    }
    
    .legal-links a:hover {
        color: var(--secondary);
    }
    
    /* ===== RESPONSIVE FOOTER ===== */
    @media (max-width: 1024px) {
        .footer-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 40px 30px;
        }
    }
    
    @media (max-width: 768px) {
        .main-footer {
            padding: 50px 0 20px;
        }
        
        .footer-grid {
            grid-template-columns: 1fr;
            gap: 35px;
            margin-bottom: 40px;
        }
        
        .footer-col h3 {
            font-size: 1.1rem;
            margin-bottom: 20px;
        }
        
        .footer-bottom {
            flex-direction: column;
            text-align: center;
            gap: 15px;
            padding-top: 20px;
        }
        
        .footer-actions {
            order: -1;
            margin-bottom: 10px;
        }
        
        .legal-links {
            order: 2;
        }
        
        .copyright {
            order: 3;
            width: 100%;
        }
    }
    
    @media (max-width: 480px) {
        .main-footer {
            padding: 40px 0 20px;
        }
        
        .footer-col {
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .footer-col:last-child {
            border-bottom: none;
        }
        
        .social-links {
            justify-content: center;
        }
        
        .contact-item {
            padding-left: 0;
        }
        
        .contact-item::before {
            display: none;
        }
    }
    </style>
    
    <!-- JavaScript commun -->
    <script>
    // Fonction pour le menu mobile
    function toggleMobileMenu() {
        const nav = document.getElementById('mainNav');
        const toggleBtn = document.querySelector('.menu-toggle');
        const body = document.body;
        
        nav.classList.toggle('active');
        toggleBtn.classList.toggle('active');
        body.classList.toggle('menu-open');
    }
    
    // Fermer le menu en cliquant à l'extérieur
    document.addEventListener('click', function(event) {
        const nav = document.getElementById('mainNav');
        const toggleBtn = document.querySelector('.menu-toggle');
        
        if (nav.classList.contains('active') && 
            !nav.contains(event.target) && 
            !toggleBtn.contains(event.target)) {
            nav.classList.remove('active');
            toggleBtn.classList.remove('active');
            document.body.classList.remove('menu-open');
        }
    });
    
    // Gestion du header au scroll
    window.addEventListener('scroll', function() {
        const header = document.querySelector('.main-header');
        const scrollPosition = window.scrollY;
        
        if (scrollPosition > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
    
    // Lien retour en haut
    document.addEventListener('DOMContentLoaded', function() {
        const backToTopBtn = document.querySelector('.back-to-top');
        
        if (backToTopBtn) {
            backToTopBtn.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
            
            // Afficher/cacher le bouton
            window.addEventListener('scroll', function() {
                if (window.scrollY > 300) {
                    backToTopBtn.style.opacity = '1';
                    backToTopBtn.style.visibility = 'visible';
                } else {
                    backToTopBtn.style.opacity = '0';
                    backToTopBtn.style.visibility = 'hidden';
                }
            });
        }
        
        // Initialiser l'état du bouton
        const backToTop = document.querySelector('.back-to-top');
        if (backToTop) {
            backToTop.style.opacity = '0';
            backToTop.style.visibility = 'hidden';
            backToTop.style.transition = 'opacity 0.3s ease, visibility 0.3s ease';
        }
        
        // Gestion des liens actifs
        const currentPage = '<?php echo basename($_SERVER["PHP_SELF"]); ?>';
        const navLinks = document.querySelectorAll('.main-nav a');
        
        navLinks.forEach(link => {
            const linkHref = link.getAttribute('href');
            if (linkHref === currentPage) {
                link.classList.add('active');
            }
        });
    });
    
    // Gérer le clic sur les liens du footer
    document.querySelectorAll('.footer-links a').forEach(link => {
        link.addEventListener('click', function(e) {
            if (this.getAttribute('href').startsWith('#')) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                    
                    // Fermer le menu mobile si ouvert
                    if (window.innerWidth <= 768) {
                        const nav = document.getElementById('mainNav');
                        const toggleBtn = document.querySelector('.menu-toggle');
                        if (nav.classList.contains('active')) {
                            nav.classList.remove('active');
                            toggleBtn.classList.remove('active');
                            document.body.classList.remove('menu-open');
                        }
                    }
                }
            }
        });
    });
    </script>
</body>
</html>