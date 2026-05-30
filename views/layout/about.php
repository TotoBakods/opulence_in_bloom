<div class="floral-bg floral-bg--about">
    <div class="floral-bg__image"></div>
    <div class="floral-bg__overlay"></div>
    <div class="floral-bg__vignette"></div>
    <div class="floral-bg__grain"></div>
    <div class="floral-bg__petals">
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
    </div>
</div>

<div class="page-content">
    <main role="main">
        <section class="about-section">
            <div class="about-container">

                <div class="about-header">
                    <div class="about-icon"><iconify-icon icon="fa6-solid:spa"></iconify-icon></div>
                    <h2>About Opulence in Bloom</h2>
                    <p class="about-subtitle">
                        Celebrating the beauty and rarity of nature's most extraordinary flowers —
                        a curated sanctuary where science meets elegance.
                    </p>
                </div>

                <div style="width:60px;height:2px;background:linear-gradient(90deg,var(--color-primary-dark),var(--color-accent),var(--color-primary-rose));margin:0 auto;border-radius:2px;"></div>

                <div style="max-width:680px;margin:0 auto;text-align:center;background:rgba(185,28,28,0.06);border:1px solid var(--color-border-red);border-radius:var(--radius-lg);padding:var(--spacing-xl) var(--spacing-2xl);backdrop-filter:blur(8px);">
                    <iconify-icon icon="fa6-solid:quote-left" style="color:var(--color-accent);opacity:0.35;font-size:2rem;margin-bottom:var(--spacing-sm);display:block;"></iconify-icon>
                    <p style="font-family:var(--font-elegant);font-size:clamp(1.15rem,2.5vw,1.5rem);color:var(--color-text-white);line-height:1.8;font-style:italic;font-weight:400;">
                        Many of the world's rarest flowers bloom unseen — we built this gallery so their extraordinary beauty is never forgotten.
                    </p>
                </div>

                <div>
                    <h3 style="text-align:center;font-family:var(--font-display);font-size:clamp(1.4rem,3vw,2rem);color:var(--color-text-white);margin-bottom:var(--spacing-lg);font-weight:700;">What We Stand For</h3>
                    <div class="about-grid">
                        <div class="about-card">
                            <div class="about-card-icon"><iconify-icon icon="fa6-solid:bullseye"></iconify-icon></div>
                            <h3>Our Mission</h3>
                            <p>To document, preserve, and share knowledge about the world's rarest and most exotic flowers. Awareness is the first step toward conservation.</p>
                        </div>
                        <div class="about-card">
                            <div class="about-card-icon"><iconify-icon icon="fa6-solid:eye"></iconify-icon></div>
                            <h3>Our Vision</h3>
                            <p>A world where every rare flower species is known, appreciated, and protected for future generations to discover and admire.</p>
                        </div>
                        <div class="about-card">
                            <div class="about-card-icon"><iconify-icon icon="fa6-solid:heart"></iconify-icon></div>
                            <h3>Why We Care</h3>
                            <p>Many of the world's most beautiful flowers are critically endangered. By showcasing them, we hope to inspire conservation efforts worldwide.</p>
                        </div>
                        <div class="about-card">
                            <div class="about-card-icon"><iconify-icon icon="fa6-solid:code"></iconify-icon></div>
                            <h3>The Project</h3>
                            <p>A PHP MVC application with full CRUD, image uploads, live search, role-based auth, popup modals, and Wikipedia integration.</p>
                        </div>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:var(--spacing-md);">
                    <?php
                        $stats = [
                            ['10+','Rare Flowers','fa6-solid:leaf'],
                            ['6+', 'Continents', 'fa6-solid:globe'],
                            ['100%','Verified',  'fa6-solid:circle-check'],
                            ['2',  'Access Roles','fa6-solid:user-shield'],
                        ];
                        foreach ($stats as $s):
                    ?>
                    <div style="background:var(--color-bg-card);border:1px solid var(--color-border-red);border-radius:var(--radius-md);padding:var(--spacing-lg);text-align:center;transition:all var(--transition-normal);backdrop-filter:blur(8px);"
                        onmouseenter="this.style.background='var(--color-bg-card-hover)';this.style.transform='translateY(-4px)';this.style.boxShadow='var(--shadow-red)'"
                        onmouseleave="this.style.background='var(--color-bg-card)';this.style.transform='translateY(0)';this.style.boxShadow='none'">
                        <iconify-icon icon="<?= $s[2] ?>" style="color:var(--color-accent);font-size:1.4rem;margin-bottom:0.5rem;display:block;"></iconify-icon>
                        <div style="font-family:var(--font-display);font-size:2.4rem;font-weight:800;color:var(--color-accent-light);line-height:1;"><?= $s[0] ?></div>
                        <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:1.2px;color:var(--color-text-muted);margin-top:0.4rem;"><?= $s[1] ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--spacing-lg);" class="about-two-col">
                    <div style="background:var(--color-bg-card);border:1px solid var(--color-border-gold);border-radius:var(--radius-lg);padding:var(--spacing-xl);backdrop-filter:blur(8px);">
                        <h3 style="font-size:0.75rem;text-transform:uppercase;letter-spacing:1.5px;color:var(--color-accent);margin-bottom:var(--spacing-md);font-weight:600;display:flex;align-items:center;gap:0.5rem;">
                            <iconify-icon icon="fa6-solid:gears"></iconify-icon> Built With
                        </h3>
                        <div class="tech-tags">
                            <span class="tech-tag"><iconify-icon icon="fa6-brands:php"></iconify-icon> PHP (MVC)</span>
                            <span class="tech-tag"><iconify-icon icon="fa6-solid:database"></iconify-icon> MySQL</span>
                            <span class="tech-tag"><iconify-icon icon="fa6-brands:html5"></iconify-icon> HTML</span>
                            <span class="tech-tag"><iconify-icon icon="fa6-brands:css3-alt"></iconify-icon> CSS</span>
                            <span class="tech-tag"><iconify-icon icon="fa6-brands:js"></iconify-icon> JS</span>
                        </div>
                    </div>
                    <div style="background:var(--color-bg-card);border:1px solid var(--color-border-gold);border-radius:var(--radius-lg);padding:var(--spacing-xl);backdrop-filter:blur(8px);">
                        <h3 style="font-size:0.75rem;text-transform:uppercase;letter-spacing:1.5px;color:var(--color-accent);margin-bottom:var(--spacing-md);font-weight:600;display:flex;align-items:center;gap:0.5rem;">
                            <iconify-icon icon="fa6-solid:list-check"></iconify-icon> Features
                        </h3>
                        <ul class="feature-list">
                            <li><iconify-icon icon="fa6-solid:check"></iconify-icon> Full CRUD operations</li>
                            <li><iconify-icon icon="fa6-solid:check"></iconify-icon> Image upload &amp; validation</li>
                            <li><iconify-icon icon="fa6-solid:check"></iconify-icon> Live search filtering</li>
                            <li><iconify-icon icon="fa6-solid:check"></iconify-icon> Role-based auth (Admin/User)</li>
                            <li><iconify-icon icon="fa6-solid:check"></iconify-icon> Popup flower detail modal</li>
                            <li><iconify-icon icon="fa6-solid:check"></iconify-icon> Fully responsive design</li>
                        </ul>
                    </div>
                </div>

                <div style="margin-top: var(--spacing-xl);">
                    <h3 style="text-align:center; font-family:var(--font-display); font-size:clamp(1.4rem,3vw,2rem); color:var(--color-text-white); margin-bottom:var(--spacing-md); font-weight:700;">
                        <iconify-icon icon="fa6-solid:users" style="color:var(--color-primary);"></iconify-icon> Meet the Developers
                    </h3>

                    <div style="display:flex; gap:0.3rem; flex-wrap:wrap; margin-bottom:-1px; position:relative; z-index:1;">
                        <button class="dev-tab active" onclick="showDev(0, this)">Joylen Faye</button>
                        <button class="dev-tab" onclick="showDev(1, this)">Mary Antoniette</button>
                        <button class="dev-tab" onclick="showDev(2, this)">Clinton</button>
                        <button class="dev-tab" onclick="showDev(3, this)">Ela</button>
                        <button class="dev-tab" onclick="showDev(4, this)">Amy</button>
                    </div>

                    <div class="dev-tab-panels">

                        <div class="developer-card dev-panel" id="dev-0">
                            <div class="developer-avatar"><iconify-icon icon="fa6-solid:user"></iconify-icon></div>
                            <div class="developer-info">
                                <h3>Joylen Faye Genovea</h3>
                                <div class="dev-role">BSIT 3C</div>
                                <p>I worked on the main system features using PHP and MySQL. This project helped me better understand how CRUD operations and MVC structure work in a real setup. It was challenging at first, but I learned a lot while building it step by step.</p>
                                <div style="margin-top:0.75rem; display:flex; gap:0.4rem; flex-wrap:wrap;">
                                    <span class="dev-tag">Designing</span>
                                    <span class="dev-tag">Coding</span>
                                    <span class="dev-tag">Music</span>
                                </div>
                            </div>
                        </div>

                        <div class="developer-card dev-panel" id="dev-1" style="display:none;">
                            <div class="developer-avatar"><iconify-icon icon="fa6-solid:user"></iconify-icon></div>
                            <div class="developer-info">
                                <h3>Mary Antoniette Dumdumaya</h3>
                                <div class="dev-role">BSIT 3C</div>
                                <p>I focused on designing the interface and making sure the layout looks clean and responsive. It was fun experimenting with styles and improving how users interact with the system.</p>
                                <div style="margin-top:0.75rem; display:flex; gap:0.4rem; flex-wrap:wrap;">
                                    <span class="dev-tag">Designing</span>
                                    <span class="dev-tag">UI Ideas</span>
                                    <span class="dev-tag">Photography</span>
                                </div>
                            </div>
                        </div>

                        <div class="developer-card dev-panel" id="dev-2" style="display:none;">
                            <div class="developer-avatar"><iconify-icon icon="fa6-solid:user"></iconify-icon></div>
                            <div class="developer-info">
                                <h3>Clinton Gabayeron</h3>
                                <div class="dev-role">BSIT 3C</div>
                                <p>I helped with the backend part of the system, especially connecting the database and making sure the data is working properly. It was a good experience learning how everything connects behind the scenes.</p>
                                <div style="margin-top:0.75rem; display:flex; gap:0.4rem; flex-wrap:wrap;">
                                    <span class="dev-tag">Gaming</span>
                                    <span class="dev-tag">Tech</span>
                                    <span class="dev-tag">Data</span>
                                </div>
                            </div>
                        </div>

                        <div class="developer-card dev-panel" id="dev-3" style="display:none;">
                            <div class="developer-avatar"><iconify-icon icon="fa6-solid:user"></iconify-icon></div>
                            <div class="developer-info">
                                <h3>Ela Bahande</h3>
                                <div class="dev-role">BSIT 3C</div>
                                <p>I worked on organizing the database and making sure everything is structured correctly. This project helped me understand how important data consistency is in a system.</p>
                                <div style="margin-top:0.75rem; display:flex; gap:0.4rem; flex-wrap:wrap;">
                                    <span class="dev-tag">Reading</span>
                                    <span class="dev-tag">Organizing</span>
                                    <span class="dev-tag">Coffee</span>
                                </div>
                            </div>
                        </div>

                        <div class="developer-card dev-panel" id="dev-4" style="display:none;">
                            <div class="developer-avatar"><iconify-icon icon="fa6-solid:user"></iconify-icon></div>
                            <div class="developer-info">
                                <h3>Amy Panes</h3>
                                <div class="dev-role">BSIT 3C</div>
                                <p>I contributed to the design and overall look of the system. I enjoyed choosing colors and making sure everything looks visually appealing and easy to use.</p>
                                <div style="margin-top:0.75rem; display:flex; gap:0.4rem; flex-wrap:wrap;">
                                    <span class="dev-tag">Photography</span>
                                    <span class="dev-tag">Organizing</span>
                                    <span class="dev-tag">Fashion</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- CTA -->
                <div style="text-align:center;background:rgba(185,28,28,0.06);border:1px solid var(--color-border-red);border-radius:var(--radius-lg);padding:var(--spacing-2xl);backdrop-filter:blur(8px);">
                    <iconify-icon icon="fa6-solid:spa" style="color:var(--color-accent);font-size:2.2rem;margin-bottom:var(--spacing-sm);display:block;opacity:0.85;"></iconify-icon>
                    <h3 style="font-family:var(--font-display);font-size:clamp(1.4rem,3vw,2rem);color:var(--color-text-white);margin-bottom:0.5rem;font-weight:700;">Begin Your Exploration</h3>
                    <p style="color:var(--color-text-muted);margin-bottom:var(--spacing-lg);max-width:460px;margin-left:auto;margin-right:auto;font-size:0.95rem;line-height:1.7;font-family:var(--font-elegant);font-style:italic;">
                        Discover flowers that push the limits of nature — each one a living masterpiece waiting to be found.
                    </p>
                    <div style="display:flex;gap:var(--spacing-sm);justify-content:center;flex-wrap:wrap;">
                        <?php if (\App\Core\Auth::isLoggedIn()): ?>
                            <a href="index.php?page=flowers" class="btn btn-hero"><iconify-icon icon="fa6-solid:leaf"></iconify-icon> Browse the Collection</a>
                        <?php else: ?>
                            <a href="index.php?page=register" class="btn btn-hero"><iconify-icon icon="fa6-solid:user-plus"></iconify-icon> Create an Account</a>
                            <a href="index.php?page=login" class="btn btn-hero-outline"><iconify-icon icon="fa6-solid:right-to-bracket"></iconify-icon> Sign In</a>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </section>
    </main>
</div>

<script>
function showDev(index, btn) {
    var panels = document.querySelectorAll('.dev-panel');
    for (var i = 0; i < panels.length; i++) {
        panels[i].style.display = 'none';
    }
    document.getElementById('dev-' + index).style.display = 'flex';
    var tabs = document.querySelectorAll('.dev-tab');
    for (var j = 0; j < tabs.length; j++) {
        tabs[j].classList.remove('active');
    }
    btn.classList.add('active');
}
</script>