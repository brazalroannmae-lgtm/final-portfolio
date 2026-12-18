/*=============== SHOW & CLOSE MENU ===============*/
const navMenu = document.getElementById('nav-menu'),
      navToggle = document.getElementById('nav-toggle'),
      navClose = document.getElementById('nav-close')

/* Show menu */
if(navToggle){
   navToggle.addEventListener('click', () =>{
      navMenu.classList.add('show-menu')
   })
}

/* Hide menu */
if(navClose){
   navClose.addEventListener('click', () =>{
      navMenu.classList.remove('show-menu')
   })
}

/*=============== REMOVE MENU MOBILE ===============*/
const navLink = document.querySelectorAll('.nav__link')

const linkAction = () =>{
   navMenu.classList.remove('show-menu')
}
navLink.forEach(n => n.addEventListener('click', linkAction))

/*=============== HOME TYPED JS ===============*/
const typedHome = new Typed('#home-typed', {
   strings: ['2nd Year BSIT Student', 'Aspiring Web Developer', 'Selenophile' ,'Anime Lover' , 'Aspiring Astronaut'],
   typeSpeed: 80,
   backSpeed: 40,
   backDelay: 2000,
   loop: true,
   cursorChar: '_',
})

/*=============== ADD SHADOW HEADER ===============*/
const shadowHeader = () =>{
   const header = document.getElementById('header')
   // Fixed: arrow functions have no "this", so use window.scrollY
   window.scrollY >= 50 ? header.classList.add('shadow-header')
                        : header.classList.remove('shadow-header')
}
window.addEventListener('scroll', shadowHeader)
shadowHeader()

/*=============== CONTACT EMAIL JS ===============*/
const EMAILJS_PUBLIC_KEY  = 'YOUR_PUBLIC_KEY',
      EMAILJS_SERVICE_ID  = 'YOUR_SERVICE_ID',
      EMAILJS_TEMPLATE_ID = 'YOUR_TEMPLATE_ID'

const contactForm = document.getElementById('contact-form'),
      contactMessage = document.getElementById('contact-message')

if(contactForm){
   const contactEmail = document.getElementById('user_email')

   if(contactEmail){
      contactEmail.addEventListener('invalid', () =>{
         contactMessage.textContent = 'Please enter a valid email address.'
      })

      contactEmail.addEventListener('input', () =>{
         if(contactEmail.validity.valid && contactMessage.textContent === 'Please enter a valid email address.'){
            contactMessage.textContent = ''
         }
      })
   }

   contactForm.addEventListener('submit', (e) =>{
      e.preventDefault()

      const formData = new FormData(contactForm)
      const name = formData.get('user_name')?.toString().trim() || ''
      const email = formData.get('user_email')?.toString().trim() || ''
      const message = formData.get('message')?.toString().trim() || ''

      if(!contactEmail?.validity.valid){
         contactMessage.textContent = 'Please enter a valid email address.'
         contactEmail?.focus()
         return
      }

      const emailjsConfigured = ![EMAILJS_PUBLIC_KEY, EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID]
         .some(value => value.startsWith('YOUR_'))

      if(!emailjsConfigured){
         contactMessage.textContent = 'Opening your email app...'
         const subject = encodeURIComponent(`Portfolio message from ${name}`)
         const body = encodeURIComponent(`Name: ${name}\nEmail: ${email}\n\n${message}`)
         window.location.href = `mailto:brazalroannmae@gmail.com?subject=${subject}&body=${body}`
         return
      }

      if(!window.emailjs){
         contactMessage.textContent = 'Email service is unavailable. Please email brazalroannmae@gmail.com directly.'
         return
      }

      contactMessage.textContent = 'Sending...'
      emailjs.init({ publicKey: EMAILJS_PUBLIC_KEY })

      emailjs.sendForm(EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID, contactForm)
         .then(() =>{
            contactMessage.textContent = 'Message sent successfully ✅'
            contactForm.reset()
            setTimeout(() => contactMessage.textContent = '', 5000)
         })
         .catch(() =>{
            contactMessage.textContent = 'Email service could not send the message. Please email brazalroannmae@gmail.com directly.'
         })
   })
}

/*=============== SHOW SCROLL UP ===============*/
const scrollUp = () =>{
   const scrollUpBtn = document.getElementById('scroll-up')
   window.scrollY >= 350 ? scrollUpBtn.classList.add('show-scroll')
                         : scrollUpBtn.classList.remove('show-scroll')
}
window.addEventListener('scroll', scrollUp)

/*=============== SCROLL SECTIONS ACTIVE LINK ===============*/
const sections = document.querySelectorAll('section[id]')

const scrollActive = () =>{
   const scrollDown = window.scrollY

   sections.forEach(current =>{
      const sectionHeight = current.offsetHeight,
            sectionTop = current.offsetTop - 100,
            sectionId = current.getAttribute('id'),
            sectionsClass = document.querySelector('.nav__menu a[href*=' + sectionId + ']')

      if(!sectionsClass) return

      if(scrollDown > sectionTop && scrollDown <= sectionTop + sectionHeight){
         sectionsClass.classList.add('active-link')
      }else{
         sectionsClass.classList.remove('active-link')
      }
   })
}
window.addEventListener('scroll', scrollActive)

/*=============== SCROLL REVEAL ANIMATION ===============*/
const sr = ScrollReveal({
   origin: 'top',
   distance: '60px',
   duration: 2500,
   delay: 300,
   // reset: true, // Animations repeat
})

sr.reveal('.home__image, .about__image')
sr.reveal('.home__data, .about__data', { delay: 500 })
sr.reveal('.home__social', { origin: 'left', delay: 700 })
sr.reveal('.about__skills', { origin: 'bottom' })
sr.reveal('.project__card, .certification__card, .comment__card', { interval: 100 })
sr.reveal('.contact__info', { origin: 'left' })
sr.reveal('.contact__form', { origin: 'right' })
sr.reveal('.footer__container', { origin: 'bottom', distance: '30px' })



/*=============== PHOTO TO MANGA REVEAL ===============*/
/* Hover: the other picture shows only around the mouse pointer.
   Click / tap / Enter: scan-line transformation to the whole picture (click again to go back). */
const LENS_RADIUS = 80 // px, size of the hover circle

document.querySelectorAll('.reveal').forEach(el =>{
   const top = el.querySelector('.reveal__top')
   if(!top) return
   let busy = false
   let paintPoints = []
   const isAboutImage = el.classList.contains('about__image')
   const PAINT_RADIUS = 46
   let paintCanvas = null
   let paintContext = null
   let mangaImage = null

   if(isAboutImage){
      paintCanvas = document.createElement('canvas')
      paintCanvas.className = 'about__paint-canvas'
      paintCanvas.setAttribute('aria-hidden', 'true')
      el.appendChild(paintCanvas)
      paintContext = paintCanvas.getContext('2d')
      mangaImage = top
   }

   const resizePaintCanvas = () =>{
      if(!paintCanvas) return
      const rect = paintCanvas.getBoundingClientRect()
      const dpr = window.devicePixelRatio || 1
      const width = Math.round(rect.width * dpr)
      const height = Math.round(rect.height * dpr)
      if(paintCanvas.width === width && paintCanvas.height === height) return
      paintCanvas.width = width
      paintCanvas.height = height
      paintContext.setTransform(dpr, 0, 0, dpr, 0, 0)
   }

   const clearPaint = () =>{
      if(!paintCanvas || !paintContext) return
      paintContext.save()
      paintContext.setTransform(1, 0, 0, 1, 0, 0)
      paintContext.clearRect(0, 0, paintCanvas.width, paintCanvas.height)
      paintContext.restore()
   }

   const paintManga = (point) =>{
      if(!paintCanvas || !paintContext || !mangaImage || !mangaImage.complete) return
      const rect = paintCanvas.getBoundingClientRect()
      const scale = Math.max(rect.width / mangaImage.naturalWidth, rect.height / mangaImage.naturalHeight)
      const drawWidth = mangaImage.naturalWidth * scale
      const drawHeight = mangaImage.naturalHeight * scale
      const offsetX = (rect.width - drawWidth) / 2
      const offsetY = (rect.height - drawHeight) / 2

      paintContext.save()
      paintContext.beginPath()
      paintContext.arc(point.x, point.y, PAINT_RADIUS, 0, Math.PI * 2)
      paintContext.clip()
      paintContext.drawImage(mangaImage, offsetX, offsetY, drawWidth, drawHeight)
      paintContext.restore()
   }

   const toggle = () =>{
      if(busy) return
      busy = true
      el.classList.add('is-scanning')
      top.style.clipPath = ''
      top.style.maskImage = 'none'
      top.style.webkitMaskImage = 'none'
      top.style.visibility = ''
      if(paintCanvas) paintCanvas.style.opacity = '0'

      if(el.classList.contains('is-manga')){
         el.classList.add('is-reverse')
         setTimeout(() =>{
            el.classList.remove('is-manga', 'is-reverse', 'is-scanning')
            busy = false
         }, 1000)
      }else{
         el.classList.add('is-manga')
         setTimeout(() =>{
            el.classList.remove('is-scanning')
            busy = false
         }, 1200)
      }
   }

   if(!isAboutImage){
      el.addEventListener('click', toggle)
   }

   const revealButton = el.querySelector('.reveal__btn')
   if(revealButton){
      revealButton.addEventListener('click', event =>{
         event.stopPropagation()
         toggle()
      })
   }

   el.addEventListener('pointermove', e =>{
      if(e.pointerType !== 'mouse' || busy || el.classList.contains('is-manga')) return
      const r = top.getBoundingClientRect()
      if(isAboutImage){
         el.classList.add('is-tracking')
         paintCanvas.style.opacity = '1'
         resizePaintCanvas()
         const point = { x: e.clientX - r.left, y: e.clientY - r.top }
         paintPoints.push(point)
         top.style.clipPath = 'none'
         top.style.visibility = 'hidden'
         paintManga(point)
         return
      }
      el.classList.add('is-tracking')
      top.style.clipPath = `circle(${LENS_RADIUS}px at ${e.clientX - r.left}px ${e.clientY - r.top}px)`
   })

   el.addEventListener('pointerleave', () =>{
      el.classList.remove('is-tracking')
      if(isAboutImage && !el.classList.contains('is-manga')){
         paintPoints = []
         clearPaint()
         if(paintCanvas) paintCanvas.style.opacity = '0'
         top.style.visibility = ''
         top.style.clipPath = ''
      }else{
         top.style.clipPath = ''
      }
   })
})

/*=============== STARS + METEOR SHOWER ===============*/
const sky = document.getElementById('sky')
const rand = (min, max) => min + Math.random() * (max - min)

if(sky){
   for(let i = 0; i < 80; i++){
      const s = document.createElement('span')
      const size = rand(1, i % 10 === 0 ? 3.5 : 2)
      s.className = 'star'
      s.style.cssText = `left:${rand(0,100)}%;top:${rand(0,100)}%;width:${size}px;height:${size}px;--d:${rand(2,5)}s;--delay:${rand(0,5)}s`
      sky.appendChild(s)
   }
   // meteors all fall from the same direction, like a real shower radiating from one point
   for(let i = 0; i < 10; i++){
      const m = document.createElement('span')
      m.className = 'meteor'
      m.style.cssText = `left:${rand(55,105)}%;top:${rand(-5,40)}%;--dur:${rand(7,14)}s;--delay:${rand(0,12)}s`
      sky.appendChild(m)
   }
}

/*=============== LIVE MOON PHASE ===============*/
const moonShadow = document.getElementById('moon-shadow'),
      moonLabel = document.getElementById('moon-label')

if(moonShadow){
   const synodic = 29.530588853
   const days = ((Date.now() - Date.UTC(2000, 0, 6, 18, 14)) / 86400000) % synodic
   const f = (days < 0 ? days + synodic : days) / synodic          // 0 = new, 0.5 = full
   const shift = f < 0.5 ? -(f * 2) * 100 : (2 - 2 * f) * 100       // slides the dark disc across the moon
   const lit = Math.round((1 - Math.cos(2 * Math.PI * f)) / 2 * 100)
   const name = f < .03 || f > .97 ? 'New Moon'
              : f < .22 ? 'Waxing Crescent' : f < .28 ? 'First Quarter' : f < .47 ? 'Waxing Gibbous'
              : f < .53 ? 'Full Moon' : f < .72 ? 'Waning Gibbous' : f < .78 ? 'Last Quarter' : 'Waning Crescent'
   moonShadow.style.transform = `translateX(${shift}%)`
   moonLabel.textContent = `${name} · ${lit}%`
}


/*=============== COMMENTS SYSTEM ===============*/

const commentsList = document.getElementById('comments-list');
const commentForm = document.getElementById('comment-form');
const commentStatus = document.getElementById('comment-status');

const COMMENTS_API = 'comments/save_comments.php';
const COMMENTS_REFRESH_MS = 15000; // everyone's page refreshes comments automatically

// Show a message under the form: type = 'success' | 'error' | 'info'
const setCommentStatus = (message, type = 'info') => {
    if (!commentStatus) return;
    commentStatus.textContent = message;
    commentStatus.className = 'comment-status container' + (message ? ' comment-status--' + type : '');
};

// Pop-up message (toast) so the visitor clearly sees the result
let toastTimer;
const showCommentToast = (message, type = 'success') => {
    let toast = document.getElementById('comment-toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'comment-toast';
        toast.setAttribute('role', 'alert');
        document.body.appendChild(toast);
    }
    toast.textContent = (type === 'success' ? '✅ ' : '⚠️ ') + message;
    toast.className = 'comment-toast comment-toast--' + type + ' comment-toast--show';
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('comment-toast--show'), 4500);
};

// Format date (MySQL "YYYY-MM-DD HH:MM:SS" -> readable)
const escapeDate = (value) => {
    if (!value) return '';
    const date = new Date(String(value).replace(' ', 'T'));

    return Number.isNaN(date.getTime())
        ? ''
        : date.toLocaleDateString(undefined, {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
};

// Create comment card
const addCommentCard = (comment, isNew = false) => {
    const card = document.createElement('article');
    card.className = 'comment__card' + (isNew ? ' comment__card--new' : '');
    card.dataset.id = comment.id || '';

    const quote = document.createElement('i');
    quote.className = 'ri-double-quotes-l comment__icon';
    quote.setAttribute('aria-hidden', 'true');

    const topic = document.createElement('span');
    topic.className = 'comment__topic';
    topic.textContent = comment.topic || '';

    const text = document.createElement('p');
    text.className = 'comment__text';
    text.textContent = comment.message || '';

    const name = document.createElement('h3');
    name.className = 'comment__name';
    name.textContent = comment.username || '';

    const date = document.createElement('span');
    date.className = 'comment__role';
    date.textContent = escapeDate(comment.created_at);

    card.append(quote, topic, text, name, date);

    return card;
};

// Safely read a JSON reply (a PHP warning or a 404 page must not crash the form)
const readJson = async (response) => {
    const raw = await response.text();
    try {
        return JSON.parse(raw);
    } catch (e) {
        throw new Error('The comment server is not running. Please open this site through XAMPP/Apache (http://localhost/...) with PHP and MySQL started.');
    }
};

// GET: Load ALL public comments from MySQL
let lastCommentsSignature = '';
const loadComments = async () => {
    if (!commentsList) return false;

    try {
        const response = await fetch(COMMENTS_API + '?t=' + Date.now(), {
            method: 'GET',
            headers: { 'Accept': 'application/json' },
            cache: 'no-store'
        });

        const data = await readJson(response);

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Unable to load comments.');
        }

        const validComments = data.comments.filter(c => c.username && c.message);

        // Only redraw when something changed (avoids flicker on auto-refresh)
        const signature = validComments.map(c => c.id).join(',');
        if (signature === lastCommentsSignature) return true;
        lastCommentsSignature = signature;

        commentsList.replaceChildren();

        if (validComments.length === 0) {
            const empty = document.createElement('p');
            empty.className = 'comments__empty';
            empty.textContent = 'No comments yet. Be the first to leave one!';
            commentsList.appendChild(empty);
        } else {
            validComments.forEach(comment => {
                commentsList.appendChild(addCommentCard(comment));
            });
        }

        return true;

    } catch (error) {
        console.error('Loading comments failed:', error);
        if (commentsList.children.length === 0) {
            setCommentStatus(error.message, 'error');
        }
        return false;
    }
};


// Initialize comment system
if (commentForm && commentsList) {

    loadComments();
    setInterval(loadComments, COMMENTS_REFRESH_MS);

    commentForm.addEventListener('submit', async (event) => {

        // Prevent page reload or redirection
        event.preventDefault();

        const usernameInput = document.getElementById('comment-username');
        const emailInput = document.getElementById('comment-email');
        const topicInput = document.getElementById('comment-topic');
        const messageInput = document.getElementById('comment-text');

        const submitButton = commentForm.querySelector('button[type="submit"]');

        const username = usernameInput.value.trim();
        const email = emailInput.value.trim();
        const topic = topicInput.value.trim();
        const message = messageInput.value.trim();

        if (!username || !email || !topic || !message) {
            setCommentStatus('Please complete all fields.', 'error');
            return;
        }

        if (!emailInput.validity.valid) {
            setCommentStatus('Please enter a valid email address.', 'error');
            emailInput.focus();
            return;
        }

        submitButton.disabled = true;
        submitButton.textContent = 'Posting...';
        setCommentStatus('Posting your comment...', 'info');

        try {

            const response = await fetch(COMMENTS_API, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ username, email, topic, message })
            });

            const data = await readJson(response);

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Unable to post comment.');
            }

            // Clear form
            commentForm.reset();

            // Show the new comment right away at the top of the public list
            const emptyNote = commentsList.querySelector('.comments__empty');
            if (emptyNote) emptyNote.remove();
            if (data.comment) {
                commentsList.prepend(addCommentCard(data.comment, true));
            }

            // Then sync with the database so the list matches what everyone sees
            lastCommentsSignature = '';
            await loadComments();

            // SUCCESS MESSAGE
            setCommentStatus('Your comment has been posted successfully!', 'success');
            showCommentToast('Comment posted successfully! It is now visible to everyone below.', 'success');

            // Keep the visitor at the public comments
            commentStatus.scrollIntoView({ behavior: 'smooth', block: 'center' });

        } catch (error) {

            console.error('Comment submission failed:', error);

            const failMessage = error.message || 'Unable to post your comment.';
            setCommentStatus(failMessage, 'error');
            showCommentToast(failMessage, 'error');

        } finally {

            submitButton.disabled = false;
            submitButton.textContent = 'Post Comment';

        }

    });
}
/*=============== END OF COMMENTS SYSTEM ===============*/


































































































