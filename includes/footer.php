<?php
// Определяем относительный путь в зависимости от текущего файла
$is_admin = strpos($_SERVER['PHP_SELF'], '/admin/') !== false;
$base = $is_admin ? '../' : '';
?>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Портал «Корочки.есть» — образовательная платформа</p>
            <p>Профессиональное развитие и повышение квалификации</p>
        </div>
    </footer>

    <script src="<?php echo $base; ?>js/notifications.js"></script>
</body>
</html>
