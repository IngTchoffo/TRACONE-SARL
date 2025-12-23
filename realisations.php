<?php require_once 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>

<style>
/* Styles spécifiques à la page Réalisations */

/* Bannière */
.portfolio-banner {
    background: linear-gradient(135deg, var(--dark), #2c5282);
    color: white;
    padding: 100px 0 60px;
    text-align: center;
}

/* Filtres */
.portfolio-filters {
    background: white;
    padding: 20px 0;
    position: sticky;
    top: 80px;
    z-index: 99;
    box-shadow: 0 2px 15px rgba(0,0,0,0.08);
}

.filter-buttons {
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 10px 25px;
    background: var(--light);
    border: none;
    border-radius: 30px;
    font-family: 'Inter', sans-serif;
    font-weight: 500;
    color: var(--text);
    cursor: pointer;
    transition: var(--transition);
}

.filter-btn:hover,
.filter-btn.active {
    background: var(--primary);
    color: white;
}

/* Grille de projets */
.projects-container {
    padding: 80px 0;
}

.projects-masonry {
    columns: 3;
    column-gap: 30px;
    margin-top: 50px;
}

.project-item {
    break-inside: avoid;
    margin-bottom: 30px;
    background: white;
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: var(--transition);
    position: relative;
}

.project-item:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.project-image {
    position: relative;
    overflow: hidden;
    aspect-ratio: 4/3;
}

.project-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.project-item:hover .project-image img {
    transform: scale(1.05);
}

.project-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 86, 179, 0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.project-item:hover .project-overlay {
    opacity: 1;
}

.overlay-content {
    text-align: center;
    color: white;
    padding: 20px;
}

.view-project {
    background: var(--secondary);
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 30px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
}

.view-project:hover {
    background: #ff9e00;
    transform: scale(1.05);
}

.project-info {
    padding: 25px;
}

.project-category {
    display: inline-block;
    background: var(--light);
    color: var(--primary);
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 15px;
}

.project-info h3 {
    font-size: 1.4rem;
    margin-bottom: 10px;
    color: var(--dark);
}

.project-date {
    color: #718096;
    font-size: 0.9rem;
    margin-bottom: 15px;
}

.project-description {
    color: var(--text);
    font-size: 0.95rem;
    line-height: 1.6;
}

/* Modal Lightbox */
.project-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.9);
    z-index: 1000;
    overflow-y: auto;
}

.modal-content {
    max-width: 1000px;
    margin: 50px auto;
    background: white;
    border-radius: var(--radius);
    overflow: hidden;
    position: relative;
}

.modal-close {
    position: absolute;
    top: 20px;
    right: 20px;
    background: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    font-size: 1.5rem;
    cursor: pointer;
    z-index: 1001;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-images {
    position: relative;
}

.modal-main-image {
    width: 100%;
    height: 500px;
    object-fit: cover;
}

.image-thumbnails {
    display: flex;
    gap: 10px;
    padding: 20px;
    overflow-x: auto;
}

.thumbnail {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 5px;
    cursor: pointer;
    opacity: 0.6;
    transition: var(--transition);
}

.thumbnail.active,
.thumbnail:hover {
    opacity: 1;
    border: 2px solid var(--primary);
}

.modal-details {
    padding: 30px;
}

.modal-details h2 {
    font-size: 2rem;
    margin-bottom: 15px;
    color: var(--dark);
}

.project-meta {
    display: flex;
    gap: 30px;
    margin: 20px 0;
    padding: 20px 0;
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 10px;
}

.meta-icon {
    background: var(--light);
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary);
}

/* Responsive */
@media (max-width: 1024px) {
    .projects-masonry {
        columns: 2;
    }
}

@media (max-width: 768px) {
    .projects-masonry {
        columns: 1;
    }
    
    .filter-buttons {
        gap: 5px;
    }
    
    .filter-btn {
        padding: 8px 15px;
        font-size: 0.9rem;
    }
}
</style>

<!-- Bannière -->
<section class="portfolio-banner">
    <div class="container">
        <h1>Nos Réalisations</h1>
        <p class="hero-subtitle">Découvrez la diversité de nos interventions et la qualité de notre savoir-faire</p>
    </div>
</section>

<!-- Filtres -->
<section class="portfolio-filters">
    <div class="container">
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">Tous les projets</button>
            <button class="filter-btn" data-filter="civil">Génie Civil</button>
            <button class="filter-btn" data-filter="electrique">Génie Électrique</button>
            <button class="filter-btn" data-filter="mecanique">Génie Mécanique</button>
            <button class="filter-btn" data-filter="etudes">Études & Conception</button>
        </div>
    </div>
</section>

<!-- Grille de projets -->
<section class="projects-container">
    <div class="container">
        <div class="projects-masonry" id="projectsGrid">
            
            <!-- Projet 1 -->
            <div class="project-item" data-category="civil">
                <div class="project-image">
                    <img src="images/photos/chantier-1.jpg" alt="Construction Bâtiment">
                    <div class="project-overlay">
                        <div class="overlay-content">
                            <button class="view-project" onclick="openModal('project1')">
                                Voir le projet
                            </button>
                        </div>
                    </div>
                </div>
                <div class="project-info">
                    <span class="project-category">Génie Civil</span>
                    <h3>Construction Bâtiment Industriel</h3>
                    <div class="project-date">Yaoundé, Mars 2024</div>
                    <p class="project-description">
                        Réalisation complète d'un bâtiment industriel de 2000m² avec bureaux intégrés.
                    </p>
                </div>
            </div>
            
            <!-- Projet 2 -->
            <div class="project-item" data-category="electrique">
                <div class="project-image">
                    <img src="images/photos/installation-electrique.jpg" alt="Installation Électrique">
                    <div class="project-overlay">
                        <div class="overlay-content">
                            <button class="view-project" onclick="openModal('project2')">
                                Voir le projet
                            </button>
                        </div>
                    </div>
                </div>
                <div class="project-info">
                    <span class="project-category">Génie Électrique</span>
                    <h3>Électricité CFA Complexe</h3>
                    <div class="project-date">Douala, Février 2024</div>
                    <p class="project-description">
                        Installation électrique complète pour centre commercial avec système de sécurité intégré.
                    </p>
                </div>
            </div>
            
            <!-- Projet 3 -->
            <div class="project-item" data-category="mecanique">
                <div class="project-image">
                    <img src="images/photos/hvac-installation.jpg" alt="Installation HVAC">
                    <div class="project-overlay">
                        <div class="overlay-content">
                            <button class="view-project" onclick="openModal('project3')">
                                Voir le projet
                            </button>
                        </div>
                    </div>
                </div>
                <div class="project-info">
                    <span class="project-category">Génie Mécanique</span>
                    <h3>Système HVAC Commercial</h3>
                    <div class="project-date">Yaoundé, Décembre 2023</div>
                    <p class="project-description">
                        Installation d'un système de climatisation centralisé pour complexe bureautique.
                    </p>
                </div>
            </div>
            
            <!-- Projet 4 -->
            <div class="project-item" data-category="civil">
                <div class="project-image">
                    <img src="images/photos/fondation.jpg" alt="Travaux de Fondation">
                    <div class="project-overlay">
                        <div class="overlay-content">
                            <button class="view-project" onclick="openModal('project4')">
                                Voir le projet
                            </button>
                        </div>
                    </div>
                </div>
                <div class="project-info">
                    <span class="project-category">Génie Civil</span>
                    <h3>Travaux de Fondation</h3>
                    <div class="project-date">Bafoussam, Novembre 2023</div>
                    <p class="project-description">
                        Réalisation de fondations profondes pour immeuble résidentiel de 5 étages.
                    </p>
                </div>
            </div>
            
            <!-- Projet 5 -->
            <div class="project-item" data-category="etudes">
                <div class="project-image">
                    <img src="images/photos/etude-plan.jpg" alt="Étude de Plan">
                    <div class="project-overlay">
                        <div class="overlay-content">
                            <button class="view-project" onclick="openModal('project5')">
                                Voir le projet
                            </button>
                        </div>
                    </div>
                </div>
                <div class="project-info">
                    <span class="project-category">Études & Conception</span>
                    <h3>Étude de Faisabilité</h3>
                    <div class="project-date">Garoua, Octobre 2023</div>
                    <p class="project-description">
                        Étude technique complète pour projet industriel de 5 hectares.
                    </p>
                </div>
            </div>
            
            <!-- Projet 6 -->
            <div class="project-item" data-category="electrique">
                <div class="project-image">
                    <img src="images/photos/solaire.jpg" alt="Installation Solaire">
                    <div class="project-overlay">
                        <div class="overlay-content">
                            <button class="view-project" onclick="openModal('project6')">
                                Voir le projet
                            </button>
                        </div>
                    </div>
                </div>
                <div class="project-info">
                    <span class="project-category">Génie Électrique</span>
                    <h3>Installation Solaire</h3>
                    <div class="project-date">Bertoua, Septembre 2023</div>
                    <p class="project-description">
                        Système photovoltaïque autonome pour site industriel isolé.
                    </p>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- Modals pour chaque projet -->

<!-- Modal Projet 1 -->
<div id="modal-project1" class="project-modal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeModal()">×</button>
        
        <div class="modal-images">
            <img src="images/photos/chantier-1.jpg" alt="Projet 1" class="modal-main-image" id="main-img-1">
            
            <div class="image-thumbnails">
                <img src="images/photos/chantier-1.jpg" class="thumbnail active" onclick="changeImage(this, 'main-img-1')">
                <img src="images/photos/chantier-2.jpg" class="thumbnail" onclick="changeImage(this, 'main-img-1')">
                <img src="images/photos/chantier-3.jpg" class="thumbnail" onclick="changeImage(this, 'main-img-1')">
            </div>
        </div>
        
        <div class="modal-details">
            <h2>Construction Bâtiment Industriel</h2>
            <span class="project-category">Génie Civil</span>
            
            <div class="project-meta">
                <div class="meta-item">
                    <div class="meta-icon">📍</div>
                    <div>
                        <strong>Localisation</strong><br>
                        Yaoundé, Cameroun
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-icon">📅</div>
                    <div>
                        <strong>Date</strong><br>
                        Mars 2024
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-icon">⏱️</div>
                    <div>
                        <strong>Durée</strong><br>
                        4 mois
                    </div>
                </div>
            </div>
            
            <h3>Description du projet</h3>
            <p>Construction complète d'un bâtiment industriel de 2000m² avec bureaux intégrés. Le projet incluait les travaux de fondation, la structure métallique, la toiture et les finitions intérieures.</p>
            
            <h3>Technologies utilisées</h3>
            <ul>
                <li>Structure métallique certifiée</li>
                <li>Béton armé haute résistance</li>
                <li>Toiture industrielle isolée</li>
                <li>Système de sécurité intégré</li>
            </ul>
            
            <div style="margin-top: 30px;">
                <a href="contact.php?projet=construction-industrielle" class="btn btn-primary">
                    Demander un projet similaire
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Projet 2 (structure similaire) -->
<div id="modal-project2" class="project-modal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeModal()">×</button>
        <div class="modal-images">
            <img src="images/photos/installation-electrique.jpg" alt="Projet 2" class="modal-main-image" id="main-img-2">
        </div>
        <div class="modal-details">
            <h2>Électricité CFA Complexe</h2>
            <span class="project-category">Génie Électrique</span>
            <p>Installation électrique complète pour un centre commercial de 5000m².</p>
            <!-- Détails similaires... -->
        </div>
    </div>
</div>

<script>
// Filtrage des projets
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const projectItems = document.querySelectorAll('.project-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Mettre à jour les boutons actifs
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            const filterValue = this.getAttribute('data-filter');
            
            // Filtrer les projets
            projectItems.forEach(item => {
                if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Réorganiser la grille Masonry
            setTimeout(() => {
                rearrangeMasonry();
            }, 300);
        });
    });
    
    // Animation des projets
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, {
        threshold: 0.1
    });
    
    projectItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(30px)';
        item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        
        setTimeout(() => {
            observer.observe(item);
        }, index * 100);
    });
});

// Fonctions pour la lightbox
function openModal(projectId) {
    const modal = document.getElementById(`modal-${projectId}`);
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    const modals = document.querySelectorAll('.project-modal');
    modals.forEach(modal => {
        modal.style.display = 'none';
    });
    document.body.style.overflow = 'auto';
}

function changeImage(thumbnail, mainImageId) {
    // Mettre à jour les thumbnails actifs
    const thumbnails = thumbnail.parentElement.querySelectorAll('.thumbnail');
    thumbnails.forEach(thumb => thumb.classList.remove('active'));
    thumbnail.classList.add('active');
    
    // Changer l'image principale
    const mainImage = document.getElementById(mainImageId);
    mainImage.src = thumbnail.src;
}

// Gérer la fermeture avec la touche Échap
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
});

// Gérer le clic en dehors du modal
document.addEventListener('click', function(e) {
    const modals = document.querySelectorAll('.project-modal');
    modals.forEach(modal => {
        if (e.target === modal) {
            closeModal();
        }
    });
});

// Réorganiser la grille Masonry
function rearrangeMasonry() {
    const masonry = document.querySelector('.projects-masonry');
    const items = Array.from(masonry.querySelectorAll('.project-item:not([style*="display: none"])'));
    
    // Réorganiser l'ordre pour une meilleure répartition
    items.sort(() => Math.random() - 0.5);
    
    // Vider et réinsérer
    items.forEach(item => {
        masonry.appendChild(item);
    });
}
</script>

<?php include 'includes/footer.php'; ?>