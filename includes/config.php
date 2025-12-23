<?php
/**
 * Configuration de TRACONE SARL
 * Fichier de paramétrage du site
 */

// ==================== CONFIGURATION GÉNÉRALE ====================
define('SITE_NAME', 'TRACONE SARL');
define('SITE_TAGLINE', 'Solutions Innovatrices & Réalisations Fiables');
define('SITE_URL', 'https://www.tracone-cameroun.com');
define('CURRENT_YEAR', date('Y'));

// ==================== INFORMATIONS ENTREPRISE ====================
$company_info = [
    'name' => 'TRACONE SARL',
    'slogan' => 'Votre partenaire expert en Génie Civil, Électrique et Mécanique au Cameroun',
    'address' => 'Bata Nlongkak, Yaoundé, Cameroun',
    'phones' => [
        '676 579 349',
        '699 444 219'
    ],
    'email' => 'traconesarl@gmail.com',
    'work_hours' => 'Lun - Ven: 8h00 - 18h00',
    'emergency' => true
];

// ==================== RÉSEAUX SOCIAUX ====================
$social_links = [
    'facebook' => '#',
    'linkedin' => '#',
    'whatsapp' => 'https://wa.me/237676579349',
    'instagram' => '#'
];

// ==================== PARAMÈTRES TECHNIQUES ====================
$site_settings = [
    'charset' => 'UTF-8',
    'language' => 'fr',
    'timezone' => 'Africa/Douala',
    'debug' => true
];

// ==================== FONCTIONS UTILITAIRES ====================
function is_current_page($page_name) {
    $current_page = basename($_SERVER['PHP_SELF']);
    return $current_page === $page_name;
}

function get_phone_url($phone) {
    $cleaned = preg_replace('/\s+/', '', $phone);
    return 'tel:+237' . $cleaned;
}

function get_email_url($email) {
    return 'mailto:' . $email;
}

// ==================== SÉCURITÉ ====================
define('IN_TRACONE_SITE', true);

// ==================== DÉBUT DE LA SESSION ====================
session_start();
?>