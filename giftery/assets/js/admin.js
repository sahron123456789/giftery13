document.addEventListener('DOMContentLoaded', function() {
    // Confirm delete
    document.querySelectorAll('.btn-delete').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item?')) {
                e.preventDefault();
            }
        });
    });

    // Print invoice
    document.querySelectorAll('.btn-print').forEach(function(btn) {
        btn.addEventListener('click', function() {
            window.print();
        });
    });

    // Sidebar toggle for mobile
    var sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
        });
    }
});
