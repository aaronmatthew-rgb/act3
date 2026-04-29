</div><!-- end page-content -->
</div><!-- end main-content -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto-dismiss alerts after 4s
    setTimeout(() => {
        document.querySelectorAll('.alert-custom').forEach(el => {
            el.style.transition = 'opacity .5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);

    // Confirm delete
    function confirmDelete(form) {
        return confirm('Are you sure you want to delete this record? This cannot be undone.');
    }
</script>
</body>
</html>
