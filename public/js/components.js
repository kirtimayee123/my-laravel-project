/* ============================================================
   SLIDE TACKLE — COMPONENTS (Navbar + Footer Injection)
   ============================================================ */

(function () {

  // ── NAVBAR HTML ──
  const navbarHTML = `
  <nav class="navbar" id="navbar">
    <div class="nav-inner">
      <a href="index.html" class="nav-logo">Slide<span>Tackle</span></a>
      <ul class="nav-links">
        <li><a href="index.html">Home</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="services.html">Services</a></li>
        <li><a href="work.html">Work</a></li>
        <li><a href="clients.html">Clients</a></li>
        <li><a href="blog.html">Insights</a></li>
        <li><a href="contact.html" class="nav-cta">Get a Proposal</a></li>
      </ul>
      <button class="nav-toggle" aria-label="Toggle menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </nav>
  `;

  // ── FOOTER HTML ──
  const footerHTML = `
  <footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="index.html" class="nav-logo">Slide<span>Tackle</span></a>
          <p>Sports marketing, media, partnerships, and operational strategy for clubs, academies, venues, and sports businesses.</p>
          <br>
          <div style="display:flex;gap:0.75rem;margin-top:0.5rem;">
            <a href="https://instagram.com" target="_blank" class="social-icon" aria-label="Instagram">
              <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
            </a>
            <a href="https://linkedin.com" target="_blank" class="social-icon" aria-label="LinkedIn">
              <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="4"/><path d="M7 10v7M7 7v.01M11 17v-3.5a2.5 2.5 0 0 1 5 0V17M11 10v7"/></svg>
            </a>
            <a href="https://twitter.com" target="_blank" class="social-icon" aria-label="X / Twitter">
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
          </div>
        </div>
        <div class="footer-col">
          <h4>Services</h4>
          <ul>
            <li><a href="services.html">Sports Marketing</a></li>
            <li><a href="services.html">Social Media</a></li>
            <li><a href="services.html">Pitch Decks</a></li>
            <li><a href="services.html">Sponsorships</a></li>
            <li><a href="services.html">Venue Marketing</a></li>
            <li><a href="services.html">Football Consulting</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Company</h4>
          <ul>
            <li><a href="about.html">About Us</a></li>
            <li><a href="work.html">Our Work</a></li>
            <li><a href="clients.html">Clients</a></li>
            <li><a href="blog.html">Insights</a></li>
            <li><a href="contact.html">Contact</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Contact</h4>
          <ul>
            <li><a href="mailto:hello@slidetackle.in">hello@slidetackle.in</a></li>
            <li><a href="https://wa.me/91XXXXXXXXXX" target="_blank">WhatsApp Us</a></li>
            <li><a href="#">Bangalore, India</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p>© 2025 Slide Tackle. All rights reserved.</p>
        <p>Built for the beautiful game.</p>
      </div>
    </div>
  </footer>

  <!-- Sticky WhatsApp -->
  <a href="https://wa.me/91XXXXXXXXXX" target="_blank" class="sticky-wa" aria-label="Chat on WhatsApp">
    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
  </a>
  `;

  // Inject components
  const navPlaceholder = document.getElementById('navbar-placeholder');
  if (navPlaceholder) navPlaceholder.outerHTML = navbarHTML;

  const footerPlaceholder = document.getElementById('footer-placeholder');
  if (footerPlaceholder) footerPlaceholder.outerHTML = footerHTML;

  // Social icon styles
  const style = document.createElement('style');
  style.textContent = `.social-icon{display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border:1px solid var(--clr-border);color:var(--clr-muted);transition:color .3s,border-color .3s}.social-icon:hover{color:var(--clr-accent);border-color:var(--clr-accent)}`;
  document.head.appendChild(style);

})();
