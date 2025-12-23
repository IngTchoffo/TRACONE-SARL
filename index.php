<?php require_once 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>

<style>
/* ===== STYLES SPÉCIFIQUES À L'ACCUEIL ===== */

/* HERO SECTION MODERNE */
.hero {
    background: linear-gradient(135deg, 
        rgba(26, 54, 93, 0.95) 0%, 
        rgba(26, 54, 93, 0.85) 100%),
        url('images/hero.jpg') center/cover no-repeat;
    color: var(--white);
    padding: 120px 0 80px;
    text-align: center;
    position: relative;
    overflow: hidden;
    min-height: 80vh;
    display: flex;
    align-items: center;
}

.hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 80%, rgba(255, 140, 0, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(0, 201, 167, 0.1) 0%, transparent 50%);
    animation: gradientShift 15s ease-in-out infinite alternate;
}

@keyframes gradientShift {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}

.floating-elements {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    pointer-events: none;
}

.floating-element {
    position: absolute;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    animation: float 20s infinite linear;
}

.floating-element:nth-child(1) {
    width: 50px;
    height: 50px;
    top: 20%;
    left: 10%;
    animation-delay: 0s;
    animation-duration: 25s;
}

.floating-element:nth-child(2) {
    width: 30px;
    height: 30px;
    top: 60%;
    left: 80%;
    animation-delay: 5s;
    animation-duration: 20s;
}

.floating-element:nth-child(3) {
    width: 40px;
    height: 40px;
    top: 80%;
    left: 20%;
    animation-delay: 10s;
    animation-duration: 30s;
}

@keyframes float {
    0% {
        transform: translateY(0) rotate(0deg);
        opacity: 0.7;
    }
    25% {
        transform: translateY(-50px) rotate(90deg);
    }
    50% {
        transform: translateY(0) rotate(180deg);
        opacity: 0.3;
    }
    75% {
        transform: translateY(50px) rotate(270deg);
    }
    100% {
        transform: translateY(0) rotate(360deg);
        opacity: 0.7;
    }
}

.hero-content {
    max-width: 900px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
    padding: 0 20px;
}

.hero h1 {
    font-size: clamp(2rem, 4vw, 3.5rem);
    margin-bottom: 20px;
    line-height: 1.2;
    font-weight: 700;
    animation: fadeInUp 1s ease-out 0.3s both;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.hero-subtitle {
    font-size: clamp(1rem, 2vw, 1.3rem);
    margin-bottom: 30px;
    opacity: 0.9;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
    animation: fadeInUp 1s ease-out 0.5s both;
}

.hero-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-top: 40px;
    flex-wrap: wrap;
    animation: fadeInUp 1s ease-out 0.7s both;
}

/* SERVICES PREVIEW MODERNE */
.services-preview {
    padding: 80px 0;
    background: var(--lighter);
    position: relative;
    overflow: hidden;
}

.services-preview::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 200%;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--primary), transparent);
    animation: scanLine 20s linear infinite;
}

@keyframes scanLine {
    0% {
        left: -100%;
    }
    100% {
        left: 100%;
    }
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-top: 50px;
}

.service-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(0, 0, 0, 0.05);
    position: relative;
    height: 100%;
    display: flex;
    flex-direction: column;
    transform: translateY(50px);
    opacity: 0;
}

.service-card.animated {
    opacity: 1;
    transform: translateY(0);
}

.service-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, transparent 30%, rgba(0, 86, 179, 0.03) 50%, transparent 70%);
    z-index: 1;
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.5s ease;
}

.service-card:hover::before {
    animation: shimmer 2s infinite;
}

@keyframes shimmer {
    0% {
        transform: translateX(-100%);
    }
    100% {
        transform: translateX(100%);
    }
}

.service-icon {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    width: 80px;
    height: 80px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 40px auto 25px;
    font-size: 2rem;
    position: relative;
    z-index: 1;
    box-shadow: 0 10px 25px rgba(0, 86, 179, 0.3);
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    transform-style: preserve-3d;
}

.service-card:hover .service-icon {
    transform: rotateY(180deg) scale(1.1);
    background: linear-gradient(135deg, var(--secondary), var(--secondary-dark));
    box-shadow: 0 15px 35px rgba(255, 140, 0, 0.4);
}

.service-content {
    padding: 0 25px 30px;
    text-align: center;
    flex: 1;
    display: flex;
    flex-direction: column;
    position: relative;
    z-index: 2;
}

.service-content h3 {
    color: var(--dark);
    margin-bottom: 15px;
    font-size: 1.3rem;
    font-weight: 600;
    transition: color 0.3s ease;
}

.service-card:hover .service-content h3 {
    color: var(--primary);
}

.service-content p {
    color: var(--text-light);
    margin-bottom: 20px;
    font-size: 0.95rem;
    line-height: 1.6;
    flex: 1;
}

.service-link {
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    justify-content: center;
    transition: all 0.3s ease;
    padding: 10px 0;
    margin-top: auto;
    font-size: 0.95rem;
    position: relative;
    overflow: hidden;
}

.service-link::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: -100%;
    width: 100%;
    height: 2px;
    background: var(--secondary);
    transition: left 0.3s ease;
}

.service-card:hover .service-link::after {
    left: 0;
}

.service-link:hover {
    color: var(--secondary);
    gap: 12px;
}

/* WHY CHOOSE US MODERNE */
.why-us {
    background: var(--white);
    padding: 80px 0;
    position: relative;
    overflow: hidden;
}

.why-us::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--accent), transparent);
    animation: pulseLine 3s ease-in-out infinite;
}

@keyframes pulseLine {
    0%, 100% {
        opacity: 0.5;
    }
    50% {
        opacity: 1;
    }
}

.why-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: center;
    margin-top: 40px;
}

.why-text {
    padding-right: 20px;
}

.why-text p {
    margin-bottom: 20px;
    color: var(--text);
    line-height: 1.6;
    transform: translateX(-20px);
    opacity: 0;
}

.why-text p.animated {
    transform: translateX(0);
    opacity: 1;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.stat-item {
    background: linear-gradient(135deg, var(--white), var(--lighter));
    padding: 30px;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    text-align: center;
    border: 1px solid rgba(0, 0, 0, 0.05);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
    transform: scale(0.9);
    opacity: 0;
}

.stat-item.animated {
    transform: scale(1);
    opacity: 1;
}

.stat-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, transparent, rgba(0, 86, 179, 0.05), transparent);
    transform: translateX(-100%);
}

.stat-item:hover::before {
    animation: slideShine 1.5s ease;
}

@keyframes slideShine {
    0% {
        transform: translateX(-100%);
    }
    100% {
        transform: translateX(100%);
    }
}

.stat-item:hover {
    transform: translateY(-10px) scale(1.05);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    border-color: var(--primary);
}

.stat-number {
    font-size: 3rem;
    font-weight: 700;
    color: var(--primary);
    display: block;
    margin-bottom: 10px;
    line-height: 1;
    font-feature-settings: "tnum";
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
}

.stat-label {
    color: var(--dark);
    font-weight: 600;
    font-size: 1rem;
    display: block;
    margin-bottom: 10px;
    position: relative;
}

.stat-label::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 50%;
    transform: translateX(-50%);
    width: 30px;
    height: 2px;
    background: var(--secondary);
    transition: width 0.3s ease;
}

.stat-item:hover .stat-label::after {
    width: 50px;
}

.stat-description {
    color: var(--text-light);
    font-size: 0.9rem;
    line-height: 1.4;
    transition: color 0.3s ease;
}

.stat-item:hover .stat-description {
    color: var(--dark);
}

/* PROJECTS PREVIEW MODERNE */
.projects-preview {
    padding: 80px 0;
    background: var(--lighter);
    position: relative;
}

.projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
    margin-top: 50px;
}

.project-card {
    position: relative;
    border-radius: var(--radius-lg);
    overflow: hidden;
    aspect-ratio: 4/3;
    background: var(--dark);
    transform: perspective(1000px) rotateX(5deg);
    transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    opacity: 0;
}

.project-card.animated {
    opacity: 1;
    transform: perspective(1000px) rotateX(0);
}

.project-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, transparent 40%, rgba(255, 255, 255, 0.1) 50%, transparent 60%);
    transform: translateX(-100%);
    transition: transform 0.6s ease;
    z-index: 2;
}

.project-card:hover::before {
    transform: translateX(100%);
}

.project-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    filter: brightness(0.9);
}

.project-card:hover img {
    transform: scale(1.1) rotate(1deg);
    filter: brightness(1);
}

.project-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, 
        rgba(0, 0, 0, 0.95) 0%, 
        rgba(0, 0, 0, 0.8) 50%, 
        transparent 100%);
    color: white;
    padding: 25px;
    transform: translateY(20px);
    opacity: 0;
    transition: all 0.5s ease;
    z-index: 3;
}

.project-card:hover .project-overlay {
    transform: translateY(0);
    opacity: 1;
}

.project-category {
    background: var(--secondary);
    color: white;
    padding: 8px 20px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    display: inline-block;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transform: translateY(-10px);
    opacity: 0;
    transition: all 0.4s ease 0.1s;
}

.project-card:hover .project-category {
    transform: translateY(0);
    opacity: 1;
}

.project-overlay h4 {
    font-size: 1.4rem;
    margin-bottom: 8px;
    font-weight: 700;
    transform: translateY(10px);
    opacity: 0;
    transition: all 0.4s ease 0.2s;
}

.project-card:hover .project-overlay h4 {
    transform: translateY(0);
    opacity: 1;
}

.project-overlay p {
    opacity: 0.9;
    font-size: 0.95rem;
    transform: translateY(10px);
    opacity: 0;
    transition: all 0.4s ease 0.3s;
}

.project-card:hover .project-overlay p {
    transform: translateY(0);
    opacity: 1;
}

/* TESTIMONIALS MODERNE */
.testimonials {
    background: linear-gradient(135deg, var(--dark), var(--darker));
    color: white;
    padding: 80px 0;
    position: relative;
    overflow: hidden;
}

.testimonials::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 140, 0, 0.1) 0%, transparent 70%);
    animation: rotate 20s linear infinite;
}

@keyframes rotate {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

.testimonials-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
    margin-top: 50px;
    position: relative;
    z-index: 2;
}

.testimonial-item {
    background: rgba(255, 255, 255, 0.08);
    padding: 35px;
    border-radius: var(--radius-lg);
    border: 1px solid rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    position: relative;
    display: flex;
    flex-direction: column;
    transform: translateY(30px) scale(0.95);
    opacity: 0;
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.testimonial-item.animated {
    transform: translateY(0) scale(1);
    opacity: 1;
}

.testimonial-item:hover {
    transform: translateY(-10px) scale(1.02);
    background: rgba(255, 255, 255, 0.12);
    border-color: var(--secondary);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}

.testimonial-header {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.client-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--secondary);
    flex-shrink: 0;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.testimonial-item:hover .client-avatar {
    transform: scale(1.1) rotate(5deg);
    border-color: var(--accent);
    box-shadow: 0 10px 20px rgba(255, 140, 0, 0.3);
}

.client-info h4 {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 5px;
    color: var(--secondary);
    transition: color 0.3s ease;
}

.testimonial-item:hover .client-info h4 {
    color: var(--accent);
}

.client-position {
    font-size: 0.95rem;
    opacity: 0.8;
    transition: opacity 0.3s ease;
}

.testimonial-item:hover .client-position {
    opacity: 1;
}

.client-quote {
    font-style: italic;
    font-size: 1.05rem;
    margin-bottom: 20px;
    line-height: 1.7;
    position: relative;
    z-index: 1;
    flex: 1;
    padding-left: 20px;
    border-left: 3px solid var(--secondary);
    transition: all 0.3s ease;
}

.testimonial-item:hover .client-quote {
    border-left-color: var(--accent);
    padding-left: 25px;
}

.quote-icon {
    font-size: 3rem;
    color: rgba(255, 255, 255, 0.1);
    margin-bottom: 20px;
    display: block;
    line-height: 1;
}

/* CTA SECTION MODERNE */
.cta-section {
    background: linear-gradient(135deg, 
        var(--primary) 0%, 
        var(--primary-dark) 50%, 
        var(--dark) 100%);
    color: white;
    padding: 80px 0;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.cta-section::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: 
        radial-gradient(circle at 30% 30%, rgba(255, 140, 0, 0.2) 0%, transparent 50%),
        radial-gradient(circle at 70% 70%, rgba(0, 201, 167, 0.2) 0%, transparent 50%);
    animation: rotate 30s linear infinite;
}

.cta-content {
    position: relative;
    z-index: 2;
    max-width: 800px;
    margin: 0 auto;
    transform: translateY(30px);
    opacity: 0;
}

.cta-content.animated {
    transform: translateY(0);
    opacity: 1;
}

.cta-content h2 {
    font-size: clamp(2rem, 3vw, 3rem);
    margin-bottom: 25px;
    font-weight: 700;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    animation: textGlow 3s ease-in-out infinite alternate;
}

@keyframes textGlow {
    0% {
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }
    100% {
        text-shadow: 0 4px 30px rgba(255, 255, 255, 0.2), 0 0 20px rgba(255, 140, 0, 0.4);
    }
}

.cta-content p {
    font-size: clamp(1.1rem, 1.5vw, 1.3rem);
    margin-bottom: 35px;
    opacity: 0.9;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
    transform: translateY(10px);
    opacity: 0;
    transition: all 0.6s ease 0.3s;
}

.cta-content.animated p {
    transform: translateY(0);
    opacity: 0.9;
}

.cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
    transform: translateY(20px);
    opacity: 0;
    transition: all 0.6s ease 0.5s;
}

.cta-content.animated .cta-buttons {
    transform: translateY(0);
    opacity: 1;
}

/* ANIMATIONS DE BASE */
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

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInLeft {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fadeInRight {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* BOUTONS GÉNÉRAUX */
.btn {
    padding: 16px 35px;
    border-radius: var(--radius);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 2px solid transparent;
    font-size: 1rem;
    cursor: pointer;
    gap: 10px;
    min-width: 180px;
    text-align: center;
    position: relative;
    overflow: hidden;
    z-index: 1;
}

.btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
    z-index: -1;
}

.btn:hover::before {
    left: 100%;
}

.btn-primary {
    background: linear-gradient(135deg, var(--secondary), #ff6b00);
    color: white;
    box-shadow: 0 8px 25px rgba(255, 140, 0, 0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #ff6b00, #ff5500);
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 15px 35px rgba(255, 140, 0, 0.4);
}

.btn-secondary {
    background: transparent;
    color: white;
    border-color: rgba(255, 255, 255, 0.4);
    backdrop-filter: blur(10px);
}

.btn-secondary:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: white;
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(255, 255, 255, 0.2);
}

/* SECTION TITLE */
.section-title {
    text-align: center;
    margin-bottom: 50px;
    position: relative;
    transform: translateY(30px);
    opacity: 0;
}

.section-title.animated {
    transform: translateY(0);
    opacity: 1;
}

.section-title h2 {
    font-size: clamp(2rem, 3vw, 2.8rem);
    color: var(--dark);
    margin-bottom: 20px;
    position: relative;
    display: inline-block;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.section-title h2::after {
    content: '';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    border-radius: 2px;
    animation: linePulse 2s ease-in-out infinite;
}

@keyframes linePulse {
    0%, 100% {
        width: 80px;
    }
    50% {
        width: 100px;
    }
}

.section-title p {
    color: var(--text-light);
    font-size: clamp(1rem, 1.5vw, 1.2rem);
    max-width: 600px;
    margin: 25px auto 0;
    line-height: 1.6;
}

.testimonials .section-title h2 {
    color: white;
}

.testimonials .section-title p {
    color: rgba(255, 255, 255, 0.9);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 1200px) {
    .testimonials-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 992px) {
    .why-content {
        gap: 40px;
    }
    
    .testimonials-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .hero {
        padding: 100px 0 60px;
        min-height: 70vh;
    }
    
    .floating-element {
        display: none;
    }
    
    .services-grid,
    .projects-grid {
        grid-template-columns: 1fr;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .why-content {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .why-text {
        padding-right: 0;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .testimonials-grid {
        grid-template-columns: 1fr;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .testimonial-header {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .client-info {
        text-align: center;
    }
    
    .hero-buttons,
    .cta-buttons {
        flex-direction: column;
        align-items: center;
        width: 100%;
        max-width: 300px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .btn {
        width: 100%;
        max-width: 300px;
        padding: 18px 30px;
    }
}

@media (max-width: 480px) {
    .hero h1 {
        font-size: 1.8rem;
    }
    
    .hero-subtitle {
        font-size: 1rem;
        margin-bottom: 25px;
    }
    
    .services-preview,
    .why-us,
    .projects-preview,
    .testimonials,
    .cta-section {
        padding: 60px 0;
    }
    
    .service-icon {
        width: 70px;
        height: 70px;
        margin: 30px auto 20px;
        font-size: 1.8rem;
    }
    
    .service-content h3 {
        font-size: 1.2rem;
    }
    
    .service-content p {
        font-size: 0.9rem;
    }
    
    .stat-number {
        font-size: 2.5rem;
    }
    
    .stat-label {
        font-size: 0.95rem;
    }
    
    .section-title h2 {
        font-size: 1.8rem;
    }
    
    .section-title p {
        font-size: 0.95rem;
    }
    
    .testimonial-item {
        padding: 25px 20px;
    }
    
    .client-avatar {
        width: 70px;
        height: 70px;
    }
    
    .client-info h4 {
        font-size: 1.2rem;
    }
    
    .client-quote {
        font-size: 1rem;
    }
    
    .section-title h2::after {
        animation: none;
        width: 60px;
    }
}

@media (max-width: 360px) {
    .hero h1 {
        font-size: 1.6rem;
    }
    
    .hero-subtitle {
        font-size: 0.9rem;
    }
    
    .btn {
        padding: 16px 25px;
        font-size: 0.95rem;
        min-width: 150px;
    }
    
    .stat-item {
        padding: 20px 15px;
    }
}
</style>

<!-- HERO SECTION -->
<section class="hero">
    <div class="floating-elements">
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
    </div>
    
    <div class="container">
        <div class="hero-content">
            <h1>Votre Partenaire Expert en Ingénierie au Cameroun</h1>
            <p class="hero-subtitle">Solutions Innovatrices en Génie Civil, Électrique & Mécanique. Depuis Yaoundé, nous bâtissons l'avenir avec excellence et innovation.</p>
            <div class="hero-buttons">
                <a href="contact.php" class="btn btn-primary">
                    <span>📋</span>
                    Demander un Devis Gratuit
                </a>
                <a href="realisations.php" class="btn btn-secondary">
                    <span>👁️</span>
                    Voir Nos Réalisations
                </a>
            </div>
        </div>
    </div>
</section>

<!-- SERVICES PREVIEW -->
<section class="services-preview">
    <div class="container">
        <div class="section-title">
            <h2>Nos Expertises Intégrées</h2>
            <p>Une approche globale pour vos projets les plus ambitieux</p>
        </div>
        
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">🏗️</div>
                <div class="service-content">
                    <h3>Génie Civil & BTP</h3>
                    <p>Construction durable, fondations solides et infrastructures fiables pour le Cameroun de demain.</p>
                    <a href="services.php#civil" class="service-link">
                        Découvrir nos services
                        <span>→</span>
                    </a>
                </div>
            </div>
            
            <div class="service-card">
                <div class="service-icon">⚡</div>
                <div class="service-content">
                    <h3>Génie Électrique</h3>
                    <p>Solutions énergétiques complètes : électricité CFO/CFA, énergies renouvelables et automatismes.</p>
                    <a href="services.php#electrique" class="service-link">
                        Découvrir nos services
                        <span>→</span>
                    </a>
                </div>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🔧</div>
                <div class="service-content">
                    <h3>Génie Mécanique & HVAC</h3>
                    <p>Installation et maintenance de systèmes de climatisation, plomberie et équipements mécaniques.</p>
                    <a href="services.php#mecanique" class="service-link">
                        Découvrir nos services
                        <span>→</span>
                    </a>
                </div>
            </div>
            
            <div class="service-card">
                <div class="service-icon">📐</div>
                <div class="service-content">
                    <h3>Études & Conception</h3>
                    <p>De l'étude de faisabilité à la supervision technique, nous assurons la réussite de vos projets.</p>
                    <a href="services.php#etudes" class="service-link">
                        Découvrir nos services
                        <span>→</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="why-us">
    <div class="container">
        <div class="section-title">
            <h2>Pourquoi Choisir TRACONE ?</h2>
            <p>L'excellence n'est pas un acte, c'est une habitude</p>
        </div>
        
        <div class="why-content">
            <div class="why-text">
                <p>Depuis notre création, nous nous engageons à fournir des solutions d'ingénierie de qualité supérieure qui répondent aux défis spécifiques du marché camerounais.</p>
                <p>Notre approche combine expertise technique, innovation et respect des délais pour garantir la réussite de chaque projet.</p>
                <p>Nous investissons continuellement dans la formation de nos équipes et l'innovation technologique pour rester à la pointe de notre secteur.</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number" data-count="100">100</span>
                    <span class="stat-label">Satisfaction Client</span>
                    <span class="stat-description">Clients satisfaits par notre qualité de service</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" data-count="150">150</span>
                    <span class="stat-label">Projets Réalisés</span>
                    <span class="stat-description">Projets menés à terme avec succès</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" data-count="24">24</span>
                    <span class="stat-label">Support 24/7</span>
                    <span class="stat-description">Disponible pour les urgences techniques</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" data-count="98">98</span>
                    <span class="stat-label">Délais Respectés</span>
                    <span class="stat-description">Projets livrés dans les délais convenus</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PROJECTS PREVIEW -->
<section class="projects-preview">
    <div class="container">
        <div class="section-title">
            <h2>Nos Réalisations Récentes</h2>
            <p>Découvrez la qualité de notre savoir-faire sur le terrain</p>
        </div>
        
        <div class="projects-grid">
            <div class="project-card">
                <img src="images/photos/chantier-1.jpg" alt="Chantier Génie Civil">
                <div class="project-overlay">
                    <span class="project-category">Génie Civil</span>
                    <h4>Construction Bâtiment Industriel</h4>
                    <p>Yaoundé, 2024 • 2000m²</p>
                </div>
            </div>
            
            <div class="project-card">
                <img src="images/photos/installation-electrique.jpg" alt="Installation Électrique">
                <div class="project-overlay">
                    <span class="project-category">Génie Électrique</span>
                    <h4>Électricité CFA Complexe</h4>
                    <p>Douala, 2024 • Centre Commercial</p>
                </div>
            </div>
            
            <div class="project-card">
                <img src="images/photos/hvac-installation.jpg" alt="Installation HVAC">
                <div class="project-overlay">
                    <span class="project-category">Génie Mécanique</span>
                    <h4>Système HVAC Commercial</h4>
                    <p>Yaoundé, 2023 • 5000m²</p>
                </div>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 40px;">
            <a href="realisations.php" class="btn btn-primary">
                <span>📁</span>
                Voir Toutes Nos Réalisations
            </a>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials">
    <div class="container">
        <div class="section-title">
            <h2>Ce Que Disent Nos Clients</h2>
            <p>La confiance de nos partenaires fait notre fierté</p>
        </div>
        
        <div class="testimonials-grid">
            <!-- Témoignage 1 -->
            <div class="testimonial-item">
                <div class="testimonial-header">
                    <img src="images/photos/client-1.jpg" alt="Jean-Pierre M." class="client-avatar">
                    <div class="client-info">
                        <h4>Jean-Pierre M.</h4>
                        <div class="client-position">Promoteur Immobilier • Yaoundé</div>
                    </div>
                </div>
                <div class="quote-icon">"</div>
                <p class="client-quote">"TRACONE a transformé notre projet complexe en une réalité tangible. Leur professionnalisme et leur respect des délais sont remarquables à Yaoundé. Leur équipe était réactive et compétente à chaque étape."</p>
            </div>
            
            <!-- Témoignage 2 -->
            <div class="testimonial-item">
                <div class="testimonial-header">
                    <img src="images/photos/client-2.jpg" alt="Sarah A." class="client-avatar">
                    <div class="client-info">
                        <h4>Sarah A.</h4>
                        <div class="client-position">Directrice d'Usine • Douala</div>
                    </div>
                </div>
                <div class="quote-icon">"</div>
                <p class="client-quote">"Une équipe réactive et compétente. Notre installation électrique industrielle a été réalisée dans les temps avec une qualité exceptionnelle. Le suivi post-installation est également exemplaire."</p>
            </div>
            
            <!-- Témoignage 3 -->
            <div class="testimonial-item">
                <div class="testimonial-header">
                    <img src="images/photos/client-3.jpg" alt="Kévin D." class="client-avatar">
                    <div class="client-info">
                        <h4>Kévin D.</h4>
                        <div class="client-position">Gérant de Complexe Commercial</div>
                    </div>
                </div>
                <div class="quote-icon">"</div>
                <p class="client-quote">"Le système HVAC installé par TRACONE fonctionne parfaitement depuis 2 ans. Un service après-vente irréprochable. Ils interviennent rapidement pour la maintenance préventive."</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Prêt à Transformer Votre Projet ?</h2>
            <p>Notre équipe d'experts est à votre écoute pour étudier votre projet et vous proposer la solution adaptée.</p>
            <div class="cta-buttons">
                <a href="contact.php" class="btn btn-primary">
                    <span>📞</span>
                    Contactez-Nous Maintenant
                </a>
                <a href="tel:+237676579349" class="btn btn-secondary">
                    <span>📱</span>
                    Appelez-Nous Directement
                </a>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Observer pour animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
                
                // Animation spécifique pour les statistiques
                if (entry.target.classList.contains('stat-item')) {
                    const statNumber = entry.target.querySelector('.stat-number');
                    if (statNumber) {
                        animateCounter(statNumber);
                    }
                }
                
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observer tous les éléments animables
    const animatedElements = document.querySelectorAll(
        '.section-title, .service-card, .stat-item, .project-card, .testimonial-item, .cta-content'
    );
    
    animatedElements.forEach(element => {
        observer.observe(element);
    });

    // Observer les paragraphes dans why-text
    const whyTextParagraphs = document.querySelectorAll('.why-text p');
    whyTextParagraphs.forEach((paragraph, index) => {
        paragraph.style.transition = `all 0.6s ease ${index * 0.2}s`;
        observer.observe(paragraph);
    });

    // Animation des compteurs
    function animateCounter(element) {
        const target = parseInt(element.getAttribute('data-count'));
        const current = parseInt(element.textContent);
        
        if (current >= target) return;
        
        let start = 0;
        const increment = target / 30;
        const duration = 1500;
        const stepTime = Math.floor(duration / (target / increment));
        
        const timer = setInterval(() => {
            start += increment;
            if (start >= target) {
                element.textContent = target;
                clearInterval(timer);
                
                // Effet de rebond
                element.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    element.style.transition = 'transform 0.3s ease';
                    element.style.transform = 'scale(1)';
                }, 100);
            } else {
                element.textContent = Math.floor(start);
            }
        }, stepTime);
    }

    // Animation au survol des cartes de service
    const serviceCards = document.querySelectorAll('.service-card');
    serviceCards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-15px) scale(1.02)';
            card.style.boxShadow = '0 25px 50px rgba(0, 0, 0, 0.15)';
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translateY(0) scale(1)';
            card.style.boxShadow = 'var(--shadow)';
        });
    });

    // Animation des statistiques au survol
    const statItems = document.querySelectorAll('.stat-item');
    statItems.forEach(item => {
        item.addEventListener('mouseenter', () => {
            item.style.zIndex = '10';
        });
        
        item.addEventListener('mouseleave', () => {
            item.style.zIndex = '1';
        });
    });

    // Animation des avis au survol
    const testimonialItems = document.querySelectorAll('.testimonial-item');
    testimonialItems.forEach(item => {
        item.addEventListener('mouseenter', (e) => {
            const rect = item.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            item.style.setProperty('--mouse-x', `${x}px`);
            item.style.setProperty('--mouse-y', `${y}px`);
        });
    });

    // Effet de parallaxe léger sur le hero
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const hero = document.querySelector('.hero');
        if (hero) {
            hero.style.backgroundPositionY = `${scrolled * 0.5}px`;
        }
        
        // Animation des éléments au défilement
        animatedElements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;
            
            if (elementTop < window.innerHeight - elementVisible && !element.classList.contains('animated')) {
                element.classList.add('animated');
            }
        });
    });

    // Animation initiale
    setTimeout(() => {
        document.querySelectorAll('.section-title').forEach(title => {
            title.classList.add('animated');
        });
    }, 500);

    // Animation en cascade des cartes de service
    setTimeout(() => {
        document.querySelectorAll('.service-card').forEach((card, index) => {
            setTimeout(() => {
                card.classList.add('animated');
            }, index * 200);
        });
    }, 800);

    // Animation des projets
    setTimeout(() => {
        document.querySelectorAll('.project-card').forEach((card, index) => {
            setTimeout(() => {
                card.classList.add('animated');
            }, index * 200);
        });
    }, 1200);

    // Animation des témoignages
    setTimeout(() => {
        document.querySelectorAll('.testimonial-item').forEach((item, index) => {
            setTimeout(() => {
                item.classList.add('animated');
            }, index * 200);
        });
    }, 1600);

    // Animation du CTA
    setTimeout(() => {
        document.querySelector('.cta-content')?.classList.add('animated');
    }, 2000);
});

// Gestion du responsive
function handleResponsive() {
    // Ajustements spécifiques si nécessaire
}

window.addEventListener('resize', handleResponsive);
window.addEventListener('load', handleResponsive);

// Effet de particules pour le hero (optionnel)
document.addEventListener('DOMContentLoaded', function() {
    const hero = document.querySelector('.hero');
    if (hero && window.innerWidth > 768) {
        const particlesContainer = document.createElement('div');
        particlesContainer.className = 'particles-container';
        particlesContainer.style.cssText = `
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        `;
        
        hero.appendChild(particlesContainer);
        
        // Créer quelques particules
        for (let i = 0; i < 15; i++) {
            const particle = document.createElement('div');
            particle.style.cssText = `
                position: absolute;
                width: ${Math.random() * 4 + 1}px;
                height: ${Math.random() * 4 + 1}px;
                background: rgba(255, 255, 255, ${Math.random() * 0.3 + 0.1});
                border-radius: 50%;
                animation: floatParticle ${Math.random() * 20 + 10}s linear infinite;
                animation-delay: ${Math.random() * 5}s;
            `;
            
            particle.style.left = `${Math.random() * 100}%`;
            particle.style.top = `${Math.random() * 100}%`;
            
            const style = document.createElement('style');
            style.textContent = `
                @keyframes floatParticle {
                    0% {
                        transform: translate(0, 0) rotate(0deg);
                    }
                    25% {
                        transform: translate(${Math.random() * 100 - 50}px, ${Math.random() * 100 - 50}px) rotate(90deg);
                    }
                    50% {
                        transform: translate(${Math.random() * 100 - 50}px, ${Math.random() * 100 - 50}px) rotate(180deg);
                    }
                    75% {
                        transform: translate(${Math.random() * 100 - 50}px, ${Math.random() * 100 - 50}px) rotate(270deg);
                    }
                    100% {
                        transform: translate(0, 0) rotate(360deg);
                    }
                }
            `;
            
            document.head.appendChild(style);
            particlesContainer.appendChild(particle);
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>