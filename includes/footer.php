<?php
if (!defined('MQS_ATT')) {
    return;
}

 $scriptPath = $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '';
 $isSubfolder = (strpos($scriptPath, '/teacher/') !== false || strpos($scriptPath, '/admin/') !== false);
 $base = $isSubfolder ? '..' : '.';
?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2026 Mu'assasah Qur'anic School Dtr. All rights reserved. Powered by Buniox Tech Solutions</p>
    </footer>

</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo $base; ?>/assets/js/main.js"></script>
    <script>
        document.querySelectorAll('.sidebar-toggle').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelector('.sidebar').classList.toggle('show');
            });
        });
    </script>
</body>
</html>