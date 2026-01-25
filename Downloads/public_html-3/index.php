<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$message_status = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ⚠️ CORRIGÉ : Ajoute ton username MySQL ici (remplace "TON_USERNAME" par ton vrai username Hostinger)
    $connexion = new mysqli("localhost", "u949272985_coco", "Ch786rs!", "u949272985_portfolio");
    if ($connexion->connect_error) { die("Échec BDD: " . $connexion->connect_error); }
    $connexion->set_charset("utf8mb4");

    $secret = "6LdHjTcsAAAAAJAgMtxiAxGNAvqXlgOs9PezIJHD";
    $captchaResponse = $_POST['g-recaptcha-response'] ?? '';
    $verify = json_decode(file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=$captchaResponse"));

    if (!$verify->success) {
        $message_status = "<div class='alert alert-error'>Erreur : Captcha invalide.</div>";
    } else {
        $nom = htmlspecialchars(trim($_POST['nom']));
        $email = htmlspecialchars(trim($_POST['email']));
        $message_cont = htmlspecialchars(trim($_POST['message']));

        $sql = "INSERT INTO contacts (nom, email, message) VALUES (?, ?, ?)";
        $stmt = $connexion->prepare($sql);
        $stmt->bind_param("sss", $nom, $email, $message_cont);
        $stmt->execute();

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.hostinger.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'site.dev@corentin-dev.fr';
            $mail->Password = 'Julia78410!'; 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->CharSet = 'UTF-8';
            $mail->setFrom('site.dev@corentin-dev.fr', 'Portfolio');
            $mail->addAddress('coco1.dumontet@gmail.com');
            $mail->addReplyTo($email, $nom);
            $mail->isHTML(false);
            $mail->Subject = "Contact Portfolio : $nom";
            $mail->Body = "Nom: $nom\nEmail: $email\n\nMessage:\n$message_cont";
            $mail->send();
            $message_status = "<div class='alert alert-success'>✓ Message envoyé avec succès !</div>";
        } catch (Exception $e) {
            $message_status = "<div class='alert alert-warning'>Message enregistré, mais erreur d'envoi : {$mail->ErrorInfo}</div>";
        }
        $stmt->close();
    }
    $connexion->close();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corentin Dumontet - Développeur Web</title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime('style.css'); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>

<div class="particles-background">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
</div>

<header>
    <div class="container">
        <nav>
            <div class="logo">
                <a href="index.php">
                    <svg id="Calque_1" class="logo-img" data-name="Calque 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 74.07 47.39" width="50" height="auto">
                        <defs><style>.cls-1 { fill: #00e5ff !important; stroke: #00e5ff !important; stroke-miterlimit: 10; }</style></defs>
                        <path class="cls-1" d="M33.67,21.92,42.16,25.66v14.12h3.5c4.97,0,8.85-.68,11.65-2.05,2.47-1.22,4.34-3,5.62-5.34,1.27-2.33,1.91-5.32,1.91-8.94,0-1.89-.21-3.61-.62-5.13s-1.02-2.88-1.8-4.07c-.79-1.19-1.74-2.21-2.86-3.07-1.12-.85-2.39-1.56-3.8-2.11-1.32-.51-2.78-.88-4.4-1.11-1.62-.23-3.43-.35-5.44-.35h-3.74v14.46l-8.49-.15V.5h12.27c1.09,0,2.19.03,3.31.1s2.21.17,3.28.31,2.09.31,3.09.5c.99.2,1.91.43,2.74.71,2.47.79,4.66,1.85,6.55,3.19,1.9,1.34,3.48,2.92,4.77,4.75,1.28,1.83,2.25,3.87,2.91,6.12s.99,4.7.99,7.33c0,2.5-.28,4.84-.83,7.02s-1.4,4.18-2.53,5.98-2.56,3.39-4.28,4.77c-1.72,1.38-3.76,2.5-6.12,3.38-1.96.74-4.19,1.29-6.69,1.66-2.5.37-5.3.55-8.42.55h-11.02v-21.23h8.49M42.16,25.66"/>
                        <line class="cls-1" x1="13.27" y1="23.75" x2="50.98" y2="23.75"/>
                        <polyline class="cls-1" points="49.07 19.39 55.92 24 49.29 28.73"/>
                        <path class="cls-1" d="M31.36,11.82h-4.69c-4.07,0-7.04.83-9.6,3.45-2.14,2.14-3.38,5.38-3.38,8.49s1.1,6.21,3.24,8.49c2.83,3.04,5.8,3.73,10.29,3.73h4.14v10.77h-6.21c-7.18,0-12.56-1.59-17.19-5.8C3.26,36.68.5,30.32.5,23.84S2.57,11.96,6.85,7.61C11.82,2.57,17.55.78,25.63.78h5.73v11.05Z"/>
                    </svg>
                    <span class="logo-text">Corentin Dev</span>
                </a>
            </div>
            <ul class="nav-menu">
                <li class="nav-item"><a href="#accueil" data-lang-en="Home">Accueil</a></li>
                <li class="nav-item"><a href="#competences" data-lang-en="Skills">Compétences</a></li>
                <li class="nav-item"><a href="#projets" data-lang-en="Projects">Projets</a></li>
                <li class="nav-item"><a href="#apropos" data-lang-en="About">À propos</a></li>
                <li class="nav-item"><a href="#contact" data-lang-en="Contact">Contact</a></li>
                <li>
                    <button id="theme-toggle" class="btn-theme" title="Changer le thème">
                        <svg class="theme-icon sun-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="5"></circle>
                            <line x1="12" y1="1" x2="12" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="23"></line>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                            <line x1="1" y1="12" x2="3" y2="12"></line>
                            <line x1="21" y1="12" x2="23" y2="12"></line>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                        </svg>
                        <svg class="theme-icon moon-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                        </svg>
                    </button>
                </li>
                <li><button id="lang-toggle" class="btn-lang" data-current-lang="fr">EN</button></li>
                <li><a href="/dashboard/dashboard.php" class="btn-admin" title="Espace Admin">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </a></li>
            </ul>
        </nav>
    </div>
</header>

<div class="container">
    <?php echo $message_status; ?>

    <section id="accueil" class="hero">
        <div class="hero-content">
            <div class="hero-badge" data-lang-en="Available for freelance">Disponible en freelance</div>
            <h1>
                <span data-lang-en="Hello, I am">Bonjour, je suis</span><br>
                <span class="gradient-text">Corentin Dumontet</span>
            </h1>
            <p class="hero-subtitle" data-lang-en="Web Developer specialized in modern interfaces">Développeur Web spécialisé dans les interfaces modernes</p>
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">B1</div>
                    <div class="stat-label" data-lang-en="Training Level">Niveau de formation</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">5+</div>
                    <div class="stat-label" data-lang-en="Projects">Projets</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">∞</div>
                    <div class="stat-label" data-lang-en="Passion">Passion</div>
                </div>
            </div>
            <div class="hero-buttons">
                <a href="#projets" class="btn btn-primary" data-lang-en="View Projects">Voir mes projets</a>
                <a href="#contact" class="btn btn-secondary" data-lang-en="Contact Me">Me contacter</a>
            </div>
        </div>
        <div class="hero-visual">
            <div class="code-window">
                <div class="code-header">
                    <span class="dot red"></span>
                    <span class="dot yellow"></span>
                    <span class="dot green"></span>
                    <span class="file-name">developer.js</span>
                </div>
                <pre class="code-content"><code><span class="keyword">const</span> <span class="variable">developer</span> = {
    <span class="property">name</span>: <span class="string">"Corentin"</span>,
    <span class="property">skills</span>: [<span class="string">"HTML"</span>, <span class="string">"CSS"</span>, <span class="string">"JS"</span>],
    <span class="property">passion</span>: <span class="boolean">true</span>,
    <span class="property">learning</span>: <span class="string">"always"</span>
};</code></pre>
            </div>
        </div>
    </section>

    <section id="competences">
        <div class="section-header">
            <h2 data-lang-en="My Skills">Mes Compétences</h2>
            <p class="section-subtitle" data-lang-en="Technologies I use">Technologies que j'utilise</p>
        </div>
        <div class="skills-grid">
            <div class="skill-card" onclick="toggleDetails(this)">
                <div class="skill-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4 4L20 4L18 20L12 22L6 20L4 4Z" stroke="currentColor" stroke-width="2"/>
                        <path d="M8 8H16L15 16L12 17L9 16L8.5 12H11.5L11.75 14L12 14.25L12.25 14L12.5 12H8.5L8 8Z" fill="currentColor"/>
                    </svg>
                </div>
                <h3>HTML5</h3>
                <div class="skill-level">
                    <div class="skill-bar"><div class="skill-progress" style="width: 85%"></div></div>
                </div>
                <div class="skill-details hidden">
                    <p data-lang-en="Semantic structure, accessibility, SEO">Structure sémantique, accessibilité, SEO</p>
                </div>
            </div>
            <div class="skill-card" onclick="toggleDetails(this)">
                <div class="skill-icon css-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4 4L20 4L18 20L12 22L6 20L4 4Z" stroke="currentColor" stroke-width="2"/>
                        <path d="M16 8H8L8.5 10H15.5L15 16L12 17L9 16L8.75 14H10.75L11 15L12 15.25L13 15L13.25 12H8.75L8 8H16Z" fill="currentColor"/>
                    </svg>
                </div>
                <h3>CSS3</h3>
                <div class="skill-level">
                    <div class="skill-bar"><div class="skill-progress" style="width: 80%"></div></div>
                </div>
                <div class="skill-details hidden">
                    <p data-lang-en="Flexbox, Grid, Animations, Responsive">Flexbox, Grid, Animations, Responsive</p>
                </div>
            </div>
            <div class="skill-card" onclick="toggleDetails(this)">
                <div class="skill-icon js-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor" stroke-width="2"/>
                        <text x="7" y="17" font-size="10" font-weight="bold" fill="currentColor">JS</text>
                    </svg>
                </div>
                <h3>JavaScript</h3>
                <div class="skill-level">
                    <div class="skill-bar"><div class="skill-progress" style="width: 70%"></div></div>
                </div>
                <div class="skill-details hidden">
                    <p data-lang-en="ES6+, DOM, Events, APIs">ES6+, DOM, Events, APIs</p>
                </div>
            </div>
            <div class="skill-card" onclick="toggleDetails(this)">
                <div class="skill-icon php-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <ellipse cx="12" cy="12" rx="10" ry="6" stroke="currentColor" stroke-width="2"/>
                        <text x="5" y="14" font-size="6" font-weight="bold" fill="currentColor">PHP</text>
                    </svg>
                </div>
                <h3>PHP</h3>
                <div class="skill-level">
                    <div class="skill-bar"><div class="skill-progress" style="width: 65%"></div></div>
                </div>
                <div class="skill-details hidden">
                    <p data-lang-en="Backend, MySQL, Forms">Backend, MySQL, Formulaires</p>
                </div>
            </div>
            <div class="skill-card" onclick="toggleDetails(this)">
                <div class="skill-icon react-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="2" fill="currentColor"/>
                        <ellipse cx="12" cy="12" rx="10" ry="4" stroke="currentColor" stroke-width="1.5" transform="rotate(0 12 12)"/>
                        <ellipse cx="12" cy="12" rx="10" ry="4" stroke="currentColor" stroke-width="1.5" transform="rotate(60 12 12)"/>
                        <ellipse cx="12" cy="12" rx="10" ry="4" stroke="currentColor" stroke-width="1.5" transform="rotate(120 12 12)"/>
                    </svg>
                </div>
                <h3>React</h3>
                <div class="skill-level">
                    <div class="skill-bar"><div class="skill-progress" style="width: 50%"></div></div>
                </div>
                <div class="skill-details hidden">
                    <p data-lang-en="Components, Hooks, State">Composants, Hooks, State</p>
                </div>
            </div>
            <div class="skill-card" onclick="toggleDetails(this)">
                <div class="skill-icon git-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="6" cy="6" r="2" stroke="currentColor" stroke-width="2"/>
                        <circle cx="18" cy="6" r="2" stroke="currentColor" stroke-width="2"/>
                        <circle cx="6" cy="18" r="2" stroke="currentColor" stroke-width="2"/>
                        <path d="M6 8V16M8 6H16M6 18H12C15 18 18 15 18 12V8" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </div>
                <h3>Git</h3>
                <div class="skill-level">
                    <div class="skill-bar"><div class="skill-progress" style="width: 60%"></div></div>
                </div>
                <div class="skill-details hidden">
                    <p data-lang-en="Version control, Branches, GitHub">Versioning, Branches, GitHub</p>
                </div>
            </div>
        </div>
    </section>

    <section id="projets">
        <div class="section-header">
            <h2 data-lang-en="My Projects">Mes Projets</h2>
            <p class="section-subtitle" data-lang-en="What I have built">Ce que j'ai construit</p>
        </div>
        <div class="projects-grid">
            <article class="project-card featured">
                <div class="project-image">
                    <div class="project-placeholder">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                            <line x1="8" y1="21" x2="16" y2="21"></line>
                            <line x1="12" y1="17" x2="12" y2="21"></line>
                        </svg>
                    </div>
                    <div class="project-overlay">
                        <a href="#" class="btn btn-small" data-lang-en="View Project">Voir le projet</a>
                    </div>
                </div>
                <div class="project-content">
                    <div class="project-tags">
                        <span class="tag">HTML</span>
                        <span class="tag">CSS</span>
                        <span class="tag">JavaScript</span>
                    </div>
                    <h3>Portfolio Personnel</h3>
                    <p data-lang-en="My showcase website with modern design">Mon site vitrine avec un design moderne</p>
                </div>
            </article>
            <article class="project-card">
                <div class="project-image">
                    <div class="project-placeholder">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        </svg>
                    </div>
                    <div class="project-overlay">
                        <a href="#" class="btn btn-small" data-lang-en="View Project">Voir le projet</a>
                    </div>
                </div>
                <div class="project-content">
                    <div class="project-tags">
                        <span class="tag">PHP</span>
                        <span class="tag">MySQL</span>
                    </div>
                    <h3 data-lang-en="Library Project">Projet Bibliothèque</h3>
                    <p data-lang-en="Book management system">Système de gestion de livres</p>
                </div>
            </article>
            <article class="project-card">
                <div class="project-image">
                    <div class="project-placeholder">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polygon points="10 8 16 12 10 16 10 8"></polygon>
                        </svg>
                    </div>
                    <div class="project-overlay">
                        <a href="#" class="btn btn-small" data-lang-en="View Project">Voir le projet</a>
                    </div>
                </div>
                <div class="project-content">
                    <div class="project-tags">
                        <span class="tag">React</span>
                        <span class="tag">API</span>
                    </div>
                    <h3 data-lang-en="Coming Soon">Projet à venir</h3>
                    <p data-lang-en="In development">En cours de développement</p>
                </div>
            </article>
        </div>
    </section>

    <section id="apropos">
        <div class="about-grid">
            <div class="about-image">
                <div class="image-frame">
                    <div class="profile-placeholder">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <div class="social-links">
                        <a href="https://github.com/yourusername" target="_blank" class="social-link" title="GitHub">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                        </a>
                        <a href="https://linkedin.com/in/yourusername" target="_blank" class="social-link" title="LinkedIn">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="about-content">
                <div class="section-header">
                    <h2 data-lang-en="About Me">À propos</h2>
                    <p class="section-subtitle" data-lang-en="My journey">Mon parcours</p>
                </div>
                <div class="about-text">
                    <p data-lang-en="I am a B1 Web Developer student...">Je suis étudiant Développeur Web en B1, passionné par le monde du numérique et l'apprentissage de nouvelles technologies. Mon parcours est guidé par l'envie constante d'apprendre et de progresser dans ce domaine en perpétuelle évolution.</p>
                    <p data-lang-en="My goal is to learn and master...">Mon objectif est d'apprendre et maîtriser les technologies web les plus récentes pour créer des expériences utilisateur exceptionnelles. Je m'intéresse particulièrement au développement front-end moderne et aux interfaces utilisateur intuitives.</p>
                    <p data-lang-en="I am always looking for new challenges...">Je suis toujours à la recherche de nouveaux défis et d'opportunités pour mettre en pratique mes compétences et contribuer à des projets innovants.</p>
                </div>
                <div class="about-highlights">
                    <div class="highlight-item">
                        <div class="highlight-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        </div>
                        <div>
                            <h4 data-lang-en="Passionate">Passionné</h4>
                            <p data-lang-en="Always learning">En apprentissage constant</p>
                        </div>
                    </div>
                    <div class="highlight-item">
                        <div class="highlight-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div>
                            <h4 data-lang-en="Responsive">Réactif</h4>
                            <p data-lang-en="Quick to adapt">Adaptation rapide</p>
                        </div>
                    </div>
                    <div class="highlight-item">
                        <div class="highlight-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 data-lang-en="Team player">Collaboratif</h4>
                            <p data-lang-en="Enjoys teamwork">Esprit d'équipe</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact">
        <div class="section-header">
            <h2 data-lang-en="Get In Touch">Me Contacter</h2>
            <p class="section-subtitle" data-lang-en="Let's work together">Travaillons ensemble</p>
        </div>
        <div class="contact-wrapper">
            <div class="contact-info">
                <div class="contact-item">
                    <div class="contact-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                    </div>
                    <div>
                        <h4>Email</h4>
                        <p>coco1.dumontet@gmail.com</p>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </div>
                    <div>
                        <h4 data-lang-en="Location">Localisation</h4>
                        <p>France</p>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <div>
                        <h4 data-lang-en="Availability">Disponibilité</h4>
                        <p data-lang-en="Available for projects">Disponible pour projets</p>
                    </div>
                </div>
            </div>
            <form action="index.php" method="post" class="contact-form">
                <div class="form-group">
                    <label for="nom" data-lang-en="Name">Nom</label>
                    <input type="text" id="nom" name="nom" placeholder="Votre nom" required>
                </div>
                <div class="form-group">
                    <label for="email" data-lang-en="Email">Email</label>
                    <input type="email" id="email" name="email" placeholder="votre@email.com" required>
                </div>
                <div class="form-group">
                    <label for="message" data-lang-en="Message">Message</label>
                    <textarea id="message" name="message" rows="5" placeholder="Votre message..." required></textarea>
                </div>
                <div class="g-recaptcha" data-sitekey="6LdHjTcsAAAAAAimYcUe2i1o6RXZxCasbKXSWkY7"></div>
                <button type="submit" class="btn btn-primary btn-full" data-lang-en="Send Message">Envoyer le message</button>
            </form>
        </div>
    </section>
</div>

<footer>
    <div class="container">
        <div class="footer-content">
            <p>&copy; 2025 Corentin Dumontet. <span data-lang-en="All rights reserved.">Tous droits réservés.</span></p>
            <div class="footer-links">
                <a href="#accueil" data-lang-en="Home">Accueil</a>
                <a href="#competences" data-lang-en="Skills">Compétences</a>
                <a href="#projets" data-lang-en="Projects">Projets</a>
                <a href="#contact" data-lang-en="Contact">Contact</a>
            </div>
        </div>
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>