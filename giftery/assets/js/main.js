// Dark Mode Toggle
document.addEventListener('DOMContentLoaded', function() {
    const darkToggle = document.getElementById('darkModeToggle');
    if (darkToggle) {
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            darkToggle.innerHTML = '<i class="bi bi-sun-fill"></i>';
        }

        darkToggle.addEventListener('click', function() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            if (currentTheme === 'dark') {
                document.documentElement.removeAttribute('data-theme');
                localStorage.setItem('theme', 'light');
                darkToggle.innerHTML = '<i class="bi bi-moon-fill"></i>';
            } else {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                darkToggle.innerHTML = '<i class="bi bi-sun-fill"></i>';
            }
        });
    }

    // Auto close alerts
    setTimeout(function() {
        document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 4000);

    // Quantity input handlers
    document.querySelectorAll('.qty-input').forEach(function(input) {
        input.addEventListener('change', function() {
            if (this.value < 1) this.value = 1;
            updateCartItem(this.dataset.cartId, this.value);
        });
    });

    // Add to cart forms
    document.querySelectorAll('.add-to-cart-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            fetch('cart_add.php', {
                method: 'POST',
                body: formData
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Please login first');
                    window.location.href = 'login.php';
                }
            });
        });
    });
});

function updateCartItem(cartId, quantity) {
    fetch('cart_update.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'cart_id=' + cartId + '&quantity=' + quantity
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) location.reload();
    });
}

function removeCartItem(cartId) {
    if (confirm('Remove this item from cart?')) {
        fetch('cart_remove.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'cart_id=' + cartId
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success) location.reload();
        });
    }
}
