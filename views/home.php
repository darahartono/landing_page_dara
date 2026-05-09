<?php $flights = $flights ?? []; ?>

<!-- HERO -->
<section class="hero" id="home">
    <div class="hero-overlay"></div>
    <div class="container hero-inner">
        <div class="hero-copy fade-in-up">
            <span class="eyebrow">SkyFly Premium Travel</span>
            <h1>Discover your next flight destination with confidence.</h1>
            <p>Book premium flights in seconds with flexible schedules, exclusive offers, and seamless travel support.</p>
            <div class="hero-actions">
                <a href="#booking" class="btn-primary">Start Booking</a>
                <a href="#destinations" class="btn-secondary">Explore Destinations</a>
            </div>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="why" id="why">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Why Choose Us</span>
            <h2>Travel smarter with SkyFly</h2>
            <p>Exceptional service, intuitive booking, and best-in-class support for every trip.</p>
        </div>

        <div class="why-grid">
            <article class="feature-card fade-in">
                <span class="feature-icon"><i class="fas fa-plane"></i></span>
                <h3>Trusted airlines</h3>
                <p>Partnered with reliable carriers to keep your travel safe and comfortable.</p>
            </article>
            <article class="feature-card fade-in">
                <span class="feature-icon"><i class="fas fa-gem"></i></span>
                <h3>Premium benefits</h3>
                <p>Enjoy flexible tickets, lounge access, and curated flight offers.</p>
            </article>
            <article class="feature-card fade-in">
                <span class="feature-icon"><i class="fas fa-clock"></i></span>
                <h3>Fast booking</h3>
                <p>Complete your booking in just a few clicks with a clean, mobile-ready flow.</p>
            </article>
        </div>
    </div>
</section>

<!-- DESTINATIONS -->
<section class="destinations" id="destinations">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Popular Destinations</span>
            <h2>Explore handpicked flight routes</h2>
        </div>
        <div class="destination-slider">
            <div class="slider-track">
                <?php if (!empty($flights)): ?>
                    <?php foreach ($flights as $f): ?>
                        <article class="destination-card slider-item fade-in">
                            <div class="destination-image">
                                <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($f['gambar'] ?? 'paris.png') ?>" alt="<?= htmlspecialchars($f['kota']) ?>">
                            </div>
                            <div class="destination-info">
                                <span class="tag">From <?= htmlspecialchars($f['harga']) ?></span>
                                <h3><?= htmlspecialchars($f['kota']) ?>, <?= htmlspecialchars($f['negara']) ?></h3>
                                <p>Experience an unforgettable journey with premium seats and smart fares.</p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                    <?php foreach ($flights as $f): ?>
                        <article class="destination-card slider-item" aria-hidden="true">
                            <div class="destination-image">
                                <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($f['gambar'] ?? 'paris.png') ?>" alt="<?= htmlspecialchars($f['kota']) ?>">
                            </div>
                            <div class="destination-info">
                                <span class="tag">From <?= htmlspecialchars($f['harga']) ?></span>
                                <h3><?= htmlspecialchars($f['kota']) ?>, <?= htmlspecialchars($f['negara']) ?></h3>
                                <p>Experience an unforgettable journey with premium seats and smart fares.</p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty-state">Belum ada destinasi yang tersedia saat ini. Silakan periksa lagi nanti.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- BOOKING -->
<section class="booking" id="booking">
    <div class="container booking-inner">
        <div class="booking-panel fade-in-up">
            <div class="booking-copy">
                <span class="section-label">Book Your Flight</span>
                <h2>Get ready to fly in style</h2>
                <p>Choose your route, select the best fare, and enjoy top-tier customer service from start to finish.</p>
            </div>
            <form class="booking-form">
                <div class="form-grid">
                    <label class="input-group">
                        <span>Full Name</span>
                        <input type="text" placeholder="Nama lengkap" required>
                    </label>
                    <label class="input-group">
                        <span>Email</span>
                        <input type="email" placeholder="Email Anda" required>
                    </label>
                    <label class="input-group">
                        <span>From</span>
                        <input type="text" placeholder="Kota asal" required>
                    </label>
                    <label class="input-group">
                        <span>To</span>
                        <input type="text" placeholder="Kota tujuan" required>
                    </label>
                    <label class="input-group">
                        <span>Departure</span>
                        <input type="date" required>
                    </label>
                    <label class="input-group">
                        <span>Passengers</span>
                        <input type="number" min="1" value="1" required>
                    </label>
                </div>
                <button type="submit" class="btn-primary">Reserve Flight</button>
            </form>
        </div>
    </div>
</section>