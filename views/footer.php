</main>
<footer class="footer">
    <div class="container footer-grid">
        <div>
            <a href="#home" class="brand footer-brand">SkyFly</a>
            <p>Premium flight booking for trusted travelers worldwide.</p>
        </div>
        <div>
            <h4>Explore</h4>
            <ul class="footer-list">
                <li><a href="#home">Home</a></li>
                <li><a href="#why">Why Choose Us</a></li>
                <li><a href="#destinations">Destinations</a></li>
                <li><a href="#booking">Book Now</a></li>
            </ul>
        </div>
        <div>
            <h4>Contact</h4>
            <p>📍 Jakarta, Indonesia</p>
            <p>📞 0812-0000-0000</p>
            <p>✉️ flight@skyfly.com</p>
        </div>
        <div>
            <h4>Follow</h4>
            <div class="social-links">
                <a href="#">Instagram</a>
                <a href="#">Facebook</a>
                <a href="#">Twitter</a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© <?= date("Y"); ?> SkyFly | All Rights Reserved</p>
    </div>
</footer>

<script>
    const navToggle = document.querySelector('.nav-toggle');
    const navLinks = document.querySelector('.nav-links');
    const header = document.querySelector('.site-header');

    navToggle.addEventListener('click', () => {
        navLinks.classList.toggle('nav-open');
        header.classList.toggle('nav-opened');
    });

    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('nav-open');
            header.classList.remove('nav-opened');
        });
    });

    window.addEventListener('scroll', () => {
        header.classList.toggle('header-scrolled', window.scrollY > 20);
    });
</script>
</body>
</html>