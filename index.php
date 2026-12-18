<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="description" content="Portfolio of Roann Mae B. Suguran, a BSIT student and aspiring web developer from the Philippines.">
   <meta name="theme-color" content="#f7f7f5">
   <meta property="og:title" content="Roann Mae B. Suguran | Portfolio">
   <meta property="og:description" content="Projects, skills, certifications, and contact information for aspiring web developer Roann Mae B. Suguran.">
   <meta property="og:type" content="website">

   <!--=============== FAVICON ===============-->
   <link rel="shortcut icon" href="assets/img/favicon.png" type="image/x-icon">

   <!--=============== REMIXICONS ===============-->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">

   <!--=============== CSS ===============-->
   <link rel="stylesheet" href="styles.css">

   <title>Roann Mae B. Suguran | Web Developer Portfolio</title>
</head>
<body>
   <!-- stars + meteor shower (filled by main.js) -->
   <div class="sky" id="sky" aria-hidden="true"></div>
   <!--==================== HEADER ====================-->
   <header class="header" id="header">
      <nav class="nav container">
         <a href="#" class="nav__logo">Amek</a>

         <div class="nav__menu" id="nav-menu">
            <ul class="nav__list">
               <li><a href="#home" class="nav__link active-link">Home</a></li>
               <li><a href="#about" class="nav__link">About Me</a></li>
               <li><a href="#projects" class="nav__link">Projects</a></li>
               <li><a href="#certifications" class="nav__link">Certifications</a></li>
               <li><a href="#comments" class="nav__link">Comments</a></li>
               <li><a href="#contact" class="nav__link">Contact Me</a></li>
            </ul>

            <div class="nav__close" id="nav-close">
               <i class="ri-close-large-line"></i>
            </div>
         </div>

         <div class="nav__toggle" id="nav-toggle">
            <i class="ri-menu-line"></i>
         </div>
      </nav>
   </header>

   <!--==================== MAIN ====================-->
   <main class="main">
      <!--==================== HOME ====================-->
      <section class="home section" id="home">
         <!-- live moon phase (set by main.js) -->
         <div class="moon-wrap">
            <div class="moon" id="moon" aria-hidden="true"><div class="moon__shadow" id="moon-shadow"></div></div>
            <p class="moon__label" id="moon-label"></p>
         </div>
         <div class="home__container container grid">
            <div class="home__content">
               <div class="home__image reveal" title="Hover or click to see the manga">
                  <img src="assets/img/home-profile.png" alt="Roann Mae" class="home__img">
               </div>

               <div class="home__social">
                  <a href="https://www.facebook.com/miyuki.suguran" target="_blank" rel="noopener" class="home__link" aria-label="Facebook">
                     <i class="ri-facebook-circle-fill"></i>
                  </a>
                  <a href="https://github.com/brazalroannmae-lgtm" target="_blank" rel="noopener" class="home__link" aria-label="GitHub">
                     <i class="ri-github-fill"></i>
                  </a>
                  <a href="https://instagram.com/_m1yk.2/" target="_blank" rel="noopener" class="home__link" aria-label="Instagram">
                     <i class="ri-instagram-fill"></i>
                  </a>
               </div>
            </div>

            <div class="home__data grid">
               <p class="home__subtitle">Hi, I'm a <span id="home-typed"></span></p>

               <h1 class="home__title">Roann Mae B. Suguran</h1>

               <p class="home__description">
                  2nd-year BSIT student and aspiring web developer focused on Java, web development, Python, and MySQL. I build practical projects, learn from each one, and keep improving through hands-on practice.
               </p>

               <div class="home__buttons">
                  <a href="#projects" class="button button__ghost">Projects</a>
                  <a href="#certifications" class="button button__ghost">Certifications</a>
               </div>
            </div>
         </div>
      </section>

      <!--==================== ABOUT ME ====================-->
      <section class="about section" id="about">
         <div class="about__container container grid">
            <div class="about__content">
               <div class="about__data">
                  <h2 class="section__title">About Me</h2>

                  <p class="about__description">
                     Hello! I'm Roann Mae B. Suguran, a 2nd-year Bachelor of Science in Information Technology student from the Philippines.
                     I enjoy turning programming concepts into practical projects and am building my skills in web development, Java, C/C++, Python, PHP, and databases.
                  </p>

                  <a href="#contact" class="button button__ghost">Contact Me</a>
               </div>

               <div class="about__skills">
                  <h3 class="about__subtitle">
                     <i class="ri-bookmark-3-fill"></i>
                     <span>Skills</span>
                  </h3>

                  <ul class="about__items">
                     <li class="about__item">HTML</li>
                     <li class="about__item">CSS</li>
                     <li class="about__item">JavaScript</li>
                     <li class="about__item">Python</li>
                     <li class="about__item">C</li>
                     <li class="about__item">C++</li>
                     <li class="about__item">Java</li>
                     <li class="about__item">PHP</li>
                     <li class="about__item">MySQL</li>
                     <li class="about__item">phpMyAdmin</li>
                     <li class="about__item">GitHub</li>
                     <li class="about__item">Adobe Photoshop</li>
                  </ul>
               </div>

               <!-- Zodiac -->
               <div class="zodiac">
                  <svg class="zodiac__map" viewBox="0 0 160 140" role="img" aria-label="The Gemini constellation">
                     <g class="zodiac__lines">
                        <polyline points="42,22 40,50 36,82 28,118"/>
                        <polyline points="84,28 86,56 92,86 104,120"/>
                        <polyline points="42,22 84,28"/>
                        <polyline points="40,50 86,56"/>
                        <polyline points="36,82 92,86"/>
                        <polyline points="104,120 128,104"/>
                     </g>
                     <g class="zodiac__stars">
                        <circle cx="42" cy="22" r="4"/><circle cx="84" cy="28" r="4.5"/>
                        <circle cx="40" cy="50" r="2.5"/><circle cx="86" cy="56" r="2.5"/>
                        <circle cx="36" cy="82" r="2.5"/><circle cx="92" cy="86" r="2.5"/>
                        <circle cx="28" cy="118" r="3"/><circle cx="104" cy="120" r="3.5"/>
                        <circle cx="128" cy="104" r="2.5"/>
                     </g>
                  </svg>

                  <div class="zodiac__info">
                     <h3 class="zodiac__sign"><span class="zodiac__glyph">&#9802;</span> Gemini</h3>
                     <p class="zodiac__meta">The Twins &bull; May 21 &ndash; Jun 20<br>Air sign &bull; ruled by Mercury</p>
                     <p class="zodiac__text">Curious, quick-minded, always learning. Its brightest stars, Castor and Pollux, shine in winter skies, and the Geminids meteor shower radiates from this constellation every December.</p>
                  </div>
               </div>
            </div>

            <div class="about__image reveal">
               <img src="assets/img/about-profile.png" alt="Roann Mae" class="about__img">
            </div>
         </div>
      </section>

      <!--==================== PROJECTS ====================-->
      <section class="projects section" id="projects">
         <h2 class="section__title">Projects</h2>

         <div class="projects__group projects__group--console">
            <h3 class="projects__heading container"><i class="ri-terminal-box-line"></i> Console-based projects <span class="projects__count">4</span></h3>
            <div class="projects__container container grid">
               <article class="project__card">
                  <img src="assets/img/project1.png" alt="ATM Simulation" class="project__img">
                  <div class="projects__data">
                     <h4 class="project__title">ATM Simulation</h4>
                     <ul class="project__tags"><li>Java</li></ul>
                     <p class="projects__description">A console-based Java application for basic ATM transactions: checking balance, depositing, withdrawing, and changing the PIN.</p>
                     <div class="project__links"><a href="https://github.com/brazalroannmae-lgtm/ATMSimulation" target="_blank" rel="noopener" class="button button__ghost button--small">Source Code</a></div>
                  </div>
               </article>

               <article class="project__card">
                  <img src="assets/img/project2.png" alt="Calculator" class="project__img">
                  <div class="projects__data">
                     <h4 class="project__title">Calculator</h4>
                     <ul class="project__tags"><li>C</li></ul>
                     <p class="projects__description">A console-based C application for basic math operations: addition, subtraction, multiplication, and division.</p>
                     <div class="project__links"><a href="https://github.com/brazalroannmae-lgtm/Simple-Calculator" target="_blank" rel="noopener" class="button button__ghost button--small">Source Code</a></div>
                  </div>
               </article>

               <article class="project__card">
                  <img src="assets/img/project3.png" alt="Number Guessing Game" class="project__img">
                  <div class="projects__data">
                     <h4 class="project__title">Number Guessing Game</h4>
                     <ul class="project__tags"><li>C++</li></ul>
                     <p class="projects__description">A console-based C++ game where you guess a random number from 1 to 100. It gives hints when your guess is too high or too low.</p>
                     <div class="project__links"><a href="https://github.com/brazalroannmae-lgtm/Number-Guessing-Game" target="_blank" rel="noopener" class="button button__ghost button--small">Source Code</a></div>
                  </div>
               </article>

               <article class="project__card">
                  <img src="assets/img/project4.png" alt="Student GWA Calculator" class="project__img">
                  <div class="projects__data">
                     <h4 class="project__title">Student GWA Calculator</h4>
                     <ul class="project__tags"><li>Python</li></ul>
                     <p class="projects__description">A console-based Python application where students enter their names, subjects, and grades. It calculates their General Weighted Average (GWA) and shows the final average and remarks.</p>
                     <div class="project__links"><a href="https://github.com/brazalroannmae-lgtm/Student-GWA-Calculator" target="_blank" rel="noopener" class="button button__ghost button--small">Source Code</a></div>
                  </div>
               </article>
            </div>
         </div>

         <div class="projects__group projects__group--web">
            <h3 class="projects__heading container"><i class="ri-global-line"></i> Web-based projects <span class="projects__count">4</span></h3>
            <div class="projects__container container grid">
               <article class="project__card">
                  <img src="assets/img/project5.png" alt="Personal Portfolio Website" class="project__img">
                  <div class="projects__data">
                     <h4 class="project__title">Personal Portfolio Website</h4>
                     <ul class="project__tags"><li>HTML</li><li>CSS</li><li>JavaScript</li></ul>
                     <p class="projects__description">A responsive portfolio website showcasing my skills and projects.</p>
                     <div class="project__links"><a href="assets/img/project5.png" target="_blank" rel="noopener" class="button button__ghost button--small">View Preview</a></div>
                  </div>
               </article>

               <article class="project__card">
                  <img src="assets/img/project6.png" alt="365 Ipon Challenge" class="project__img">
                  <div class="projects__data">
                     <h4 class="project__title">365 Ipon Challenge</h4>
                     <ul class="project__tags"><li>HTML</li><li>CSS</li><li>JavaScript</li></ul>
                     <p class="projects__description">An interactive 365-day tracker for saving ₱50 per day (₱18,250 total), with coins and a filling savings jar.</p>
                     <div class="project__links"><a href="assets/img/project6.png" target="_blank" rel="noopener" class="button button__ghost button--small">View Preview</a></div>
                  </div>
               </article>

               <article class="project__card">
                  <img src="assets/img/project7.png" alt="Japan Travel Guide" class="project__img">
                  <div class="projects__data">
                     <h4 class="project__title">Japan Explore</h4>
                     <ul class="project__tags"><li>HTML</li><li>CSS</li><li>JavaScript</li></ul>
                     <p class="projects__description">A travel guide for tourist attractions and real-life anime locations in Kanagawa and Okinawa.</p>
                     <div class="project__links"><a href="assets/img/project7.png" target="_blank" rel="noopener" class="button button__ghost button--small">View Preview</a></div>
                  </div>
               </article>

               <article class="project__card">
                  <img src="assets/img/project8.png" alt="Anime Watchlist" class="project__img">
                  <div class="projects__data">
                     <h4 class="project__title">Anime Watchlist</h4>
                     <ul class="project__tags"><li>HTML</li><li>CSS</li><li>JavaScript</li></ul>
                     <p class="projects__description">A simple watchlist for tracking anime series and movies.</p>
                     <div class="project__links"><a href="assets/img/project8.png" target="_blank" rel="noopener" class="button button__ghost button--small">View Preview</a></div>
                  </div>
               </article>
            </div>
         </div>
      </section>

      <!--==================== CERTIFICATIONS ====================-->
      <section class="certifications section" id="certifications">
         <h2 class="section__title">Certifications</h2>

         <div class="certifications__container container grid">
            <!-- Replace the images, titles, and details with your own certificates -->
            <article class="certification__card">
               <img src="assets/img/cert1.png" alt="TESDA NC2 Cert" class="certification__img">
               <h3 class="certification__title">National Certificate II (Computer Systems Servicing)</h3>
               <p class="certification__issuer">TESDA &bull; 2025</p>
            </article>

            <article class="certification__card">
               <img src="assets/img/cert2.png" alt="SoloLearn Cert" class="certification__img">
               <h3 class="certification__title">Introduction to C</h3>
               <p class="certification__issuer">SoloLearn &bull; 2025</p>
            </article>

            <article class="certification__card">
               <img src="assets/img/cert3.png" alt="FreeCodeCamp Cert" class="certification__img">
               <h3 class="certification__title">Responsive Web Design</h3>
               <p class="certification__issuer">FreeCodeCamp &bull; 2026</p>
            </article>
         </div>
      </section>

      <!--==================== COMMENTS ====================-->
     <section class="comments section" id="comments">
   <h2 class="section__title">Comments</h2>

   <form class="comments__form container" id="comment-form">
      <h3>Leave a comment</h3>

      <label for="comment-username">Username</label>
      <input id="comment-username" name="username" type="text" maxlength="80" required>

      <label for="comment-email">Email</label>
      <input id="comment-email" name="email" type="email" maxlength="150" required>

      <label for="comment-topic">Topic</label>
      <select id="comment-topic" name="topic" required>
         <option value="" selected disabled>Select a topic</option>
         <option value="General Questions">General Questions</option>
         <option value="Collaboration">Collaboration</option>
         <option value="Web Project">Web Project</option>
      </select>

      <label for="comment-text">Message</label>
      <textarea id="comment-text" name="message" rows="4" maxlength="1500" required></textarea>

      <button class="button" type="submit">Post Comment</button>
    </form>

    <p class="comment-status container" id="comment-status" role="status"></p>
    <div class="comments__container container grid" id="comments-list" aria-live="polite"></div>
</section>

      <!--==================== CONTACT ME ====================-->
      <section class="contact section" id="contact">
         <h2 class="section__title">Contact Me</h2>

         <div class="contact__container container grid">
            <div class="contact__info">
               <h3 class="contact__subtitle">Let's work together</h3>
               <p class="contact__description">Have a question or want to collaborate? Send me a message and I'll reply as soon as I can.</p>

               <ul class="contact__list">
                  <li><i class="ri-mail-fill"></i> brazalroannmae@gmail.com</li>
                  <li><i class="ri-map-pin-fill"></i> Philippines</li>
               </ul>
            </div>

            <form class="contact__form" id="contact-form">
               <div class="contact__group">
                  <label for="user_name" class="contact__label">Name</label>
                  <input type="text" name="user_name" id="user_name" class="contact__input" required>
               </div>

               <div class="contact__group">
                  <label for="user_email" class="contact__label">Email</label>
                  <input type="email" name="user_email" id="user_email" class="contact__input" required>
               </div>

               <div class="contact__group">
                  <label for="message" class="contact__label">Message</label>
                  <textarea name="message" id="message" rows="5" class="contact__input" required></textarea>
               </div>

               <button type="submit" class="button">Send Message</button>
               <p class="contact__message" id="contact-message" role="status"></p>
            </form>
         </div>
      </section>
   </main>

   <!--==================== FOOTER ====================-->
   <footer class="footer">
      <div class="footer__container container">
         <a href="#" class="footer__logo">Amek</a>

         <div class="footer__social">
            <a href="https://www.facebook.com/miyuki.suguran" target="_blank" rel="noopener" aria-label="Facebook"><i class="ri-facebook-circle-fill"></i></a>
            <a href="https://github.com/brazalroannmae-lgtm" target="_blank" rel="noopener" aria-label="GitHub"><i class="ri-github-fill"></i></a>
            <a href="https://instagram.com/_m1yk.2/" target="_blank" rel="noopener" aria-label="Instagram"><i class="ri-instagram-fill"></i></a>
         </div>

         <p class="footer__copy">&copy; 2026 Roann Mae B. Suguran - Amek Cute. All rights reserved. Made among the stars and the moooon!✦</p>
      </div>
   </footer>

   <!--========== SCROLL UP ==========-->
   <a href="#" class="scrollup" id="scroll-up" aria-label="Scroll to top">
      <i class="ri-arrow-up-line"></i>
   </a>

   <!--=============== SCROLLREVEAL ===============-->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/scrollReveal.js/4.0.9/scrollreveal.min.js"></script>

   <!--=============== TYPED JS ===============-->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/typed.js/2.1.0/typed.umd.min.js"></script>

   <!--=============== EMAIL JS ===============-->
   <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>

   <!--=============== MAIN JS ===============-->
   <script src="main.js"></script>
</body>
</html>