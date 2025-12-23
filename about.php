<?php require_once 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>

<style>
/* Styles spécifiques à la page À Propos */

/* Bannière */
.about-banner {
    background: linear-gradient(135deg, #2c5282, var(--dark));
    color: white;
    padding: 100px 0 60px;
    text-align: center;
}

/* Section Notre Histoire */
.our-story {
    padding: 80px 0;
}

.story-timeline {
    position: relative;
    max-width: 800px;
    margin: 50px auto;
}

.timeline-item {
    display: flex;
    margin-bottom: 50px;
    position: relative;
}

.timeline-year {
    min-width: 100px;
    background: var(--primary);
    color: white;
    padding: 10px 20px;
    border-radius: var(--radius);
    text-align: center;
    font-weight: 700;
    font-size: 1.2rem;
    height: fit-content;
    position: relative;
    z-index: 2;
}

.timeline-content {
    background: white;
    padding: 25px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    margin-left: 30px;
    flex: 1;
    position: relative;
    border-left: 3px solid var(--secondary);
}

.timeline-content h3 {
    color: var(--dark);
    margin-bottom: 10px;
}

/* Section Notre Équipe */
.our-team {
    background: var(--light);
    padding: 80px 0;
}

.team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    margin-top: 50px;
}

.team-member {
    background: white;
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: var(--transition);
    text-align: center;
}

.team-member:hover {
    transform: translateY(-10px);
}

.member-photo {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    margin: 30px auto 20px;
    border: 5px solid white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.member-info {
    padding: 20px;
}

.member-name {
    font-size: 1.3rem;
    color: var(--dark);
    margin-bottom: 5px;
}

.member-position {
    color: var(--primary);
    font-weight: 600;
    margin-bottom: 15px;
    display: block;
}

.member-expertise {
    background: var(--light);
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
    display: inline-block;
    margin: 5px;
}

/* Section Valeurs */
.our-values {
    padding: 80px 0;
}

.values-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    margin-top: 50px;
}

.value-card {
    text-align: center;
    padding: 40px 25px;
    background: white;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    border-top: 4px solid var(--primary);
    transition: var(--transition);
}

.value-card:hover {
    transform: translateY(-10px);
    border-top-color: var(--secondary);
}

.value-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, var(--primary), #2c5282);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    font-size: 1.8rem;
}

.value-card h3 {
    color: var(--dark);
    margin-bottom: 15px;
}

/* Section Certifications */
.certifications {
    background: var(--light);
    padding: 60px 0;
}

.cert-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 30px;
    align-items: center;
    margin-top: 40px;
}

.cert-item {
    background: white;
    padding: 30px;
    border-radius: var(--radius);
    text-align: center;
    box-shadow: var(--shadow);
}

.cert-icon {
    font-size: 3rem;
    color: var(--primary);
    margin-bottom: 15px;
}

/* Section CTA */
.about-cta {
    background: linear-gradient(135deg, var(--primary), var(--dark));
    color: white;
    padding: 80px 0;
    text-align: center;
}

/* Responsive */
@media (max-width: 768px) {
    .timeline-item {
        flex-direction: column;
    }
    
    .timeline-year {
        margin-bottom: 20px;
        width: fit-content;
    }
    
    .timeline-content {
        margin-left: 0;
    }
}
</style>

<!-- Bannière -->
<section class="about-banner">
    <div class="container">
        <h1>À Propos de TRACONE SARL</h1>
        <p class="hero-subtitle">Plus qu'une entreprise, des créateurs de solutions de qualité.</p>
    </div>
</section>

<!-- Notre Histoire -->
<section class="our-story">
    <div class="container">
        <div class="section-title">
            <h2>Notre Histoire</h2>
            <p>Du concept à la référence en ingénierie au Cameroun</p>
        </div>
        
        <div class="story-timeline">
            <div class="timeline-item">
                <div class="timeline-year">2019</div>
                <div class="timeline-content">
                    <h3>Fondation de TRACONE SARL</h3>
                    <p>Établie à Yaoundé, TRACONE SARL est née d'une ambition : fournir des solutions d'ingénierie de précision au Cameroun. Elle s'est rapidement imposée par sa rigueur technique.</p>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-year">2020</div>
                <div class="timeline-content">
                    <h3>Expansion des Services</h3>
                    <p>Initialement centrée sur le génie électrique, l'entreprise a diversifié son expertise vers le BTP, la climatisation industrielle et les réseaux de pointe comme la fibre optique.</p>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-year">2021</div>
                <div class="timeline-content">
                    <h3>Certifications & Reconnaissance</h3>
                    <p>Reconnue pour son respect des normes de sécurité, TRACONE a gagné la confiance d'institutions majeures, illustrant son engagement envers la qualité et la fiabilité technique.</p>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-year">2024</div>
                <div class="timeline-content">
                    <h3>Leader National</h3>
                    <p>Aujourd'hui acteur incontournable, TRACONE SARL façonne l'infrastructure camerounaise, alliant innovation technologique et savoir-faire local pour bâtir les projets d'envergure nationale avec une excellence constante.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Notre Équipe -->
<section class="our-team">
    <div class="container">
        <div class="section-title">
            <h2>Notre Équipe d'Experts</h2>
            <p>Des professionnels passionnés au service de vos projets</p>
        </div>
        
        <div class="team-grid">
            <div class="team-member">
                <img src="images/photos/equipe-1.jpg" alt="Directeur Général" class="member-photo">
                <div class="member-info">
                    <h3 class="member-name">Ing. Olivier DJODO</h3>
                    <span class="member-position">Directeur Général</span>
                    <p>Ingénieur expérimenté, expert en gestion de projets complexes.</p>
                    <div>
                        <span class="member-expertise">Génie electrique</span>
                        <span class="member-expertise">Management</span>
                    </div>
                </div>
            </div>
            
            <div class="team-member">
                <img src="images/photos/equipe-2.jpg" alt="Responsable Électrique" class="member-photo">
                <div class="member-info">
                    <h3 class="member-name">Mr. jsdgsdhds</h3>
                    <span class="member-position">Directeur shjdjdskhdsjk</span>
                    <p>Ingénieure ssgfddgfddfdgffsgdsgddsgddsfjnkdsqjkdjskjldsfkjdfsgf.</p>
                    <div>
                        <span class="member-expertise">Électricité</span>
                        <span class="member-expertise">Solaire</span>
                    </div>
                </div>
            </div>
            
            <div class="team-member">
                <img src="images/photos/equipe-3.jpg" alt="Chef de Chantier" class="member-photo">
                <div class="member-info">
                    <h3 class="member-name">Mr. djhqjkdjkhjdjkq</h3>
                    <span class="member-position">Directeur djskjjkvdjlkd</span>
                    <p>dsfgsdfgdsdsfgdsfgsdfgdsgdsfshdfhdfgfsdgsdhhjukukifgjdfgsffgfjygkjg./p>
                    <div>
                        <span class="member-expertise">Chantier</span>
                        <span class="member-expertise">Sécurité</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Nos Valeurs -->
<section class="our-values">
    <div class="container">
        <div class="section-title">
            <h2>Nos Valeurs</h2>
            <p>Les principes qui guident chaque décision et chaque action</p>
        </div>
        
        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon">✓</div>
                <h3>Excellence Technique</h3>
                <p>Nous nous engageons à fournir un travail de la plus haute qualité, conforme aux normes internationales.</p>
            </div>
            
            <div class="value-card">
                <div class="value-icon">🤝</div>
                <h3>Partage de Connaissances</h3>
                <p>Nous formons nos équipes en continu et partageons notre expertise avec nos clients.</p>
            </div>
            
            <div class="value-card">
                <div class="value-icon">⚡</div>
                <h3>Innovation Continue</h3>
                <p>Nous adoptons les technologies les plus récentes pour offrir des solutions optimales.</p>
            </div>
            
            <div class="value-card">
                <div class="value-icon">🛡️</div>
                <h3>Sécurité Maximale</h3>
                <p>La sécurité de nos équipes et de nos clients est notre priorité absolue sur chaque chantier.</p>
            </div>
        </div>
    </div>
</section>

<!-- Certifications -->
<section class="certifications">
    <div class="container">
        <div class="section-title">
            <h2>Nos Engagements Qualité</h2>
            <p>Des certifications et procédures qui garantissent l'excellence</p>
        </div>
        
        <div class="cert-grid">
            <div class="cert-item">
                <div class="cert-icon">🏅</div>
                <h3>Normes HSE</h3>
                <p>Hygiène, Sécurité, Environnement</p>
            </div>
            
            <div class="cert-item">
                <div class="cert-icon">📋</div>
                <h3>Procédures Qualité</h3>
                <p>Contrôle à chaque étape</p>
            </div>
            
            <div class="cert-item">
                <div class="cert-icon">🔧</div>
                <h3>Équipements Certifiés</h3>
                <p>Matériel aux normes CE</p>
            </div>
            
            <div class="cert-item">
                <div class="cert-icon">👷</div>
                <h3>Personnel Qualifié</h3>
                <p>Formations régulières</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="about-cta">
    <div class="container">
        <h2 style="color: white;">Prêts à Collaborer ?</h2>
        <p style="font-size: 1.2rem; margin: 20px 0 30px; opacity: 0.9;">
            Rejoignez les nombreux clients qui nous font confiance pour leurs projets les plus ambitieux.
        </p>
        <div class="cta-buttons">
            <a href="contact.php" class="btn btn-primary">Discuter de Votre Projet</a>
            <a href="realisations.php" class="btn btn-secondary">Voir Nos Références</a>
        </div>
    </div>
</section>

<script>
// Animation des cartes
document.addEventListener('DOMContentLoaded', function() {
    // Animation des cartes de valeurs
    const valueCards = document.querySelectorAll('.value-card');
    const teamMembers = document.querySelectorAll('.team-member');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, index * 100);
            }
        });
    }, {
        threshold: 0.1
    });
    
    valueCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
    
    teamMembers.forEach(member => {
        member.style.opacity = '0';
        member.style.transform = 'translateY(30px)';
        member.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(member);
    });
    
    // Animation de la timeline
    const timelineItems = document.querySelectorAll('.timeline-item');
    const timelineObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateX(0)';
                }, index * 200);
            }
        });
    }, {
        threshold: 0.2
    });
    
    timelineItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = index % 2 === 0 ? 'translateX(-50px)' : 'translateX(50px)';
        item.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
        timelineObserver.observe(item);
    });
});
</script>

<?php include 'includes/footer.php'; ?>