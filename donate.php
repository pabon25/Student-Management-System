<?php include 'includes/header.php'; ?>

<section class="page-header">
    <div class="container">
        <h1>Donate</h1>
    </div>
</section>

<section class="donate-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <h2>Make a Difference Today</h2>
                <p class="lead">Your donation helps us continue our mission of bringing peace and development to communities across Africa.</p>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-6">
                <div class="donation-options">
                    <h3>Choose Your Impact</h3>
                    <div class="donation-amount-buttons">
                        <button class="btn btn-outline-primary donation-btn" data-amount="20">$20</button>
                        <button class="btn btn-outline-primary donation-btn" data-amount="50">$50</button>
                        <button class="btn btn-outline-primary donation-btn" data-amount="100">$100</button>
                        <button class="btn btn-outline-primary donation-btn" data-amount="200">$200</button>
                        <button class="btn btn-outline-primary donation-btn custom-amount">Custom Amount</button>
                    </div>

                    <div class="donation-frequency mt-4">
                        <h4>Donation Frequency</h4>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="frequency" id="oneTime" checked>
                            <label class="form-check-label" for="oneTime">One-time</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="frequency" id="monthly">
                            <label class="form-check-label" for="monthly">Monthly</label>
                        </div>
                    </div>

                    <div class="donation-form mt-4">
                        <h4>Register Your Interest</h4>
                        <p class="text-muted mb-3">Donations are processed manually. Please register your interest and we'll contact you with payment details.</p>

                        <?php if(isset($_GET['success'])): ?>
                            <div class="alert alert-success">Thank you for your interest! We'll contact you soon with payment details.</div>
                        <?php endif; ?>

                        <?php if(isset($_GET['error'])): ?>
                            <div class="alert alert-danger">Sorry, there was an error submitting your request. Please try again.</div>
                        <?php endif; ?>

                        <form action="process-donation" method="POST">
                            <div class="mb-3">
                                <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                            </div>
                            <div class="mb-3">
                                <input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
                            </div>
                            <div class="mb-3">
                                <input type="number" name="amount" class="form-control" placeholder="Donation Amount ($)" min="1" required>
                            </div>
                            <div class="mb-3">
                                <select name="frequency" class="form-control" required>
                                    <option value="">Select Frequency</option>
                                    <option value="one-time">One-time</option>
                                    <option value="monthly">Monthly</option>
                                    <option value="yearly">Yearly</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <textarea name="message" class="form-control" rows="3" placeholder="Optional message or dedication"></textarea>
                            </div>
                            <button type="submit" name="register_donation" class="btn btn-primary btn-lg w-100">Register Interest</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="donation-impact">
                    <h3>Your Impact</h3>
                    <div class="impact-cards">
                        <div class="impact-card">
                            <div class="impact-amount">$20</div>
                            <p>Provides school supplies for one student for a month</p>
                        </div>
                        <div class="impact-card">
                            <div class="impact-amount">$50</div>
                            <p>Supports health check-ups for 5 children</p>
                        </div>
                        <div class="impact-card">
                            <div class="impact-amount">$100</div>
                            <p>Funds peace-building workshop for 10 youth</p>
                        </div>
                        <div class="impact-card">
                            <div class="impact-amount">$200</div>
                            <p>Helps establish a small community library</p>
                        </div>
                    </div>

                    <div class="other-ways mt-5">
                        <h3>Other Ways to Give</h3>
                        <div class="accordion" id="otherWaysAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                        Bank Transfer
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#otherWaysAccordion">
                                    <div class="accordion-body">
                                        <p>Bank: Example Bank<br>
                                        Account Name: APAD in Africa<br>
                                        Account Number: XXXXXXXX<br>
                                        Swift Code: XXXXX</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                        Mobile Money
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#otherWaysAccordion">
                                    <div class="accordion-body">
                                        <p>MTN Mobile Money: XXXXXXXXXX<br>
                                        Airtel Money: XXXXXXXXXX</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>