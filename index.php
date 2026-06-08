<?php
// CONFIGURATION SPÉCIFIQUE PORKBUN
ini_set('session.save_path', '/tmp');  // Chemin universel pour Porkbun
ini_set('session.cookie_domain', 'www.lacastilla33.com'); // ⚠️ REMPLACEZ PAR VOTRE VRAI DOMAINE
ini_set('session.cookie_secure', true); // HTTPS obligatoire
ini_set('session.cookie_httponly', true);

session_set_cookie_params([
    'lifetime' => 86400,
    'path' => '/',
    'domain' => '.votre-domaine.com', // ⚠️ REMPLACEZ ICI AUSSI
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start(); // ← UN SEUL APPEL !
?>

// ============================================================================
// CONFIGURATION
// ============================================================================

define('SITE_PASSWORD', 'castilla');          // ⚠️ CHANGEZ CE MOT DE PASSE
define('WHATSAPP_NUMBER', '33759833082');    // Votre numéro WhatsApp
define('ADMIN_PASSWORD', 'admin_panel');      // Pour l'accès admin

// Promotions disponibles
$PROMOS = ['APPLAUNCH' => 10];

// Produits
$products = [
    1 => ['name' => 'Pavé', 'image' => '1-pave.png', 'options' => ['1G', '3G', '5G', '10G'], 
          'priceMap' => ['1G' => 50, '3G' => 150, '5G' => 200, '10G' => 330], 
          'desc' => 'Produit de qualité, excellente pureté.'],
    2 => ['name' => 'La D', 'image' => '2-sprite.png', 'options' => ['1G', '2G', '3G', '10G'],
          'priceMap' => ['1G' => 30, '2G' => 50, '3G' => 130, '10G' => 210],
          'desc' => 'Très bon produit, effet express et descente toute douce.'],
    3 => ['name' => 'Kamagra', 'image' => '3-kama.jpg', 'options' => ['1 dose', 'Une boite (7 doses)'],
          'priceMap' => ['1 dose' => 10, 'Une boite (7 doses)' => 50],
          'desc' => 'Un petit plus pour vos soirées coquines, de quoi vous transformer en machine de guerre.'],
    4 => ['name' => 'X-Tase', 'image' => '4-xtaz.jpg', 'options' => ['1 gélule', '2 gélules', '5 gélules', '10 gélules'],
          'priceMap' => ['1 gélule' => 8, '2 gélules' => 15, '5 gélules' => 30, '10 gélules' => 50],
          'desc' => 'Notre petite pépite, conçue pour vous et par nous, un savant mélange de D et de 3M.'],
    5 => ['name' => 'Hollandia - RUPTURE DE STOCK', 'image' => '5-trufffes.jpg', 'options' => ['RUPTURE DE STOCK'],
          'priceMap' => ['0G' => 0],
          'desc' => 'Truffes surpuissante !!!!! 5 SUR 5 en puissance, voyage cosmique.'],
    6 => ['name' => 'Atlantis', 'image' => '5-trufffes.jpg', 'options' => ['15G'],
          'priceMap' => ['15G' => 30],
          'desc' => 'Truffes exceptionnelle !!! 4/5 vous allez partir loiiiiiin.'],
    7 => ['name' => '3M', 'image' => '6-3M.jpg', 'options' => ['1G', '3G', '5G', '10G'],
          'priceMap' => ['1G' => 15, '3G' => 40, '5G' => 80, '10G' => 100],
          'desc' => 'Une pépite, introuvable en ce moment dans le coin, dépêchez-vous stock ultra limité']
];

// Témoignages
$testimonials = [
    ['emoji' => '🔥', 'text' => '« Alors mon gars je me prends une montée du feu de dieu dans la voiture je préférerai être devant des caissons. C\'est peut-être un peu trop costaud on va pas se mentir x) pour moi qui suis tombé dedans quand j\'étais petit je vais survivre mais faudrait que tu fasses moins fort je pense parce que WOOOOW »', 'author' => '- X-Taze'],
    ['emoji' => '😁', 'text' => '« Pour info, j\'ai testé ton kamagra… ça marche de ouf 😁 »', 'author' => '- Kamagra'],
    ['emoji' => '🚀', 'text' => '« Super zipette rien à dire livraison rapide comparé à d\'autres grand canal de bdx. Vous êtes l\'un des meilleurs de bdx »', 'author' => '- Pavé'],
    ['emoji' => '🔄', 'text' => '« 3ème commande avec vous, c\'est top pour tout!! Livraison carrée, et arrangeant au possible. À l\'olive pour ma dernière commande c\'était parfait de ouf. Je vais rester fidèle »', 'author' => '- Olive']
];

// Récompenses de fidélité
$rewards = [
    1 => ['text' => '-10€ sur la prochaine commande', 'required_points' => 20],
    2 => ['text' => '-20€ sur la prochaine commande', 'required_points' => 40],
    3 => ['text' => '1G pavé ou 2G D ou 2 doses kamagra ou 5 X-TAZE ou -30€', 'required_points' => 60]
];

// ============================================================================
// FONCTIONS UTILITAIRES
// ============================================================================

function isAuthenticated() {
    return isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true;
}

function getCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Initialise le panier
function initCart() {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (!isset($_SESSION['promo_discount'])) {
        $_SESSION['promo_discount'] = 0;
    }
    if (!isset($_SESSION['active_promo'])) {
        $_SESSION['active_promo'] = '';
    }
    if (!isset($_SESSION['used_promos'])) {
        $_SESSION['used_promos'] = [];
    }
}

// Compte les articles dans le panier
function getCartCount() {
    return count($_SESSION['cart'] ?? []);
}

// Calcule le total du panier
function getCartTotal() {
    $subtotal = 0;
    foreach ($_SESSION['cart'] ?? [] as $item) {
        $subtotal += $item['price'];
    }
    
    // Frais de livraison : 10€ sauf si meet-up
    $timeSlot = $_SESSION['time_slot'] ?? '';
    $isMeetup = $timeSlot === 'Rendez-vous / Meet-up';
    $deliveryFee = $isMeetup ? 0 : 10;
    
    $discount = $_SESSION['promo_discount'] ?? 0;
    $total = $subtotal - $discount + $deliveryFee;
    
    return [
        'subtotal' => $subtotal,
        'discount' => $discount,
        'deliveryFee' => $deliveryFee,
        'total' => max(0, $total)
    ];
}

// ============================================================================
// GESTION DES ACTIONS (POST)
// ============================================================================

initCart();
$csrfToken = getCsrfToken();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifier CSRF
    if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
        die('Token CSRF invalide.');
    }

    // Authentification
    if (isset($_POST['action']) && $_POST['action'] === 'login') {
        if ($_POST['password'] === SITE_PASSWORD) {
            $_SESSION['authenticated'] = true;
            $_SESSION['show_conditions'] = true;
            $_SESSION['show_promo'] = false;
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        } else {
            $error = 'Mot de passe incorrect';
        }
    }

    // Déconnexion
    if (isset($_POST['action']) && $_POST['action'] === 'logout') {
        session_destroy();
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    // Ajouter au panier
    if (isset($_POST['action']) && $_POST['action'] === 'add_to_cart') {
        $productId = (int)($_POST['product_id'] ?? 0);
        $option = $_POST['option'] ?? '';
        if (isset($products[$productId]) && isset($products[$productId]['priceMap'][$option])) {
            $_SESSION['cart'][] = [
                'name' => $products[$productId]['name'],
                'price' => $products[$productId]['priceMap'][$option],
                'opt' => $option
            ];
            $success = 'Produit ajouté au panier !';
        }
        header('Location: ' . $_SERVER['PHP_SELF'] . '#products');
        exit;
    }

    // Vider le panier
    if (isset($_POST['action']) && $_POST['action'] === 'empty_cart') {
        $_SESSION['cart'] = [];
        $_SESSION['promo_discount'] = 0;
        $_SESSION['active_promo'] = '';
        $success = 'Panier vidé.';
        header('Location: ' . $_SERVER['PHP_SELF'] . '#products');
        exit;
    }

    // Appliquer code promo
    if (isset($_POST['action']) && $_POST['action'] === 'apply_promo') {
        $code = strtoupper($_POST['promo_code'] ?? '');
        if (in_array($code, $_SESSION['used_promos'])) {
            $error = 'Ce code a déjà été utilisé.';
        } elseif (isset($PROMOS[$code])) {
            $_SESSION['promo_discount'] = $PROMOS[$code];
            $_SESSION['active_promo'] = $code;
            $success = 'Promo appliquée : -' . $PROMOS[$code] . '€';
        } else {
            $error = 'Code invalide.';
        }
    }

    // Fermer conditions
    if (isset($_POST['action']) && $_POST['action'] === 'close_conditions') {
        $_SESSION['show_conditions'] = false;
        $_SESSION['show_promo'] = true;
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    // Fermer promo
    if (isset($_POST['action']) && $_POST['action'] === 'close_promo') {
        $_SESSION['show_promo'] = false;
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    // Confirmer commande
    if (isset($_POST['action']) && $_POST['action'] === 'confirm_order') {
        if (empty($_SESSION['cart'])) {
            $error = 'Panier vide !';
        } else {
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $timeSlot = $_POST['time_slot'] ?? '';
            $deliveryDate = $_POST['delivery_date'] ?? '';
            
            if (empty($phone)) {
                $error = 'Le numéro de téléphone est obligatoire !';
            } else {
                // Calculer le total
                $totals = getCartTotal();
                $finalAddress = ($timeSlot === 'Rendez-vous / Meet-up') ? 'MEET UP SUR BEGLES UNIQUEMENT' : $address;
                
                // Construire message WhatsApp
                $msg = "Salut Castilla ! Ma commande :\n";
                foreach ($_SESSION['cart'] as $item) {
                    $msg .= "- {$item['name']} ({$item['opt']})\n";
                }
                $msg .= "\n📍 Adresse: {$finalAddress}\n";
                $msg .= "📱 Tel: {$phone}\n";
                $msg .= "🕒 Créneau: {$timeSlot}\n";
                $msg .= "📅 Date: {$deliveryDate}\n";
                
                if ($_SESSION['active_promo'] ?? '') {
                    $msg .= "🎟️ Code: {$_SESSION['active_promo']} (-{$_SESSION['promo_discount']}€)\n";
                }
                
                if ($totals['deliveryFee'] > 0) {
                    $msg .= "🚚 Frais de livraison : +{$totals['deliveryFee']}€\n";
                }
                
                $msg .= "\n💰 TOTAL: {$totals['total']}€";
                
                // Marquer promo comme utilisée
                if ($_SESSION['active_promo'] ?? '') {
                    $_SESSION['used_promos'][] = $_SESSION['active_promo'];
                }
                
                // Ajouter des points de fidélité (1 point par euro dépensé)
                if (isset($_SESSION['loyalty_phone']) && $_SESSION['loyalty_phone'] === $phone) {
                    $_SESSION['loyalty_points'] = ($_SESSION['loyalty_points'] ?? 0) + $totals['total'];
                }
                
                // Vider panier
                $_SESSION['cart'] = [];
                $_SESSION['promo_discount'] = 0;
                $_SESSION['active_promo'] = '';
                
                // Rediriger vers WhatsApp
                header('Location: https://wa.me/' . WHATSAPP_NUMBER . '?text=' . urlencode($msg));
                exit;
            }
        }
    }

    // Vérifier fidélité
    if (isset($_POST['action']) && $_POST['action'] === 'check_loyalty') {
        $phone = trim($_POST['loyalty_phone'] ?? '');
        if (empty($phone)) {
            $error = 'Numéro de téléphone obligatoire';
        } else {
            // Initialiser ou récupérer les points (simulation sans base de données)
            $_SESSION['loyalty_phone'] = $phone;
            if (!isset($_SESSION['loyalty_points'])) {
                $_SESSION['loyalty_points'] = 0; // Nouveau client
            }
            // Ajouter des points si le client a déjà commandé (simulation)
            // En vrai, vous devriez stocker ça dans une base de données
            header('Location: ' . $_SERVER['PHP_SELF'] . '#loyalty');
            exit;
        }
    }

    // Échanger récompense
    if (isset($_POST['action']) && $_POST['action'] === 'redeem_reward') {
        $rewardId = (int)($_POST['reward_id'] ?? 0);
        if (isset($rewards[$rewardId])) {
            $requiredPoints = $rewards[$rewardId]['required_points'];
            if ((($_SESSION['loyalty_points'] ?? 0) >= $requiredPoints) && !empty($_SESSION['loyalty_phone'])) {
                // Générer un code unique
                $code = 'REWARD-' . strtoupper(substr(md5($_SESSION['loyalty_phone'] . $rewardId . time()), 0, 8));
                
                // Retirer les points
                $_SESSION['loyalty_points'] -= $requiredPoints;
                
                // Stocker le code pour affichage
                $_SESSION['redeemed_code'] = $code;
                $_SESSION['redeemed_reward_text'] = $rewards[$rewardId]['text'];
                
                $success = "Code récompense : <strong>{$code}</strong><br>Récompense : {$rewards[$rewardId]['text']}";
            } else {
                $error = 'Pas assez de points pour cette récompense.';
            }
        }
    }

    // Mettre à jour le créneau horaire (pour calculer les frais de livraison)
    if (isset($_POST['time_slot'])) {
        $_SESSION['time_slot'] = $_POST['time_slot'];
    }
}

// Initialiser les popups si authentifié
if (isAuthenticated()) {
    if (!isset($_SESSION['show_conditions'])) {
        $_SESSION['show_conditions'] = true;
        $_SESSION['show_promo'] = false;
    }
}

// ============================================================================
// RENDU HTML
// ============================================================================

$cartTotals = getCartTotal();
$cartCount = getCartCount();

?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaCastilla33 - Ton plug de qualité</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <style>
        body { background-color: #0f0a12; color: #fff; margin: 0; overflow-x: hidden; font-family: 'Inter', system-ui, sans-serif; }
        #webgl-canvas { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 0; pointer-events: none; }
        .header { background: linear-gradient(rgba(20,10,15,0.85), rgba(20,10,15,0.92)), url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&q=85&fm=jpg&crop=entropy&cs=tinysrgb&w=2070') center/cover no-repeat; border-bottom: 6px solid #ffcc33; position: relative; z-index: 10; }
        .logo { max-height: 180px; filter: drop-shadow(0 0 20px rgba(255,204,51,0.6)); }
        .carousel-wrapper { position: relative; width: 100%; padding: 30px 0; overflow: hidden; }
        .carousel-container { display: flex; gap: 24px; overflow-x: auto; scroll-behavior: smooth; padding: 20px 40px; scrollbar-width: none; -ms-overflow-style: none; }
        .carousel-container::-webkit-scrollbar { display: none; }
        .card { min-width: 270px; max-width: 270px; background: rgba(30,20,35,0.75); backdrop-filter: blur(20px); border: 1px solid rgba(255,204,51,0.25); border-radius: 28px; overflow: hidden; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .card:hover { transform: translateY(-12px) scale(1.04); border-color: #ffcc33; box-shadow: 0 25px 50px rgba(255,204,51,0.35); }
        .card img { width: 100%; height: 180px; object-fit: cover; transition: transform 0.6s ease; }
        .card:hover img { transform: scale(1.08); }
        .info-btn { background: rgba(255,204,51,0.1); border: 1px solid #ffcc33; color: #ffcc33; border-radius: 9999px; width: 100%; padding: 8px; font-weight: 600; margin-bottom: 12px; }
        .info-btn:hover { background: #ffcc33; color: #1a0f1f; }
        .add-btn { background: linear-gradient(90deg, #ffcc33, #ffd700); color: #1a0f1f; font-weight: 700; width: 100%; padding: 14px; border-radius: 9999px; }
        .add-btn:hover { transform: scale(1.06); box-shadow: 0 0 25px rgba(255,204,51,0.6); }
        .nav-btn { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(255,204,51,0.25); border: 2px solid #ffcc33; color: #ffcc33; width: 56px; height: 56px; border-radius: 50%; z-index: 100; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .nav-btn:hover { background: #ffcc33; color: #1a0f1f; }
        .btn-left { left: 20px; }
        .btn-right { right: 20px; }
        .marquee { position: absolute; top: 50%; width: 100%; overflow: hidden; white-space: nowrap; z-index: 1; opacity: 0.5; }
        .marquee-content { display: inline-block; animation: marquee 40s linear infinite; font-size: 24px; font-weight: 900; color: #ffcc33; letter-spacing: 10px; }
        @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        #testimonials-carousel .card { min-width: 240px !important; max-width: 240px !important; }
        #product-modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.95); z-index: 10000; align-items: center; justify-content: center; padding: 20px; }
        #product-modal .modal-content { background: #1a0f1f; border: 2px solid #ffcc33; border-radius: 30px; max-width: 500px; width: 100%; padding: 30px; position: relative; text-align: center; }
        #product-modal img { max-width: 100%; max-height: 300px; object-fit: contain; margin-bottom: 20px; }
        #checkout-modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 10000; align-items: center; justify-content: center; padding: 20px; }
        #checkout-modal .modal-content { background: #1e1e1e; border-radius: 30px; max-width: 600px; width: 100%; max-height: 90vh; overflow-y: auto; padding: 30px; position: relative; }
        #loyalty-modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.9); z-index: 100000; align-items: center; justify-content: center; padding: 20px; }
        .notification { position: fixed; top: 100px; left: 50%; transform: translateX(-50%); z-index: 100000; padding: 15px 30px; border-radius: 20px; font-weight: bold; }
        .notification-success { background: #25D366; color: white; }
        .notification-error { background: #ef4444; color: white; }
    </style>
</head>
<body>
    <div id="webgl-canvas"></div>

    <!-- NOTIFICATIONS -->
    <?php if ($success): ?>
    <div class="notification notification-success" id="notification">
        <?= $success ?>
        <script>setTimeout(() => document.getElementById('notification').style.display='none', 3000);</script>
    </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
    <div class="notification notification-error" id="notification">
        <?= $error ?>
        <script>setTimeout(() => document.getElementById('notification').style.display='none', 3000);</script>
    </div>
    <?php endif; ?>

    <?php if (!isAuthenticated()): ?>
    <!-- ==================================================================== -->
    <!-- PASSWORD GATE -->
    <!-- ==================================================================== -->
    <div class="fixed inset-0 bg-black/95 z-50 flex items-center justify-center">
        <div style="position: absolute; inset: 0; background-image: url('password-bg.png'); background-size: 115% 115%; background-position: 55% 38%; opacity: 0.25; z-index: -1;"></div>
        <div class="text-center max-w-md px-6">
            <img src="logo.png" alt="LaCastilla33" class="mx-auto mb-8" style="max-height: 140px;">
            <h2 class="text-3xl font-bold text-[#ffcc33] mb-6">ACCÈS RESTREINT</h2>
            <form method="POST">
                <input type="hidden" name="action" value="login">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <input type="password" name="password" placeholder="Mot de passe" 
                       class="w-full bg-zinc-900 border border-zinc-700 rounded-2xl px-6 py-4 text-lg mb-4" required>
                <button type="submit" class="w-full bg-[#ffcc33] text-black font-bold py-4 rounded-2xl text-xl">ACCÉDER AU SITE</button>
            </form>
        </div>
    </div>

    <?php else: ?>
    <!-- ==================================================================== -->
    <!-- CONTENU PRINCIPAL -->
    <!-- ==================================================================== -->

    <!-- CONDITIONS POPUP -->
    <?php if ($_SESSION['show_conditions'] ?? false): ?>
    <div class="fixed inset-0 bg-black/70 z-[99999] flex items-center justify-center p-4">
        <div class="bg-[#1a0f1f] border-2 border-[#ffcc33] rounded-3xl max-w-sm w-full max-h-[90vh] flex flex-col overflow-hidden">
            <div class="flex-1 p-8 text-center overflow-y-auto">
                <div class="text-5xl mb-6">📜</div>
                <h2 class="text-2xl font-bold text-[#ffcc33] mb-4">- CONDITIONS DE VENTE -</h2>
                <div class="text-zinc-200 text-left text-base leading-relaxed space-y-6">
                    <div>
                        <strong class="text-[#ffcc33] block mb-2">MEET-UP & LIVRAISON :</strong>
                        <ul class="list-disc pl-5 space-y-2">
                            <li>De 10 à 40€ d'achat, retrait en meet-up uniquement (Bègles) de 23H à 00H.</li>
                            <li>Livraison possible à partir de 50€ (10€ de base + revalorisation au delà de 10km) de 14H à 00H.</li>
                            <li>Il est possible que vous ne soyez pas seul lors du rendez-vous.</li>
                        </ul>
                    </div>
                    <div>
                        <strong class="text-[#ffcc33] block mb-2">VOS INFOS :</strong>
                        <ul class="list-disc pl-5 space-y-2">
                            <li>Le numéro doit être celui de votre compte WhatsApp.</li>
                            <li>Utilisez la case "NOTES" pour les consignes particulières.</li>
                            <li>Vos données ne sont pas stockées.</li>
                        </ul>
                    </div>
                    <div>
                        <strong class="text-[#ffcc33] block mb-2">INFOS UTILES :</strong>
                        <ul class="list-disc pl-5 space-y-2">
                            <li>Ouvert 24/24 & 7/7 (selon disponibilités)</li>
                            <li>Tarifs web exclusifs</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="sticky bottom-0 bg-[#1a0f1f] border-t border-[#ffcc33] p-4">
                <form method="POST">
                    <input type="hidden" name="action" value="close_conditions">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                    <button type="submit" class="w-full bg-[#ffcc33] text-black font-bold py-4 rounded-2xl text-xl">J'AI COMPRIS</button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- PROMO POPUP -->
    <?php if ($_SESSION['show_promo'] ?? false): ?>
    <div class="fixed inset-0 bg-black/70 z-[100000] flex items-center justify-center p-4">
        <div class="bg-[#1a0f1f] border-2 border-[#ffcc33] rounded-3xl max-w-sm w-full text-center">
            <div class="p-8">
                <div class="text-6xl mb-4">🚀</div>
                <h2 class="text-3xl font-bold text-[#ffcc33] mb-2">PROMO LANCEMENT APP</h2>
                <p class="text-xl mb-6">Profite de <span class="text-4xl font-black text-[#ffcc33]">-10€</span></p>
                <div class="inline-block bg-black/60 border-2 border-[#ffcc33] rounded-2xl px-8 py-4 mb-8">
                    <div class="text-[#ffcc33] text-sm tracking-widest mb-1">CODE</div>
                    <div class="text-4xl font-black text-white">APPLAUNCH</div>
                </div>
            </div>
            <div class="bg-[#1a0f1f] border-t border-[#ffcc33] p-4">
                <form method="POST">
                    <input type="hidden" name="action" value="close_promo">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                    <button type="submit" class="w-full bg-[#ffcc33] text-black font-bold py-4 rounded-2xl text-xl">J'AI COMPRIS !</button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- HEADER -->
    <div class="header py-6 relative">
        <div class="max-w-6xl mx-auto px-4 flex justify-center relative">
            <div class="marquee">
                <div class="marquee-content">
                    LACASTILLA33 TON PLUG DE QUALITE DEPUIS 2022 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    LACASTILLA33 TON PLUG DE QUALITE DEPUIS 2022 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                </div>
            </div>
            <img src="logo.png" alt="LaCastilla33" class="logo">
        </div>
    </div>

    <!-- BARRE FIDÉLITÉ -->
    <div class="fixed top-0 left-0 right-0 z-[9999] bg-[#ffcc33] text-[#1a0f1f] font-bold text-center py-3 px-4 flex items-center justify-center gap-2 shadow-lg cursor-pointer hover:bg-[#ffdd55] transition" onclick="document.getElementById('loyalty-modal').classList.remove('hidden')">
        👑 MA FIDÉLITÉ
        <span class="text-sm font-normal opacity-80">• Mes points & récompenses exclusives</span>
    </div>

    <div class="pt-12"></div>

    <!-- COMMENT ÇA MARCHE -->
    <div class="max-w-6xl mx-auto px-4 py-12">
        <h2 class="text-4xl font-bold text-center mb-10 text-[#ffcc33]">COMMENT ÇA MARCHE ?</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="card p-8 text-center">1️⃣ <div class="text-3xl font-black text-[#ffcc33] mb-3">JE CHOISIS</div><p class="text-zinc-200">Parcours nos produits et ajoute les dans ton panier.</p></div>
            <div class="card p-8 text-center">2️⃣ <div class="text-3xl font-black text-[#ffcc33] mb-3">JE RENSEIGNE</div><p class="text-zinc-200">Valide ton panier, indique ton adresse (14h-23h) ou Meet-up (00h-14h).</p></div>
            <div class="card p-8 text-center">3️⃣ <div class="text-3xl font-black text-[#ffcc33] mb-3">J'ENVOIE</div><p class="text-zinc-200">Ton panier part sur WhatsApp et on valide ta commande ensemble.</p></div>
        </div>
    </div>

    <!-- BOUTONS PANIER -->
    <div class="max-w-6xl mx-auto px-4 flex justify-center gap-3 my-8">
        <div onclick="document.getElementById('checkout-modal').classList.remove('hidden'); updateTotalDisplay();" class="bg-[#25D366] hover:bg-[#20b858] text-white px-6 py-4 rounded-3xl shadow-2xl flex items-center gap-3 text-lg font-bold cursor-pointer">
            <i class="fa-brands fa-whatsapp text-3xl"></i>
            <div>PASSER COMMANDE <span id="cart-count-top" class="ml-3 bg-white text-black text-base px-4 py-1 rounded-3xl font-black"><?= $cartCount ?></span></div>
        </div>
        <form method="POST" class="m-0">
            <input type="hidden" name="action" value="empty_cart">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-3xl shadow-xl flex items-center gap-2 text-sm font-bold cursor-pointer">
                <i class="fas fa-trash"></i><span>Vider</span>
            </button>
        </form>
    </div>

    <!-- PRODUITS -->
    <div class="max-w-6xl mx-auto px-4" id="products">
        <h2 class="text-4xl font-bold text-center mb-10 text-[#ffcc33]">NOS PRODUITS 🔥</h2>
        <div class="carousel-wrapper">
            <button class="nav-btn btn-left" onclick="document.getElementById('products-carousel').scrollBy({left: -290, behavior: 'smooth'})"><i class="fas fa-chevron-left"></i></button>
            <div id="products-carousel" class="carousel-container">
                <?php foreach ($products as $id => $p): ?>
                <div class="card">
                    <img src="<?= htmlspecialchars($p['image']) ?>" class="w-full h-40 object-cover rounded-xl mb-4">
                    <button onclick="openProductModal(<?= $id ?>); event.stopPropagation()" class="info-btn">+ D'INFOS</button>
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="font-bold text-lg"><?= htmlspecialchars($p['name']) ?></h3>
                        <span class="price text-xl font-black"><?= min($p['priceMap']) ?>€</span>
                    </div>
                    <form method="POST" class="m-0">
                        <input type="hidden" name="action" value="add_to_cart">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        <input type="hidden" name="product_id" value="<?= $id ?>">
                        <select name="option" class="w-full bg-zinc-900 border border-zinc-700 rounded-2xl px-4 py-3 mb-4 text-white text-sm">
                            <?php foreach ($p['options'] as $opt): ?>
                            <option value="<?= htmlspecialchars($opt) ?>">
                                <?= htmlspecialchars($opt . ' - ' . $p['priceMap'][$opt] . '€') ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="add-btn w-full py-4 rounded-2xl text-lg font-bold">AJOUTER</button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
            <button class="nav-btn btn-right" onclick="document.getElementById('products-carousel').scrollBy({left: 290, behavior: 'smooth'})"><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>

    <!-- BOUTONS PANIER (bas) -->
    <div class="max-w-6xl mx-auto px-4 flex justify-center gap-3 my-8">
        <div onclick="document.getElementById('checkout-modal').classList.remove('hidden'); updateTotalDisplay();" class="bg-[#25D366] hover:bg-[#20b858] text-white px-6 py-4 rounded-3xl shadow-2xl flex items-center gap-3 text-lg font-bold cursor-pointer">
            <i class="fa-brands fa-whatsapp text-3xl"></i>
            <div>PASSER COMMANDE <span id="cart-count" class="ml-3 bg-white text-black text-base px-4 py-1 rounded-3xl font-black"><?= $cartCount ?></span></div>
        </div>
        <form method="POST" class="m-0">
            <input type="hidden" name="action" value="empty_cart">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-3xl shadow-xl flex items-center gap-2 text-sm font-bold cursor-pointer">
                <i class="fas fa-trash"></i><span>Vider</span>
            </button>
        </form>
    </div>

    <!-- TÉMOIGNAGES -->
    <div class="max-w-6xl mx-auto px-4 py-12">
        <h2 class="text-4xl font-bold text-center mb-10 text-[#ffcc33]">CE QUE NOS MEMBRES DISENT 💬</h2>
        <div class="carousel-wrapper">
            <button class="nav-btn btn-left" onclick="document.getElementById('testimonials-carousel').scrollBy({left: -270, behavior: 'smooth'})"><i class="fas fa-chevron-left"></i></button>
            <div id="testimonials-carousel" class="carousel-container">
                <?php foreach ($testimonials as $t): ?>
                <div class="card">
                    <div class="text-5xl mb-4"><?= $t['emoji'] ?></div>
                    <div class="stars mb-4">⭐⭐⭐⭐⭐</div>
                    <p class="text-zinc-200 italic text-base leading-relaxed"><?= htmlspecialchars($t['text']) ?></p>
                    <div class="mt-6 font-bold text-[#ffcc33] text-xl"><?= htmlspecialchars($t['author']) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <button class="nav-btn btn-right" onclick="document.getElementById('testimonials-carousel').scrollBy({left: 270, behavior: 'smooth'})"><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>

    <!-- MODAL PRODUIT -->
    <div id="product-modal" onclick="this.style.display='none'">
        <div class="modal-content" onclick="event.stopPropagation()">
            <button onclick="document.getElementById('product-modal').style.display='none'" class="absolute top-2 right-4 text-3xl text-zinc-500 hover:text-white">&times;</button>
            <img id="modal-img" src="" alt="Image produit">
            <h2 id="modal-title" class="text-2xl font-bold text-[#ffcc33] mb-3 uppercase italic"></h2>
            <div class="bg-zinc-900/50 p-4 rounded-xl border border-zinc-800">
                <p id="modal-desc" class="text-zinc-200 text-sm leading-relaxed"></p>
            </div>
        </div>
    </div>

    <!-- MODAL CHECKOUT -->
    <div id="checkout-modal" onclick="this.classList.add('hidden')">
        <div class="modal-content" onclick="event.stopPropagation()">
            <h2 class="text-2xl sm:text-3xl font-bold text-[#ffcc33] mb-6 text-center italic uppercase">Finalise ta commande</h2>
            <form method="POST" id="checkout-form">
                <input type="hidden" name="action" value="confirm_order">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs mb-1 uppercase font-bold text-zinc-500">📱 Numéro de téléphone (WhatsApp)</label>
                        <input type="tel" name="phone" placeholder="06 XX XX XX XX" 
                               class="w-full bg-zinc-800 border border-zinc-700 rounded-2xl px-5 py-3 text-lg outline-none focus:border-[#ffcc33]" required>
                    </div>
                    
                    <div>
                        <label class="block text-xs mb-1 uppercase font-bold text-zinc-500">📍 Adresse complète</label>
                        <textarea name="address" rows="2" placeholder="Rue, ville, code postal... (laisser vide pour Meet-up)" 
                                  class="w-full bg-zinc-800 border border-zinc-700 rounded-2xl px-5 py-3 outline-none focus:border-[#ffcc33]"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-xs mb-1 uppercase font-bold text-zinc-500">🎟️ Code promo</label>
                        <div class="flex gap-2">
                            <input type="text" name="promo_code" placeholder="CODE" 
                                   class="flex-1 bg-zinc-800 border border-zinc-700 rounded-2xl px-5 py-3 text-lg uppercase outline-none focus:border-[#ffcc33]">
                            <button type="button" onclick="applyPromo()" class="bg-[#ffcc33] text-black px-4 rounded-2xl font-bold">OK</button>
                        </div>
                        <div id="promo-status" class="text-sm mt-2">
                            <?php 
                            if ($_SESSION['active_promo'] ?? '') {
                                echo '<span class="text-green-500">✅ Promo active : -' . ($_SESSION['promo_discount'] ?? 0) . '€</span>';
                            }
                            if ($error && strpos($error, 'Code') !== false) {
                                echo '<span class="text-red-500">' . $error . '</span>';
                                $error = ''; // Réinitialiser pour éviter la duplication
                            }
                            if ($success && strpos($success, 'Promo') !== false) {
                                echo '<span class="text-green-500">' . $success . '</span>';
                                $success = '';
                            }
                            ?>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs mb-1 uppercase font-bold text-zinc-500">📅 Date de livraison</label>
                            <select name="delivery_date" class="w-full bg-zinc-800 border border-zinc-700 rounded-2xl px-5 py-3 outline-none focus:border-[#ffcc33]" required>
                                <?php
                                $today = new DateTime();
                                for ($i = 0; $i <= 4; $i++) {
                                    $date = clone $today;
                                    $date->add(new DateInterval('P' . $i . 'D'));
                                    echo '<option value="' . $date->format('l d F') . '">' . $date->format('l d F') . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs mb-1 uppercase font-bold text-zinc-500">🕒 Créneau horaire</label>
                            <select name="time_slot" id="time-slot-select" class="w-full bg-zinc-800 border border-zinc-700 rounded-2xl px-5 py-3 outline-none focus:border-[#ffcc33]" required onchange="updateTotalDisplay()">
                                <option value="14H - 16H">14H - 16H</option>
                                <option value="16H - 18H">16H - 18H</option>
                                <option value="18H - 20H">18H - 20H</option>
                                <option value="20H - 23H">20H - 23H</option>
                                <option value="Rendez-vous / Meet-up">Rendez-vous / Meet-up</option>
                            </select>
                        </div>
                    </div>
                    
                    <div id="delivery-fee-line" class="text-sm font-bold text-[#ffcc33] mt-2 text-center">
                        🚚 Frais de livraison : <span class="text-white">10€</span>
                    </div>
                </div>
                
                <div class="mt-6 flex justify-between text-xl font-bold border-t border-zinc-800 pt-4">
                    <span>TOTAL</span>
                    <span id="total-price" class="text-[#ffcc33]"><?= $cartTotals['total'] ?>€</span>
                </div>
                
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="document.getElementById('checkout-modal').classList.add('hidden')" class="flex-1 py-4 border border-zinc-600 rounded-2xl font-bold text-sm">ANNULER</button>
                    <button type="submit" class="flex-1 bg-[#25D366] py-4 rounded-2xl font-bold text-sm">COMMANDER</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL FIDÉLITÉ -->
    <div id="loyalty-modal" onclick="this.classList.add('hidden')">
        <div class="bg-[#1a0f1f] border-2 border-[#ffcc33] rounded-3xl max-w-md w-full p-8 text-center" onclick="event.stopPropagation()">
            <h2 class="text-3xl font-black text-[#ffcc33] mb-6">👑 MA FIDÉLITÉ</h2>
            
            <?php if (!isset($_SESSION['loyalty_phone'])): ?>
            <form method="POST">
                <input type="hidden" name="action" value="check_loyalty">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <input type="tel" name="loyalty_phone" placeholder="Ton numéro de téléphone" 
                       class="w-full bg-zinc-900 border border-zinc-700 rounded-2xl px-6 py-4 mb-6 text-lg" required>
                <button type="submit" class="w-full bg-[#ffcc33] text-black font-bold py-4 rounded-2xl text-xl mb-8">VOIR MES POINTS</button>
            </form>
            
            <?php else: ?>
            <p class="text-4xl font-black text-[#ffcc33] text-center mb-6"><?= $_SESSION['loyalty_points'] ?? 0 ?> points</p>
            
            <p class="font-bold text-[#ffcc33] mb-4 text-center">Programme de fidélité :</p>
            <div class="bg-zinc-900 rounded-2xl p-5 text-sm mb-6 space-y-4 border border-zinc-700">
                <?php foreach ($rewards as $id => $r): ?>
                <div class="flex justify-between">
                    <span><?= $r['required_points'] ?> pts</span>
                    <span class="text-[#ffcc33] font-medium"><?= htmlspecialchars($r['text']) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (($_SESSION['loyalty_points'] ?? 0) >= 20): ?>
            <p class="font-bold mb-4">Récompenses disponibles :</p>
            <div class="space-y-3">
                <?php foreach ($rewards as $id => $r): ?>
                    <?php if ($r['required_points'] <= ($_SESSION['loyalty_points'] ?? 0)): ?>
                    <form method="POST">
                        <input type="hidden" name="action" value="redeem_reward">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        <input type="hidden" name="reward_id" value="<?= $id ?>">
                        <button type="submit" class="w-full bg-zinc-900 hover:bg-[#ffcc33] hover:text-black p-4 rounded-2xl cursor-pointer transition text-left">
                            <?= htmlspecialchars($r['text']) ?>
                        </button>
                    </form>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p class="text-zinc-400 text-center">Pas encore assez de points...</p>
            <?php endif; ?>
            
            <?php if ($_SESSION['redeemed_code'] ?? ''): ?>
            <div class="mt-6 p-4 bg-[#ffcc33] text-black rounded-2xl font-bold">
                🎟️ Code : <strong><?= $_SESSION['redeemed_code'] ?></strong>
                <br>Récompense : <?= htmlspecialchars($_SESSION['redeemed_reward_text'] ?? '') ?>
                <br><br>
                <button onclick="this.parentElement.style.display='none'; delete sessionStorage['show_redeemed']" class="bg-black text-white px-4 py-2 rounded-xl mt-2">Fermer</button>
            </div>
            <?php endif; ?>
            
            <button onclick="document.getElementById('loyalty-modal').classList.add('hidden')" class="mt-8 w-full py-3 text-zinc-400">Fermer</button>
            <?php endif; ?>
        </div>
    </div>

    <?php endif; // Fin isAuthenticated() ?>

    <script>
        // 3D Stars
        function init3D() {
            const scene = new THREE.Scene();
            const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
            const renderer = new THREE.WebGLRenderer({ alpha: true });
            renderer.setSize(window.innerWidth, window.innerHeight);
            document.getElementById("webgl-canvas").appendChild(renderer.domElement);
            const geometry = new THREE.BufferGeometry();
            const positions = new Float32Array(4000 * 3);
            for (let i = 0; i < 12000; i++) positions[i] = (Math.random() - 0.5) * 1200;
            geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
            const material = new THREE.PointsMaterial({ size: 2.8, color: 0xffcc33, transparent: true, opacity: 0.75 });
            const stars = new THREE.Points(geometry, material);
            scene.add(stars);
            camera.position.z = 500;
            function animate() {
                requestAnimationFrame(animate);
                stars.rotation.y += 0.0005;
                renderer.render(scene, camera);
            }
            animate();
        }

        // Initialiser 3D si authentifié
        <?php if (isAuthenticated()): ?>
        init3D();
        <?php endif; ?>

        // Modal produit
        const products = <?= json_encode($products) ?>;
        function openProductModal(id) {
            const p = products[id];
            document.getElementById('modal-img').src = p.image;
            document.getElementById('modal-title').textContent = p.name;
            document.getElementById('modal-desc').textContent = p.desc;
            document.getElementById('product-modal').style.display = 'flex';
        }

        // Mise à jour de l'affichage du total
        function updateTotalDisplay() {
            const timeSlot = document.getElementById('time-slot-select').value;
            const isMeetup = timeSlot === 'Rendez-vous / Meet-up';
            const deliveryFee = isMeetup ? 0 : 10;
            
            // Mettre à jour l'affichage des frais
            const feeLine = document.getElementById('delivery-fee-line');
            feeLine.innerHTML = deliveryFee > 0 
                ? '🚚 Frais de livraison : <span class="text-white">+' + deliveryFee + '€</span>'
                : '🚚 Frais de livraison : <span class="text-white">0€ (Meet-up)</span>';
            
            // Note : Le total final est calculé côté serveur lors de la soumission
            // Mais on peut estimer ici pour l'affichage
            const subtotal = <?= $cartTotals['subtotal'] ?>;
            const discount = <?= $cartTotals['discount'] ?>;
            const total = subtotal - discount + deliveryFee;
            document.getElementById('total-price').textContent = Math.max(0, total) + '€';
        }

        // Appliquer code promo via AJAX-like (mais avec soumission de formulaire)
        function applyPromo() {
            const code = document.querySelector('input[name="promo_code"]').value.toUpperCase();
            const status = document.getElementById('promo-status');
            
            if (!code) {
                status.innerHTML = '<span class="text-red-500">Veuillez entrer un code</span>';
                return;
            }
            
            // Soumettre le formulaire pour appliquer le promo
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <input type="hidden" name="action" value="apply_promo">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <input type="hidden" name="promo_code" value="${code}">
            `;
            document.body.appendChild(form);
            form.submit();
        }

        // Auto-scroll témoignages
        setInterval(() => {
            const container = document.getElementById('testimonials-carousel');
            if (container) {
                const maxScroll = container.scrollWidth - container.clientWidth;
                if (container.scrollLeft >= maxScroll - 50) {
                    container.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    container.scrollBy({ left: 270, behavior: 'smooth' });
                }
            }
        }, 4000);

        // Mettre à jour le compteur du panier après chargement
        document.addEventListener('DOMContentLoaded', function() {
            // Récupérer le compteur depuis PHP
            const cartCount = <?= $cartCount ?>;
            document.getElementById('cart-count').textContent = cartCount;
            document.getElementById('cart-count-top').textContent = cartCount;
            
            // Initialiser l'affichage du total
            updateTotalDisplay();
        });
    </script>
</body>
</html>