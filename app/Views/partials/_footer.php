<?php
// Footer Partial
// System footer content
?>
<style>
    /* FOOTER */
    footer {
        background: #1a202c;
        color: white;
        padding: 48px 52px 24px;
    }

    .footer-content {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 32px;
        margin-bottom: 40px;
    }

    .footer-column h4 {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .footer-column ul {
        list-style: none;
    }

    .footer-column ul li {
        margin-bottom: 8px;
    }

    .footer-column a {
        color: #a0aec0;
        text-decoration: none;
        font-size: 13px;
        transition: color 0.3s;
    }

    .footer-column a:hover {
        color: white;
    }

    .footer-social {
        display: flex;
        gap: 12px;
        margin-top: 16px;
    }

    .footer-social a {
        width: 24px;
        height: 24px;
        background: #2d3748;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    .footer-bottom {
        border-top: 1px solid #2d3748;
        padding-top: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
        color: #718096;
    }

    .footer-links {
        display: flex;
        gap: 24px;
    }

    .footer-links a {
        color: #a0aec0;
        text-decoration: none;
    }

    .footer-links a:hover {
        color: white;
    }

    @media (max-width: 768px) {
        .footer-content {
            grid-template-columns: 1fr;
            gap: 24px;
        }
    }
</style>

<!-- FOOTER -->
<footer>
    <div class="footer-content">
        <div class="footer-column">
            <h4>Platform</h4>
            <ul>
                <li><a href="#features">Features</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="#">Blog</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h4>Product</h4>
            <ul>
                <li><a href="#">Pricing</a></li>
                <li><a href="#">Documentation</a></li>
                <li><a href="#">Support</a></li>
                <li><a href="#">API</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h4>Company</h4>
            <ul>
                <li><a href="#">About</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="#">Careers</a></li>
                <li><a href="#">Press</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h4>Community</h4>
            <ul>
                <li><a href="#">Forum</a></li>
                <li><a href="#">Discord</a></li>
                <li><a href="#">GitHub</a></li>
                <li><a href="#">Twitter</a></li>
            </ul>
            <div class="footer-social">
                <a href="#">f</a>
                <a href="#">L</a>
                <a href="#">🐙</a>
                <a href="#">𝕏</a>
            </div>
        </div>
        <div class="footer-column">
            <h4>Legal</h4>
            <ul>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms of Service</a></li>
                <li><a href="#">Cookie Policy</a></li>
                <li><a href="#">Sitemap</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <div>&copy; 2024 Professional Portfolio Platform. All rights reserved.</div>
        <div class="footer-links">
            <a href="#">Privacy</a>
            <a href="#">Terms</a>
            <a href="#">Cookies</a>
        </div>
    </div>
</footer>