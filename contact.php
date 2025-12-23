<?php require_once 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>

<style>
/* Styles spécifiques à la page Contact */

/* Bannière */
.contact-banner {
    background: linear-gradient(135deg, var(--primary), #2c5282);
    color: white;
    padding: 100px 0 60px;
    text-align: center;
}

/* Layout de contact */
.contact-layout {
    padding: 80px 0;
}

.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
}

/* Informations de contact */
.contact-info {
    background: var(--light);
    padding: 40px;
    border-radius: var(--radius);
}

.info-item {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 30px;
    padding-bottom: 30px;
    border-bottom: 1px solid #e2e8f0;
}

.info-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.info-icon {
    background: var(--primary);
    color: white;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    flex-shrink: 0;
}

.info-content h3 {
    color: var(--dark);
    margin-bottom: 5px;
    font-size: 1.2rem;
}

.info-content a {
    color: var(--text);
    text-decoration: none;
    transition: var(--transition);
}

.info-content a:hover {
    color: var(--primary);
}

/* Horaires */
.business-hours {
    margin-top: 30px;
    background: white;
    padding: 25px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}

.hours-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #f0f0f0;
}

.hours-item:last-child {
    border-bottom: none;
}

/* Formulaire */
.contact-form-container {
    background: white;
    padding: 40px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}

.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: var(--dark);
}

.form-control {
    width: 100%;
    padding: 14px;
    border: 1px solid #ddd;
    border-radius: var(--radius);
    font-family: 'Inter', sans-serif;
    font-size: 1rem;
    transition: var(--transition);
}

.form-control:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.1);
}

textarea.form-control {
    min-height: 150px;
    resize: vertical;
}

.form-select {
    background: white;
    cursor: pointer;
}

.btn-submit {
    background: var(--secondary);
    color: white;
    border: none;
    padding: 15px 40px;
    border-radius: var(--radius);
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    width: 100%;
}

.btn-submit:hover {
    background: #e67e00;
    transform: translateY(-2px);
}

.btn-submit:disabled {
    background: #ccc;
    cursor: not-allowed;
    transform: none;
}

/* Carte */
.map-container {
    margin-top: 80px;
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
}

.map-placeholder {
    background: var(--light);
    height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text);
}

/* Messages */
.form-message {
    padding: 15px;
    border-radius: var(--radius);
    margin-bottom: 20px;
    display: none;
}

.form-message.success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.form-message.error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* Urgence */
.emergency-contact {
    background: linear-gradient(135deg, #dc3545, #c82333);
    color: white;
    padding: 40px;
    border-radius: var(--radius);
    text-align: center;
    margin-top: 50px;
}

.emergency-contact h3 {
    font-size: 1.5rem;
    margin-bottom: 15px;
}

.emergency-phone {
    font-size: 2rem;
    font-weight: 700;
    margin: 20px 0;
    display: block;
}

/* Responsive */
@media (max-width: 992px) {
    .contact-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .contact-form-container,
    .contact-info {
        padding: 25px;
    }
    
    .info-item {
        flex-direction: column;
        text-align: center;
    }
    
    .info-icon {
        margin: 0 auto;
    }
}
</style>

<!-- Bannière -->
<section class="contact-banner">
    <div class="container">
        <h1>Contactez-Nous</h1>
        <p class="hero-subtitle">Notre équipe d'experts est à votre écoute pour concrétiser votre projet</p>
    </div>
</section>

<!-- Layout de contact -->
<section class="contact-layout">
    <div class="container">
        <div class="contact-grid">
            <!-- Informations -->
            <div class="contact-info">
                <h2 style="margin-bottom: 30px; color: var(--dark);">Nos Coordonnées</h2>
                
                <div class="info-item">
                    <div class="info-icon">📍</div>
                    <div class="info-content">
                        <h3>Adresse</h3>
                        <p><?php echo $company_info['address']; ?></p>
                        <small>Zone Bata Nlongkak, face au marché central</small>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">📞</div>
                    <div class="info-content">
                        <h3>Téléphone</h3>
                        <?php foreach ($company_info['phones'] as $phone): ?>
                        <p>
                            <a href="<?php echo get_phone_url($phone); ?>">
                                <?php echo $phone; ?>
                            </a>
                        </p>
                        <?php endforeach; ?>
                        <?php if ($company_info['emergency']): ?>
                        <small style="color: var(--secondary); font-weight: 600;">Urgences 24h/24</small>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">✉️</div>
                    <div class="info-content">
                        <h3>Email</h3>
                        <p>
                            <a href="<?php echo get_email_url($company_info['email']); ?>">
                                <?php echo $company_info['email']; ?>
                            </a>
                        </p>
                        <small>Réponse garantie sous 24h</small>
                    </div>
                </div>
                
                <!-- Horaires -->
                <div class="business-hours">
                    <h3 style="margin-bottom: 20px; color: var(--dark);">Horaires d'Ouverture</h3>
                    <div class="hours-item">
                        <span>Lundi - Vendredi</span>
                        <span>8h00 - 18h00</span>
                    </div>
                    <div class="hours-item">
                        <span>Samedi</span>
                        <span>9h00 - 13h00</span>
                    </div>
                    <div class="hours-item">
                        <span>Dimanche</span>
                        <span>Urgences uniquement</span>
                    </div>
                </div>
            </div>
            
            <!-- Formulaire -->
            <div class="contact-form-container">
                <h2 style="margin-bottom: 30px; color: var(--dark);">Demandez un Devis</h2>
                <p style="margin-bottom: 30px; color: var(--text);">
                    Remplissez ce formulaire et notre équipe technique vous contactera dans les plus brefs délais.
                </p>
                
                <div id="formMessage" class="form-message"></div>
                
                <form id="contactForm">
                    <div class="form-group">
                        <label for="fullName">Nom Complet *</label>
                        <input type="text" id="fullName" name="fullName" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Adresse Email *</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Téléphone *</label>
                        <input type="tel" id="phone" name="phone" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="serviceType">Type de Service *</label>
                        <select id="serviceType" name="serviceType" class="form-control form-select" required>
                            <option value="">Sélectionnez un service</option>
                            <option value="civil">Génie Civil & BTP</option>
                            <option value="electrique">Génie Électrique</option>
                            <option value="mecanique">Génie Mécanique & HVAC</option>
                            <option value="etudes">Études & Conception</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="projectType">Type de Projet *</label>
                        <select id="projectType" name="projectType" class="form-control form-select" required>
                            <option value="">Sélectionnez un type</option>
                            <option value="residence">Résidentiel</option>
                            <option value="commercial">Commercial</option>
                            <option value="industriel">Industriel</option>
                            <option value="institutionnel">Institutionnel</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="location">Localisation du Projet *</label>
                        <input type="text" id="location" name="location" class="form-control" placeholder="Ville, Quartier" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Description de Votre Projet *</label>
                        <textarea id="message" name="message" class="form-control" placeholder="Décrivez votre projet, vos besoins spécifiques, les délais souhaités et toute autre information utile..." required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="budget">Budget Estimé (optionnel)</label>
                        <select id="budget" name="budget" class="form-control form-select">
                            <option value="">Sélectionnez une tranche</option>
                            <option value="1-5">0 - 500 milles FCFA</option>
                            <option value="1-5">500 - 1 millions FCFA</option>
                            <option value="1-5">1 - 5 millions FCFA</option>
                            <option value="5-20">5 - 20 millions FCFA</option>
                            <option value="20-50">20 - 50 millions FCFA</option>
                            <option value="50+">Plus de 50 millions FCFA</option>
                            <option value="indetermine">À déterminer</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn-submit" id="submitBtn">
                            Envoyer la Demande de Devis
                        </button>
                    </div>
                    
                    <div style="text-align: center; margin-top: 20px;">
                        <small style="color: #718096;">
                            * Champs obligatoires. Vos données sont confidentielles.
                        </small>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Urgences -->
        <div class="emergency-contact">
            <h3>📞 Besoin d'une Intervention Urgente ?</h3>
            <p>Notre équipe d'urgence intervient 24h/24 et 7j/7 pour tous problèmes techniques critiques.</p>
            <a href="<?php echo get_phone_url($company_info['phones'][0]); ?>" class="emergency-phone">
                <?php echo $company_info['phones'][0]; ?>
            </a>
            <p>Appelez-nous immédiatement en cas de panne électrique, fuite d'eau ou problème structurel urgent.</p>
        </div>
        
        <!-- Carte -->
        <div class="map-container">
            <div class="map-placeholder">
                <div style="text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 20px;">🗺️</div>
                    <h3>Localisation de notre siège</h3>
                    <p>Bata Nlongkak, Yaoundé, Cameroun</p>
                    <a href="https://maps.google.com/?q=<?php echo urlencode($company_info['address']); ?>" 
                       target="_blank" 
                       class="btn btn-primary" 
                       style="margin-top: 20px;">
                        Voir sur Google Maps
                    </a>
                </div>
            </div>
            <!-- Alternative: Intégrer une vraie carte Google Maps ici -->
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    const formMessage = document.getElementById('formMessage');
    const submitBtn = document.getElementById('submitBtn');
    
    // Validation du téléphone
    function validatePhone(phone) {
        const phoneRegex = /^[0-9\s\-+]{8,20}$/;
        return phoneRegex.test(phone);
    }
    
    // Gestion de la soumission du formulaire
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validation basique
        const phone = document.getElementById('phone').value;
        const email = document.getElementById('email').value;
        
        if (!validatePhone(phone)) {
            showMessage('Veuillez entrer un numéro de téléphone valide', 'error');
            return;
        }
        
        // Désactiver le bouton pendant l'envoi
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Envoi en cours...';
        
        // Simulation d'envoi (à remplacer par un vrai script PHP)
        setTimeout(() => {
            // Ici, normalement, vous feriez un fetch() vers un script PHP
            // Exemple: fetch('send-email.php', { method: 'POST', body: new FormData(contactForm) })
            
            showMessage('✅ Votre demande a été envoyée avec succès ! Notre équipe vous contactera dans les 24h.', 'success');
            contactForm.reset();
            
            // Réactiver le bouton
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Envoyer la Demande de Devis';
            
            // Scroll vers le message
            formMessage.scrollIntoView({ behavior: 'smooth' });
        }, 1500);
    });
    
    // Afficher les messages
    function showMessage(text, type) {
        formMessage.textContent = text;
        formMessage.className = `form-message ${type}`;
        formMessage.style.display = 'block';
        
        // Cacher le message après 5 secondes
        setTimeout(() => {
            formMessage.style.display = 'none';
        }, 5000);
    }
    
    // Validation en temps réel
    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('blur', function() {
        if (this.value && !validatePhone(this.value)) {
            this.style.borderColor = '#dc3545';
            showMessage('Format de téléphone invalide. Ex: 676 579 349', 'error');
        } else {
            this.style.borderColor = '#ddd';
        }
    });
    
    // Pré-remplir le formulaire depuis l'URL
    const urlParams = new URLSearchParams(window.location.search);
    const serviceParam = urlParams.get('service');
    if (serviceParam) {
        const serviceSelect = document.getElementById('serviceType');
        const option = Array.from(serviceSelect.options).find(opt => opt.value === serviceParam);
        if (option) {
            option.selected = true;
        }
    }
    
    const projetParam = urlParams.get('projet');
    if (projetParam) {
        const messageTextarea = document.getElementById('message');
        messageTextarea.value = `Je suis intéressé par un projet similaire à: ${projetParam}\n\n`;
    }
    
    // Animation des éléments
    const infoItems = document.querySelectorAll('.info-item');
    infoItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateX(-20px)';
        
        setTimeout(() => {
            item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            item.style.opacity = '1';
            item.style.transform = 'translateX(0)';
        }, index * 100);
    });
});
</script>

<?php include 'includes/footer.php'; ?>