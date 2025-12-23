<?php require_once 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>

<style>
/* ===== ANIMATIONS GLOBALES ===== */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
}

@keyframes float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
}

@keyframes shimmer {
    0% {
        background-position: -1000px 0;
    }
    100% {
        background-position: 1000px 0;
    }
}

/* ===== STYLES SPÉCIFIQUES SERVICES ===== */

/* Bannière de service */
.service-banner {
    background: linear-gradient(135deg, var(--primary), var(--dark));
    color: white;
    padding: 120px 0 80px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.service-banner::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, transparent 40%, rgba(255, 255, 255, 0.1) 50%, transparent 60%);
    animation: shimmer 3s infinite linear;
    pointer-events: none;
}

.service-banner h1 {
    font-size: clamp(2.2rem, 5vw, 4rem);
    margin-bottom: 20px;
    line-height: 1.2;
    font-weight: 800;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    position: relative;
    z-index: 1;
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.service-banner.animated h1 {
    opacity: 1;
    transform: translateY(0);
}

.service-banner .hero-subtitle {
    font-size: clamp(1.1rem, 2.5vw, 1.4rem);
    max-width: 700px;
    margin: 0 auto;
    opacity: 0.9;
    position: relative;
    z-index: 1;
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1) 0.3s;
}

.service-banner.animated .hero-subtitle {
    opacity: 1;
    transform: translateY(0);
}

/* Navigation entre services */
.service-nav {
    background: linear-gradient(to right, var(--lighter), var(--white));
    padding: 15px 0;
    position: sticky;
    top: 80px;
    z-index: 999;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.service-nav ul {
    display: flex;
    justify-content: space-between;
    align-items: center;
    list-style: none;
    padding: 0;
    margin: 0;
    width: 100%;
    gap: 8px;
}

.service-nav li {
    flex: 1;
    min-width: 0;
    display: flex;
    justify-content: center;
}

.service-nav a {
    background: white;
    border-radius: 50px;
    text-decoration: none;
    color: var(--text);
    font-weight: 600;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 2px solid transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    position: relative;
    overflow: hidden;
    white-space: nowrap;
    width: 100%;
    max-width: 100%;
    padding: 10px 8px;
    font-size: 0.9rem;
    line-height: 1;
}

/* Ajustement dynamique de la taille de police */
@media screen and (max-width: 1200px) {
    .service-nav a {
        font-size: 0.85rem;
        padding: 10px 6px;
    }
}

@media screen and (max-width: 992px) {
    .service-nav a {
        font-size: 0.8rem;
        padding: 9px 5px;
    }
}

@media screen and (max-width: 768px) {
    .service-nav a {
        font-size: 0.75rem;
        padding: 8px 4px;
        gap: 4px;
    }
}

@media screen and (max-width: 576px) {
    .service-nav a {
        font-size: 0.7rem;
        padding: 7px 3px;
        gap: 3px;
    }
    
    .service-nav ul {
        gap: 5px;
    }
}

@media screen and (max-width: 480px) {
    .service-nav a {
        font-size: 0.65rem;
        padding: 6px 2px;
        gap: 2px;
    }
    
    .service-nav ul {
        gap: 4px;
    }
}

@media screen and (max-width: 400px) {
    .service-nav a {
        font-size: 0.6rem;
        padding: 5px 2px;
    }
    
    .service-nav ul {
        gap: 3px;
    }
}

@media screen and (max-width: 360px) {
    .service-nav a {
        font-size: 0.55rem;
        padding: 4px 1px;
    }
}

/* Pour les très petits écrans, on cache l'icône si nécessaire */
@media screen and (max-width: 320px) {
    .service-nav a {
        font-size: 0.5rem;
        padding: 3px 1px;
    }
    
    .service-nav a .nav-icon {
        display: none;
    }
}

.service-nav a::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.service-nav a:hover::before {
    left: 100%;
}

.service-nav a:hover,
.service-nav a.active {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border-color: var(--primary);
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 86, 179, 0.3);
}

.service-nav a.active {
    animation: pulse 2s infinite;
}

.service-nav a .nav-icon {
    font-size: 0.9em;
    transition: transform 0.3s ease;
    flex-shrink: 0;
    margin-right: 3px;
}

/* Ajustement de la taille des icônes */
@media screen and (max-width: 768px) {
    .service-nav a .nav-icon {
        font-size: 0.85em;
        margin-right: 2px;
    }
}

@media screen and (max-width: 480px) {
    .service-nav a .nav-icon {
        font-size: 0.8em;
        margin-right: 1px;
    }
}

.service-nav a:hover .nav-icon {
    transform: rotate(15deg);
}

/* Conteneur principal */
.container {
    width: 100%;
    max-width: 100%;
    margin: 0 auto;
    padding: 0 10px;
    box-sizing: border-box;
}

/* Éviter tout débordement */
* {
    box-sizing: border-box;
}

/* Assurer que la navigation reste compacte */
.service-nav .container {
    padding: 0 8px;
}

@media screen and (max-width: 768px) {
    .service-nav .container {
        padding: 0 5px;
    }
}

@media screen and (max-width: 480px) {
    .service-nav .container {
        padding: 0 3px;
    }
}

/* Section service détaillée */
.service-detail-section {
    padding: 100px 0;
    scroll-margin-top: 150px;
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.service-detail-section.animated {
    opacity: 1;
    transform: translateY(0);
}

.service-header {
    text-align: center;
    margin-bottom: 60px;
    position: relative;
}

.service-header h2 {
    font-size: clamp(2rem, 4vw, 3.5rem);
    color: var(--dark);
    margin-bottom: 15px;
    display: inline-block;
    position: relative;
    font-weight: 800;
}

.service-header h2::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    border-radius: 2px;
    animation: lineExpand 1.5s ease-out forwards;
}

@keyframes lineExpand {
    from {
        width: 0;
    }
    to {
        width: 80px;
    }
}

.service-header p {
    font-size: clamp(1.1rem, 2vw, 1.3rem);
    color: var(--text-light);
    max-width: 600px;
    margin: 20px auto 0;
}

/* Contenu service */
.service-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
}

.service-image {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
}

.service-image img {
    width: 100%;
    height: 500px;
    object-fit: cover;
    transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.service-image:hover img {
    transform: scale(1.05);
}

.service-image::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, transparent 40%, rgba(0, 86, 179, 0.1) 50%, transparent 60%);
    animation: shimmer 2s infinite;
    pointer-events: none;
}

/* Description et caractéristiques */
.service-description {
    opacity: 0;
    transform: translateX(30px);
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.service-content.animated .service-description {
    opacity: 1;
    transform: translateX(0);
}

.service-description > p {
    font-size: 1.1rem;
    line-height: 1.8;
    margin-bottom: 30px;
    color: var(--text);
    background: linear-gradient(135deg, var(--lighter), white);
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    border-left: 4px solid var(--primary);
}

/* Section Domaines d'Intervention */
.domaines-section {
    background: linear-gradient(135deg, var(--lighter), var(--white));
    padding: 100px 0;
    position: relative;
    overflow: hidden;
}

.domaines-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at 80% 20%, rgba(0, 86, 179, 0.05) 0%, transparent 50%);
    z-index: 1;
}

.domaines-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    margin-top: 60px;
    position: relative;
    z-index: 2;
}

.domaine-card {
    background: white;
    border-radius: 20px;
    padding: 35px 25px;
    text-align: center;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    border-top: 5px solid var(--primary);
    opacity: 0;
    transform: translateY(30px);
}

.domaine-card.animated {
    opacity: 1;
    transform: translateY(0);
}

.domaine-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(0, 86, 179, 0.05), transparent);
    transition: left 0.6s ease;
}

.domaine-card:hover::before {
    left: 100%;
}

.domaine-card:hover {
    transform: translateY(-15px) scale(1.03);
    box-shadow: 0 25px 60px rgba(0, 86, 179, 0.15);
    border-top-color: var(--secondary);
}

.domaine-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    font-size: 2.2rem;
    color: white;
    transition: all 0.5s ease;
    box-shadow: 0 10px 25px rgba(0, 86, 179, 0.2);
}

.domaine-card:hover .domaine-icon {
    transform: rotate(15deg) scale(1.1);
    background: linear-gradient(135deg, var(--secondary), var(--secondary-dark));
}

.domaine-card h3 {
    font-size: 1.4rem;
    color: var(--dark);
    margin-bottom: 15px;
    font-weight: 700;
    line-height: 1.3;
}

.domaine-card p {
    color: var(--text-light);
    font-size: 0.95rem;
    line-height: 1.6;
    margin: 0;
}

.domaine-card .domaine-tag {
    display: inline-block;
    background: linear-gradient(135deg, var(--lighter), white);
    color: var(--primary);
    padding: 6px 15px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    margin-top: 20px;
    border: 2px solid rgba(0, 86, 179, 0.1);
    transition: all 0.3s ease;
}

.domaine-card:hover .domaine-tag {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border-color: var(--primary);
}

/* Liste de services */
.services-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin: 40px 0;
}

.service-item-card {
    background: linear-gradient(135deg, white, var(--lighter));
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border-left: 4px solid var(--primary);
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    opacity: 0;
    transform: translateY(20px);
}

.service-item-card.animated {
    opacity: 1;
    transform: translateY(0);
}

.service-item-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
    transition: left 0.6s ease;
}

.service-item-card:hover::before {
    left: 100%;
}

.service-item-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
    border-left-color: var(--secondary);
}

.service-item-card h3 {
    font-size: 1.3rem;
    color: var(--dark);
    margin-bottom: 10px;
    font-weight: 700;
}

.service-item-card p {
    color: var(--text-light);
    font-size: 0.95rem;
    line-height: 1.6;
}

.service-item-card .card-icon {
    font-size: 2rem;
    margin-bottom: 15px;
    display: inline-block;
    animation: float 3s ease-in-out infinite;
}

/* Features avec icônes */
.service-features {
    list-style: none;
    margin: 30px 0;
}

.service-features li {
    padding: 20px;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    display: flex;
    align-items: center;
    gap: 20px;
    transition: all 0.3s ease;
    border-radius: 10px;
    margin-bottom: 10px;
    background: white;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.02);
    opacity: 0;
    transform: translateX(-20px);
}

.service-features li.animated {
    opacity: 1;
    transform: translateX(0);
}

.service-features li:hover {
    transform: translateX(10px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    background: linear-gradient(135deg, var(--lighter), white);
}

.service-features li:last-child {
    border-bottom: none;
}

.feature-icon {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    flex-shrink: 0;
    transition: all 0.4s ease;
    box-shadow: 0 8px 20px rgba(0, 86, 179, 0.2);
}

.service-features li:hover .feature-icon {
    transform: rotate(15deg) scale(1.1);
    background: linear-gradient(135deg, var(--secondary), var(--secondary-dark));
}

.feature-content strong {
    display: block;
    color: var(--dark);
    font-size: 1.1rem;
    margin-bottom: 5px;
    font-weight: 600;
}

.feature-content div {
    color: var(--text-light);
    font-size: 0.95rem;
    line-height: 1.5;
}

/* Boutons CTA */
.service-cta {
    text-align: center;
    margin-top: 50px;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.service-content.animated .service-cta {
    opacity: 1;
    transform: translateY(0);
}

.btn-service {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 16px 40px;
    background: linear-gradient(135deg, var(--secondary), #ff6b00);
    color: white;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1.1rem;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 10px 30px rgba(255, 140, 0, 0.3);
    position: relative;
    overflow: hidden;
    border: none;
    cursor: pointer;
}

.btn-service::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.6s ease;
}

.btn-service:hover::before {
    left: 100%;
}

.btn-service:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 15px 40px rgba(255, 140, 0, 0.4);
    background: linear-gradient(135deg, #ff6b00, #ff5500);
}

.btn-service .btn-icon {
    font-size: 1.2rem;
    transition: transform 0.3s ease;
}

.btn-service:hover .btn-icon {
    transform: translateX(5px) rotate(10deg);
}

/* FAQ Section */
.faq-section {
    background: linear-gradient(135deg, var(--lighter), white);
    padding: 100px 0;
    position: relative;
    overflow: hidden;
}

.faq-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at 20% 80%, rgba(0, 86, 179, 0.05) 0%, transparent 50%);
}

.faq-container {
    max-width: 800px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
}

.faq-item {
    background: white;
    margin-bottom: 20px;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    opacity: 0;
    transform: translateY(20px);
}

.faq-item.animated {
    opacity: 1;
    transform: translateY(0);
}

.faq-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.faq-question {
    padding: 25px;
    font-weight: 700;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: var(--dark);
    font-size: 1.1rem;
    background: linear-gradient(135deg, var(--white), var(--lighter));
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.faq-question::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: var(--primary);
    transform: scaleY(0);
    transition: transform 0.3s ease;
}

.faq-item.active .faq-question::before {
    transform: scaleY(1);
}

.faq-question:hover {
    background: linear-gradient(135deg, var(--lighter), var(--white));
}

.faq-question span {
    font-size: 1.5rem;
    color: var(--primary);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: rgba(0, 86, 179, 0.1);
}

.faq-item.active .faq-question span {
    transform: rotate(180deg);
    background: var(--primary);
    color: white;
}

.faq-answer {
    padding: 0 25px;
    max-height: 0;
    overflow: hidden;
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    background: white;
    line-height: 1.7;
    color: var(--text);
}

.faq-item.active .faq-answer {
    padding: 0 25px 25px;
    max-height: 500px;
}

/* Alternance des backgrounds pour les sections */
.service-detail-section:nth-child(even) {
    background: linear-gradient(135deg, var(--lighter), white);
}

.service-detail-section:nth-child(odd) .service-content {
    direction: rtl;
}

.service-detail-section:nth-child(odd) .service-content > * {
    direction: ltr;
}

/* Responsive pour services */
@media (max-width: 1024px) {
    .service-content {
        gap: 40px;
    }
    
    .service-image img {
        height: 400px;
    }
    
    .domaines-grid {
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 25px;
    }
}

@media (max-width: 768px) {
    .service-content {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .service-image {
        order: 2;
    }
    
    .service-description {
        order: 1;
    }
    
    .service-nav ul {
        gap: 8px;
    }
    
    .service-nav a {
        padding: 10px 20px;
        font-size: 0.9rem;
    }
    
    .service-detail-section:nth-child(odd) .service-content {
        direction: ltr;
    }
    
    .service-header h2 {
        font-size: 2rem;
    }
    
    .service-image img {
        height: 300px;
    }
    
    .services-list {
        grid-template-columns: 1fr;
    }
    
    .service-features li {
        padding: 15px;
        gap: 15px;
    }
    
    .feature-icon {
        width: 45px;
        height: 45px;
        font-size: 1.3rem;
    }
    
    .domaines-section {
        padding: 80px 0;
    }
    
    .domaines-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }
    
    .domaine-card {
        padding: 25px 20px;
    }
    
    .domaine-icon {
        width: 70px;
        height: 70px;
        font-size: 2rem;
        margin-bottom: 20px;
    }
    
    .domaine-card h3 {
        font-size: 1.3rem;
    }
}

@media (max-width: 480px) {
    .service-banner {
        padding: 80px 0 50px;
    }
    
    .service-banner h1 {
        font-size: 2rem;
    }
    
    .service-nav {
        top: 70px;
    }
    
    .service-nav ul {
        justify-content: flex-start;
        overflow-x: auto;
        padding: 10px 0;
        flex-wrap: nowrap;
        -webkit-overflow-scrolling: touch;
    }
    
    .service-nav a {
        white-space: nowrap;
    }
    
    .service-detail-section {
        padding: 60px 0;
    }
    
    .service-header {
        margin-bottom: 40px;
    }
    
    .service-header h2::after {
        width: 60px;
    }
    
    .btn-service {
        padding: 14px 30px;
        font-size: 1rem;
        width: 100%;
        max-width: 300px;
    }
    
    .faq-question {
        padding: 20px;
        font-size: 1rem;
    }
    
    .domaines-section {
        padding: 60px 0;
    }
    
    .domaines-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .domaine-card {
        padding: 20px 15px;
    }
    
    .domaine-icon {
        width: 60px;
        height: 60px;
        font-size: 1.8rem;
        margin-bottom: 15px;
    }
    
    .domaine-card h3 {
        font-size: 1.2rem;
    }
}

/* Animation pour les éléments qui apparaissent */
.animate-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1), transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.animate-on-scroll.animated {
    opacity: 1;
    transform: translateY(0);
}

/* Effet de particules pour les sections */
.service-particles {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    pointer-events: none;
    z-index: 1;
}

.service-particle {
    position: absolute;
    background: var(--primary);
    border-radius: 50%;
    opacity: 0.1;
    animation: floatParticle 15s infinite linear;
}

@keyframes floatParticle {
    0%, 100% {
        transform: translate(0, 0);
    }
    25% {
        transform: translate(20px, -20px);
    }
    50% {
        transform: translate(-20px, 20px);
    }
    75% {
        transform: translate(20px, 20px);
    }
}

.service-particle:nth-child(1) { width: 10px; height: 10px; top: 10%; left: 10%; animation-delay: 0s; }
.service-particle:nth-child(2) { width: 15px; height: 15px; top: 30%; left: 80%; animation-delay: 2s; }
.service-particle:nth-child(3) { width: 8px; height: 8px; top: 70%; left: 20%; animation-delay: 4s; }
.service-particle:nth-child(4) { width: 12px; height: 12px; top: 50%; left: 60%; animation-delay: 6s; }
</style>

<!-- Bannière Services -->
<section class="service-banner">
    <div class="container">
        <h1>Nos Services d'Ingénierie</h1>
        <p class="hero-subtitle">Une expertise complète pour répondre à tous vos besoins techniques avec innovation et excellence</p>
    </div>
</section>

<!-- Section Domaines d'Intervention -->
<section class="domaines-section animate-on-scroll" id="domaines">
    <div class="container">
        <div class="service-header">
            <h2>Nos Domaines d'Intervention</h2>
            <p>Expertise diversifiée pour des solutions complètes et adaptées à vos besoins</p>
        </div>
        
        <div class="domaines-grid">
            <div class="domaine-card animate-on-scroll">
                <div class="domaine-icon">🏗️</div>
                <h3>Génie Civil</h3>
                <p>Construction, rénovation et infrastructures durables</p>
                <span class="domaine-tag">Infrastructures</span>
            </div>
            
            <div class="domaine-card animate-on-scroll">
                <div class="domaine-icon">⚡</div>
                <h3>Génie Électrique</h3>
                <p>Installations électriques complexes et sécurisées</p>
                <span class="domaine-tag">Énergie & Sécurité</span>
            </div>
            
            <div class="domaine-card animate-on-scroll">
                <div class="domaine-icon">🔧</div>
                <h3>Génie Mécanique</h3>
                <p>Systèmes mécaniques et équipements industriels</p>
                <span class="domaine-tag">Industrie</span>
            </div>
            
            <div class="domaine-card animate-on-scroll">
                <div class="domaine-icon">📐</div>
                <h3>Étude de Plan</h3>
                <p>Conception technique et modélisation 3D avancée</p>
                <span class="domaine-tag">Conception</span>
            </div>
            
            <div class="domaine-card animate-on-scroll">
                <div class="domaine-icon">🏭</div>
                <h3>Réalisation & Maintenance</h3>
                <p>Exécution des projets et maintenance préventive</p>
                <span class="domaine-tag">Suivi & Maintenance</span>
            </div>
            
            <div class="domaine-card animate-on-scroll">
                <div class="domaine-icon">❄️</div>
                <h3>HVAC / Climatisation</h3>
                <p>Solutions de chauffage, ventilation et climatisation</p>
                <span class="domaine-tag">Confort Thermique</span>
            </div>
            
            <div class="domaine-card animate-on-scroll">
                <div class="domaine-icon">💧</div>
                <h3>Plomberie</h3>
                <p>Installations sanitaires et réseaux hydrauliques</p>
                <span class="domaine-tag">Eau & Assainissement</span>
            </div>
            
            <div class="domaine-card animate-on-scroll">
                <div class="domaine-icon">🔌</div>
                <h3>Électricité CFO/CFA</h3>
                <p>Courant fort et faible pour tous besoins</p>
                <span class="domaine-tag">Installations Électriques</span>
            </div>
            
            <div class="domaine-card animate-on-scroll">
                <div class="domaine-icon">☀️</div>
                <h3>Énergie Renouvelable</h3>
                <p>Solutions solaires adaptées au climat camerounais</p>
                <span class="domaine-tag">Durabilité</span>
            </div>
            
            <div class="domaine-card animate-on-scroll">
                <div class="domaine-icon">📹</div>
                <h3>Vidéo Surveillance</h3>
                <p>Systèmes de sécurité et monitoring intelligent</p>
                <span class="domaine-tag">Sécurité & Surveillance</span>
            </div>
        </div>
    </div>
</section>

<!-- Section Génie Civil -->
<section id="civil" class="service-detail-section animate-on-scroll">
    <div class="container">
        <div class="service-header">
            <h2>Génie Civil & BTP</h2>
            <p>Des fondations solides pour bâtir l'avenir du Cameroun</p>
        </div>
        
        <div class="service-content">
            <div class="service-image">
                <img src="images/photos/service-civil.jpg" alt="Génie Civil">
            </div>
            
            <div class="service-description">
                <p>Notre expertise en génie civil couvre l'ensemble des travaux de construction et d'infrastructure, garantissant des ouvrages durables, sécurisés et conformes aux normes en vigueur. Nous utilisons les dernières technologies pour optimiser chaque projet.</p>
                
                <div class="services-list">
                    <div class="service-item-card animate-on-scroll">
                        <div class="card-icon">🏢</div>
                        <h3>Construction Bâtiment</h3>
                        <p>Bâtiments résidentiels, commerciaux et industriels sur mesure</p>
                    </div>
                    
                    <div class="service-item-card animate-on-scroll">
                        <div class="card-icon">⛰️</div>
                        <h3>Travaux de Fondation</h3>
                        <p>Semelles, longrines et pieux pour stabilité optimale</p>
                    </div>
                    
                    <div class="service-item-card animate-on-scroll">
                        <div class="card-icon">🌉</div>
                        <h3>Ouvrages d'Art</h3>
                        <p>Ponts, dalles et structures spéciales complexes</p>
                    </div>
                    
                    <div class="service-item-card animate-on-scroll">
                        <div class="card-icon">🔄</div>
                        <h3>Rénovation</h3>
                        <p>Reconstruction et renforcement structurel sécurisé</p>
                    </div>
                </div>
                
                <div class="service-cta">
                    <a href="contact.php?service=civil" class="btn-service">
                        <span class="btn-icon">📋</span>
                        Demander un devis pour ce service
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Génie Électrique -->
<section id="electrique" class="service-detail-section animate-on-scroll">
    <div class="container">
        <div class="service-header">
            <h2>Génie Électrique & Énergies</h2>
            <p>Solutions énergétiques innovantes, sécurisées et durables</p>
        </div>
        
        <div class="service-content">
            <div class="service-description">
                <p>Nous concevons et installons des systèmes électriques performants, allant des installations domestiques aux systèmes industriels complexes. Notre approche intègre sécurité, efficacité et innovation technologique.</p>
                
                <ul class="service-features">
                    <li class="animate-on-scroll">
                        <div class="feature-icon">⚡</div>
                        <div class="feature-content">
                            <strong>Électricité CFO/CFA</strong>
                            <div>Courant Fort et Faible pour tous types de besoins, avec systèmes de sécurité avancés</div>
                        </div>
                    </li>
                    <li class="animate-on-scroll">
                        <div class="feature-icon">☀️</div>
                        <div class="feature-content">
                            <strong>Énergies Renouvelables</strong>
                            <div>Solutions solaires adaptées au climat camerounais avec stockage intelligent</div>
                        </div>
                    </li>
                    <li class="animate-on-scroll">
                        <div class="feature-icon">🏭</div>
                        <div class="feature-content">
                            <strong>Installations Industrielles</strong>
                            <div>Automatismes et systèmes de contrôle industriel haute précision</div>
                        </div>
                    </li>
                    <li class="animate-on-scroll">
                        <div class="feature-icon">🛡️</div>
                        <div class="feature-content">
                            <strong>Sécurité Électrique</strong>
                            <div>Systèmes de protection, paratonnerres et mises à terre certifiées</div>
                        </div>
                    </li>
                </ul>
                
                <div class="service-cta">
                    <a href="contact.php?service=electrique" class="btn-service">
                        <span class="btn-icon">🔌</span>
                        Demander un devis pour ce service
                    </a>
                </div>
            </div>
            
            <div class="service-image">
                <img src="images/photos/service-electrique.jpg" alt="Génie Électrique">
            </div>
        </div>
    </div>
</section>

<!-- Section Génie Mécanique -->
<section id="mecanique" class="service-detail-section animate-on-scroll">
    <div class="container">
        <div class="service-header">
            <h2>Génie Mécanique & HVAC</h2>
            <p>Solutions mécaniques innovantes pour le confort et l'efficacité</p>
        </div>
        
        <div class="service-content">
            <div class="service-image">
                <img src="images/photos/hvac-installation.jpg" alt="Génie Mécanique">
            </div>
            
            <div class="service-description">
                <p>Notre expertise en génie mécanique couvre la conception, l'installation et la maintenance de systèmes mécaniques complexes, avec un accent particulier sur l'efficacité énergétique et la durabilité.</p>
                
                <div class="services-list">
                    <div class="service-item-card animate-on-scroll">
                        <div class="card-icon">❄️</div>
                        <h3>Systèmes HVAC</h3>
                        <p>Chauffage, ventilation et climatisation pour tous types de bâtiments</p>
                    </div>
                    
                    <div class="service-item-card animate-on-scroll">
                        <div class="card-icon">💧</div>
                        <h3>Plomberie Industrielle</h3>
                        <p>Réseaux hydrauliques complexes et systèmes de traitement d'eau</p>
                    </div>
                    
                    <div class="service-item-card animate-on-scroll">
                        <div class="card-icon">🏭</div>
                        <h3>Équipements Mécaniques</h3>
                        <p>Installation et maintenance de machines industrielles</p>
                    </div>
                    
                    <div class="service-item-card animate-on-scroll">
                        <div class="card-icon">🔄</div>
                        <h3>Maintenance Préventive</h3>
                        <p>Programmes de maintenance pour assurer la longévité des équipements</p>
                    </div>
                </div>
                
                <ul class="service-features">
                    <li class="animate-on-scroll">
                        <div class="feature-icon">📊</div>
                        <div class="feature-content">
                            <strong>Études Thermiques</strong>
                            <div>Analyse et optimisation des performances énergétiques</div>
                        </div>
                    </li>
                    <li class="animate-on-scroll">
                        <div class="feature-icon">🔧</div>
                        <div class="feature-content">
                            <strong>Installation Sur Mesure</strong>
                            <div>Solutions adaptées aux besoins spécifiques de chaque projet</div>
                        </div>
                    </li>
                </ul>
                
                <div class="service-cta">
                    <a href="contact.php?service=mecanique" class="btn-service">
                        <span class="btn-icon">🔩</span>
                        Demander un devis pour ce service
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Études & Conception -->
<section id="etudes" class="service-detail-section animate-on-scroll">
    <div class="container">
        <div class="service-header">
            <h2>Études & Conception Technique</h2>
            <p>De l'idée à la réalisation : notre expertise au service de vos projets</p>
        </div>
        
        <div class="service-content">
            <div class="service-description">
                <p>Notre bureau d'études combine expertise technique et innovation pour transformer vos concepts en projets réalisables. Nous utilisons les dernières technologies de modélisation et de simulation.</p>
                
                <ul class="service-features">
                    <li class="animate-on-scroll">
                        <div class="feature-icon">📈</div>
                        <div class="feature-content">
                            <strong>Études de Faisabilité</strong>
                            <div>Analyse technique et économique complète de vos projets</div>
                        </div>
                    </li>
                    <li class="animate-on-scroll">
                        <div class="feature-icon">🏗️</div>
                        <div class="feature-content">
                            <strong>Conception Architecturale</strong>
                            <div>Plans et modèles 3D pour une visualisation réaliste</div>
                        </div>
                    </li>
                    <li class="animate-on-scroll">
                        <div class="feature-icon">⚡</div>
                        <div class="feature-content">
                            <strong>Calculs Structurels</strong>
                            <div>Analyses avancées pour garantir la sécurité des ouvrages</div>
                        </div>
                    </li>
                    <li class="animate-on-scroll">
                        <div class="feature-icon">📋</div>
                        <div class="feature-content">
                            <strong>Dossiers Techniques</strong>
                            <div>Documentation complète conforme aux réglementations</div>
                        </div>
                    </li>
                </ul>
                
                <div class="services-list">
                    <div class="service-item-card animate-on-scroll">
                        <div class="card-icon">🖥️</div>
                        <h3>Modélisation 3D BIM</h3>
                        <p>Création de modèles numériques détaillés pour une planification optimale</p>
                    </div>
                    
                    <div class="service-item-card animate-on-scroll">
                        <div class="card-icon">📊</div>
                        <h3>Analyses Techniques</h3>
                        <p>Études poussées des contraintes et des performances</p>
                    </div>
                    
                    <div class="service-item-card animate-on-scroll">
                        <div class="card-icon">🏢</div>
                        <h3>Supervision de Projet</h3>
                        <p>Suivi technique et contrôle qualité tout au long du chantier</p>
                    </div>
                    
                    <div class="service-item-card animate-on-scroll">
                        <div class="card-icon">✅</div>
                        <h3>Conformité Réglementaire</h3>
                        <p>Vérification du respect des normes et réglementations en vigueur</p>
                    </div>
                </div>
                
                <div class="service-cta">
                    <a href="contact.php?service=etudes" class="btn-service">
                        <span class="btn-icon">📐</span>
                        Demander une étude pour votre projet
                    </a>
                </div>
            </div>
            
            <div class="service-image">
                <img src="images/photos/etude-plan.jpg" alt="Études & Conception">
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section">
    <div class="container">
        <div class="service-header">
            <h2>Questions Fréquentes</h2>
            <p>Trouvez rapidement des réponses à vos questions</p>
        </div>
        
        <div class="faq-container">
            <div class="faq-item animate-on-scroll">
                <div class="faq-question">
                    Quels sont vos délais de réalisation ?
                    <span>▼</span>
                </div>
                <div class="faq-answer">
                    Nos délais varient selon la complexité du projet. Pour un projet standard, comptez 2-4 semaines pour les études techniques et 1-3 mois pour la réalisation. Nous fournissons toujours un planning détaillé lors du devis avec des jalons précis. Pour les urgences, nous avons des équipes dédiées pouvant intervenir sous 24h.
                </div>
            </div>
            
            <div class="faq-item animate-on-scroll">
                <div class="faq-question">
                    Travaillez-vous sur tout le territoire camerounais ?
                    <span>▼</span>
                </div>
                <div class="faq-answer">
                    Oui, nous intervenons dans tout le Cameroun. Nos équipes sont mobiles et nous avons développé un réseau de partenaires locaux pour garantir une intervention efficace partout dans le pays. Nous maîtrisons les particularités régionales et adaptons nos solutions en conséquence.
                </div>
            </div>
            
            <div class="faq-item animate-on-scroll">
                <div class="faq-question">
                    Proposez-vous des services de maintenance ?
                    <span>▼</span>
                </div>
                <div class="faq-answer">
                    Absolument. Nous proposons des contrats de maintenance préventive et curative pour tous nos systèmes installés. Nos techniciens qualifiés effectuent des visites régulières et sont disponibles 24h/24 pour les urgences. Nous garantissons ainsi la longévité et les performances optimales de vos installations.
                </div>
            </div>
            
            <div class="faq-item animate-on-scroll">
                <div class="faq-question">
                    Quelles certifications possédez-vous ?
                    <span>▼</span>
                </div>
                <div class="faq-answer">
                    Nos équipes disposent des certifications techniques requises. Nous respectons les normes camerounaises et internationales en vigueur. Tous nos matériaux et équipements sont certifiés et répondent aux standards de sécurité les plus stricts.
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animation au scroll - version permanente
    const animateOnScroll = () => {
        const elements = document.querySelectorAll('.animate-on-scroll');
        
        elements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;
            
            if (elementTop < window.innerHeight - elementVisible) {
                if (!element.classList.contains('animated')) {
                    element.classList.add('animated');
                    
                    // Animation en cascade pour les cartes de domaine à l'intérieur
                    const domaineCards = element.querySelectorAll('.domaine-card.animate-on-scroll');
                    domaineCards.forEach((card, index) => {
                        if (!card.classList.contains('animated')) {
                            setTimeout(() => {
                                card.classList.add('animated');
                            }, index * 100);
                        }
                    });
                    
                    // Animation en cascade pour les cartes de service à l'intérieur
                    const serviceCards = element.querySelectorAll('.service-item-card.animate-on-scroll');
                    serviceCards.forEach((card, index) => {
                        if (!card.classList.contains('animated')) {
                            setTimeout(() => {
                                card.classList.add('animated');
                            }, index * 100);
                        }
                    });
                    
                    // Animation en cascade pour les features à l'intérieur
                    const serviceFeatures = element.querySelectorAll('.service-features li.animate-on-scroll');
                    serviceFeatures.forEach((feature, index) => {
                        if (!feature.classList.contains('animated')) {
                            setTimeout(() => {
                                feature.classList.add('animated');
                            }, index * 100);
                        }
                    });
                    
                    // Animation pour les sections de service
                    if (element.classList.contains('service-detail-section')) {
                        const serviceContent = element.querySelector('.service-content');
                        if (serviceContent && !serviceContent.classList.contains('animated')) {
                            setTimeout(() => {
                                serviceContent.classList.add('animated');
                            }, 300);
                        }
                    }
                }
            }
        });
        
        // Animation de la bannière
        const banner = document.querySelector('.service-banner');
        if (banner && !banner.classList.contains('animated')) {
            const bannerTop = banner.getBoundingClientRect().top;
            if (bannerTop < window.innerHeight - 100) {
                banner.classList.add('animated');
            }
        }
        
        // Animation des FAQ items
        const faqItems = document.querySelectorAll('.faq-item.animate-on-scroll');
        faqItems.forEach((item, index) => {
            const itemTop = item.getBoundingClientRect().top;
            if (itemTop < window.innerHeight - 100 && !item.classList.contains('animated')) {
                setTimeout(() => {
                    item.classList.add('animated');
                }, index * 150);
            }
        });
        
        // Animation des cartes de domaine
        const domaineCards = document.querySelectorAll('.domaine-card.animate-on-scroll');
        domaineCards.forEach((card, index) => {
            const cardTop = card.getBoundingClientRect().top;
            if (cardTop < window.innerHeight - 100 && !card.classList.contains('animated')) {
                setTimeout(() => {
                    card.classList.add('animated');
                }, index * 100);
            }
        });
    };

    // Initialiser l'animation
    window.addEventListener('scroll', animateOnScroll);
    animateOnScroll(); // Exécuter une première fois au chargement

    // Navigation active - inclure la section domaines
    const serviceLinks = document.querySelectorAll('.service-nav a');
    const sections = document.querySelectorAll('.service-detail-section, .domaines-section');
    
    function updateActiveNav() {
        let currentSection = '';
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop - 200;
            const sectionHeight = section.clientHeight;
            if (window.scrollY >= sectionTop && window.scrollY < sectionTop + sectionHeight) {
                currentSection = section.id;
            }
        });
        
        serviceLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href').substring(1) === currentSection) {
                link.classList.add('active');
                
                // Animation de l'icône
                const icon = link.querySelector('.nav-icon');
                if (icon) {
                    icon.style.transform = 'rotate(360deg)';
                    setTimeout(() => {
                        icon.style.transform = 'rotate(0deg)';
                    }, 300);
                }
            }
        });
    }
    
    window.addEventListener('scroll', updateActiveNav);
    updateActiveNav(); // Initialiser au chargement

    // FAQ Toggle avec animations
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const faqItem = this.parentElement;
            const isActive = faqItem.classList.contains('active');
            
            // Fermer tous les autres items FAQ
            document.querySelectorAll('.faq-item').forEach(item => {
                if (item !== faqItem) {
                    item.classList.remove('active');
                }
            });
            
            // Basculer l'état actuel
            faqItem.classList.toggle('active', !isActive);
            
            // Animation de l'icône
            const icon = this.querySelector('span');
            if (faqItem.classList.contains('active')) {
                icon.style.transform = 'rotate(180deg)';
                icon.style.background = 'var(--primary)';
                icon.style.color = 'white';
            } else {
                icon.style.transform = 'rotate(0deg)';
                icon.style.background = 'rgba(0, 86, 179, 0.1)';
                icon.style.color = 'var(--primary)';
            }
        });
    });

    // Animation des cartes de service au survol
    const serviceCards = document.querySelectorAll('.service-item-card');
    serviceCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            const icon = this.querySelector('.card-icon');
            if (icon) {
                icon.style.animation = 'pulse 0.5s ease';
                setTimeout(() => {
                    icon.style.animation = 'float 3s ease-in-out infinite';
                }, 500);
            }
        });
    });

    // Animation des cartes de domaine au survol
    const domaineCards = document.querySelectorAll('.domaine-card');
    domaineCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            const icon = this.querySelector('.domaine-icon');
            if (icon) {
                icon.style.animation = 'pulse 0.5s ease';
                setTimeout(() => {
                    icon.style.animation = 'none';
                }, 500);
            }
        });
    });

    // Smooth scroll pour la navigation interne
    serviceLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 100,
                    behavior: 'smooth'
                });
                
                // Animation du lien cliqué
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 200);
            }
        });
    });

    // Initialiser toutes les animations au chargement
    setTimeout(() => {
        // Animer la bannière immédiatement
        const banner = document.querySelector('.service-banner');
        if (banner) {
            banner.classList.add('animated');
        }
        
        // Animer les sections visibles au chargement
        animateOnScroll();
    }, 100);

    // Gestion du responsive
    function handleResponsive() {
        const isMobile = window.innerWidth <= 768;
        const serviceNav = document.querySelector('.service-nav ul');
        
        if (isMobile) {
            if (serviceNav && !serviceNav.classList.contains('mobile-scroll')) {
                serviceNav.classList.add('mobile-scroll');
            }
        } else {
            if (serviceNav && serviceNav.classList.contains('mobile-scroll')) {
                serviceNav.classList.remove('mobile-scroll');
            }
        }
    }

    window.addEventListener('resize', handleResponsive);
    window.addEventListener('load', handleResponsive);
});

// Observer pour les animations une fois pour toutes
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const element = entry.target;
            if (!element.classList.contains('animated')) {
                element.classList.add('animated');
                
                // Animation en cascade pour les éléments enfants
                const childElements = element.querySelectorAll('.animate-on-scroll');
                childElements.forEach((child, index) => {
                    if (!child.classList.contains('animated')) {
                        setTimeout(() => {
                            child.classList.add('animated');
                        }, index * 100);
                    }
                });
            }
        }
    });
}, observerOptions);

// Observer tous les éléments avec animate-on-scroll
document.querySelectorAll('.animate-on-scroll').forEach(element => {
    observer.observe(element);
});
</script>

<?php include 'includes/footer.php'; ?>