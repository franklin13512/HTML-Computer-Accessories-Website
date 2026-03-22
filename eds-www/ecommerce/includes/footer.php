<?php if(!defined('FOOTER_INCLUDED')): ?>
    </main>

    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-laptop me-2"></i>PC Shop</h5>
                    <p>Professional supplier of computer accessories, providing you with the highest quality products and services.</p>
                </div>
                <div class="col-md-4">
                    <h5>Simple Link</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-light">Home</a></li>
                        <li><a href="products.php" class="text-light">All products</a></li>
                    </ul>
                </div>
            </div>
            <hr class="bg-light">
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    function addToCart(productId) {
        fetch('add_to_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'product_id=' + productId
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('All commendities are in cart£¡');

                location.reload();
            } else {
                alert('Fail to add: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Server connected');
        });
    }
    </script>
</body>
</html>
<?php endif; ?>