<?php $pageTitle = 'Contact MERA'; include 'includes/header.php'; ?>
<section class="container py-5">
    <div class="row g-5">
        <div class="col-lg-5">
            <h1 class="fw-bold">Contact Us</h1>
            <p class="text-muted">Send MERA a message about products, orders, or business questions.</p>
            <p><strong>Email:</strong> hello@mera.test</p>
            <p><strong>Phone:</strong> +1 555 0134</p>
        </div>
        <div class="col-lg-7">
            <form class="border rounded p-4">
                <div class="mb-3"><label class="form-label">Name</label><input class="form-control"></div>
                <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email"></div>
                <div class="mb-3"><label class="form-label">Message</label><textarea class="form-control" rows="5"></textarea></div>
                <button type="button" class="btn btn-gold">Send Message</button>
            </form>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
