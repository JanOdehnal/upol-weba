

            </main>
        </div>
    </div>
    <script>
        window.SESSION = <?= json_encode(  // al help :-)
            ['user_role' => $_SESSION['user_role'] ?? null],
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        ) ?>;
    </script>
    <script type="module" src="/js/ultils/validators.js?v=3"></script>
    <script type="module" src="/js/ultils/api.js?v=2"></script>
    <footer class="footer mt-auto py-3 bg-light">
        <div class="container">
            <span class="text-muted">© 2026 Simple Dashboard. All rights reserved.</span>
        </div>
    </footer>
</body>
