<!-- Footer HTML matching reference layout -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-card">
            <!-- Main Grid -->
            <div class="footer-grid">
                <!-- Left: Brand -->
                <div class="footer-brand">
                    <a href="<?= BASE_PATH ?>/" class="footer-logo">
                        <img src="<?= BASE_PATH ?>/assets/images/logo/1logo.png" alt="Cornell Institute of Training"
                            width="200" />
                    </a>

                    <p class="footer-rto">
                        <strong>RTO code 6074</strong> &nbsp;|&nbsp;
                        <strong>CRICOS: 03892A</strong>
                    </p>

                    <p class="footer-about">
                        Empowering students through high-quality vocational education
                        and training. Building futures with industry-aligned courses and
                        professional excellence.
                    </p>

                    <div class="footer-contact">
                        <a href="tel:+61344457200">03 4445 7200</a>
                        <a href="mailto:info@cornell.vic.edu.au">info@cornell.vic.edu.au</a>
                    </div>

                    <div class="footer-socials">
                        <a href="https://www.instagram.com/cornellinstituteoftraining/" aria-label="Instagram"
                            class="social-icon" target="_blank" rel="noopener">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                            </svg>
                        </a>
                        <a href="https://www.facebook.com/profile.php?id=100090548090602" aria-label="Facebook"
                            class="social-icon" target="_blank" rel="noopener">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Right side: Links + Campuses stacked -->
                <div class="footer-right">
                    <!-- Link columns -->
                    <div class="footer-links-group">
                        <div class="footer-col">
                            <h4 class="footer-heading">Quick Links</h4>
                            <ul class="footer-links">
                                <li><a href="<?= BASE_PATH ?>/courses">Our Courses</a></li>
                                <li><a href="<?= BASE_PATH ?>/agents">Agents Hub</a></li>
                                <li><a href="<?= BASE_PATH ?>/contact">Contact Us</a></li>
                                <li><a href="<?= BASE_PATH ?>/student-support#forms">Student Forms</a></li>
                            </ul>
                        </div>

                        <div class="footer-col">
                            <h4 class="footer-heading">Student Resources</h4>
                            <ul class="footer-links">
                                <li><a href="<?= BASE_PATH ?>/assets/handbook/international-student-handbook.pdf" target="_blank" rel="noopener">Student Handbook</a></li>
                                <li><a href="<?= BASE_PATH ?>/student-support#policies">Policies &amp; Procedures</a>
                                </li>
                                <li><a href="<?= BASE_PATH ?>/assets/policies/citp029-fee-and-refund-policy-and-procedure.pdf" target="_blank" rel="noopener">Fees &amp; Refunds</a></li>

                            </ul>
                        </div>

                        <div class="footer-col">
                            <h4 class="footer-heading">International Students</h4>
                            <ul class="footer-links">

                                <li><a href="<?= BASE_PATH ?>/student-support#support-services">Orientation</a></li>
                                <li><a href="<?= BASE_PATH ?>/student-support#support-services">Overseas Student Health
                                        Cover</a></li>
                                <li><a href="<?= BASE_PATH ?>/student-support#contacts">Contact International Team</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Campuses sit right under the links → fills the empty space -->
                    <div class="footer-campuses">
                        <div class="campus-card">
                            <span class="campus-label">Melbourne Campus</span>
                            <p>Level 5, 440 Elizabeth Street<br />Melbourne VIC 3000</p>
                            <a href="https://maps.google.com/?q=Level+5,+440+Elizabeth+Street,+Melbourne+VIC+3000"
                                target="_blank" rel="noopener" class="campus-link">
                                Get directions →
                            </a>
                        </div>

                        <div class="campus-card">
                            <span class="campus-label">Brisbane Campus</span>
                            <p>161 Brunswick Street<br />Fortitude Valley QLD 4006</p>
                            <a href="https://maps.google.com/?q=161+Brunswick+Street,+Fortitude+Valley+QLD+4006"
                                target="_blank" rel="noopener" class="campus-link">
                                Get directions →
                            </a>
                        </div>
                        <div class="footer-acknowledgement">
                            <p>
                                <img src="<?= BASE_PATH ?>/assets/images/general/flag.png" width="50px" alt="" />
                                Cornell Institute of Training acknowledges Aboriginal and
                                Torres Strait Islander people as the Traditional Custodians
                                of the land and acknowledges and pays respect to their
                                Elders, past and present.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Acknowledgement -->

            <!-- Bottom Bar -->
            <div class="footer-bottom">
                <p class="copyright">
                    © <?= date('Y') ?> McEvoy &amp; Doust Pty Ltd t/a Cornell Institute of Training. All rights reserved. <br>
                    Designed and developed by <strong> <a href="https://slashkode.com.au" class="text-primary"
                            target="_blank" rel="noopener">Slashkode</a></strong>
                </p>
                <p class="text-white text-center"></p>
                <div class="footer-legal-links">
                    <a href="<?= BASE_PATH ?>/student-support#privacy">Privacy Policy</a>
                    <a href="<?= BASE_PATH ?>/sitemap.xml">Sitemap</a>
                </div>
            </div>
        </div>
    </div>
</footer>