<footer>
    &copy; 2025 HappyPulse. Tüm hakları saklıdır.
</footer>

<script src="js/main.js"></script>

<?php if (isset($extra_js)): ?>
    <?php foreach ($extra_js as $js): ?>
        <script src="<?php echo $js; ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html> 