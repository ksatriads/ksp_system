<?php if(isset($_SESSION['user_id']) && isset($_SESSION['level'])): ?>
        </div>
    </div>
</div>
<?php endif; ?>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 3000);
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', e => { if(!confirm('Apakah Anda yakin?')) e.preventDefault(); });
    });
</script>
</body>
</html>