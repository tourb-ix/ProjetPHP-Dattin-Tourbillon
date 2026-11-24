        <footer>
            <section class="footer_bloc">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="/homepage/homepage.php">Home</a></li>
                    <li><a href="/search/search.php">Search</a></li>
                    <li><a href="/category/categories.php">Categories</a></li>
                    <li><a href="/profile/profile.php">Profile</a></li>
                    <li><a href="/login_register/register.php">Register</a></li>
                    <li><a href="/login_register/login.php">Login</a></li>
                </ul>
            </section>

            <section class="footer_bloc">
                <h3>Social Media</h3>
                <ul>
                    <li>
                        <a href="/error.php">
                            <img src="/common/facebook.png"
                                alt="Logo Facebook"
                                class="social_icon">
                            Facebook
                        </a>
                    </li>

                    <li>
                        <a href="/error.php">
                            <img src="/common/instagram.png"
                                alt="Logo Instagram"
                                class="social_icon">
                            Instagram
                        </a>
                    </li>

                    <li>
                        <a href="/error.php">
                            <img src="/common/tiktok.png"
                                alt="Logo TikTok"
                                class="social_icon">
                            TikTok
                        </a>
                    </li>
                </ul>
            </section>

            <section class="footer_bloc">
                <h3>Copyrights</h3>
                <ul>
                    <li><a href="/error.php">Copyrights</a></li>
                    <li><a href="/error.php">Privacy Policy</a></li>
                    <li><a href="/error.php">About Cookies</a></li>
                    <li><a href="/error.php">Terms of Use</a></li>
                </ul>
            </section>

            
            <section class="footer_bloc">
                <h3>Credits</h3>
                <ul>
                    <li>Development : Théo et JB</li>
                    <li>Design : Théo et JB</li>
                    <li>Database : Théo et JB</li>
                    <li>© 2026 Internet Movies Database & Co</li>
                </ul>
            </section>
        </footer>
        <?php 
            if (!empty($links_js)) {
                foreach ($links_js as $js) {
                    echo "<script src=$js type='text/javascript'></script>";
                }
            }
        ?>
    </body>
</html>