<!-- Map Header -->
    <section class="pt-5 mt-5">
        <div class="container pt-5">
            <div class="contact-map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3497.1234567890!2d77.7068!3d28.9845!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390c65417a4a7b1b%3A0x1f2c3d4e5f678901!2sShastri%20Nagar%2C%20Meerut%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1716345600000!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="pb-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <!-- Contact Form -->
                <div class="col-lg-7">
                    <div class="glass-card p-4 p-md-5 mt-lg-5">
                        <h2 class="fw-bold mb-4">Send Us a Message</h2>
                        <p class="text-muted mb-4">Have questions? We're here to help you find your perfect space.</p>
                        
                        <form class="needs-validation" method="POST" action="<?= htmlspecialchars($userPageUrl('send-contact'), ENT_QUOTES, 'UTF-8') ?>" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Full Name</label>
                                    <input type="text" name="contact_name" class="form-control form-control-premium" placeholder="John Doe" required>
                                    <div class="invalid-feedback">Please enter your name.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-600">Email Address</label>
                                    <input type="email" name="contact_email" class="form-control form-control-premium" placeholder="john@example.com" required>
                                    <div class="invalid-feedback">Please enter a valid email.</div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-600">Subject</label>
                                    <input type="text" name="contact_subject" class="form-control form-control-premium" placeholder="Property Inquiry" required>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-600">Message</label>
                                    <textarea class="form-control form-control-premium" name="contact_message" rows="5" placeholder="How can we help you?" required></textarea>
                                    <div class="invalid-feedback">Please enter your message.</div>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-premium btn-primary-premium px-5 py-3 w-100">
                                        <i class="fas fa-paper-plane me-2"></i> Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Contact Info -->
                <div class="col-lg-5">
                    <div class="contact-info-card mt-lg-5 d-flex flex-column justify-content-center">
                        <h2 class="fw-bold mb-4 text-white">Contact Information</h2>
                        <div class="d-flex mb-4">
                            <div class="fs-4 me-3"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <h5 class="fw-bold mb-1">Our Office</h5>
                                <p class="mb-0 opacity-75">45 Shastri Nagar, Garh Road,<br>Meerut, Uttar Pradesh 250004</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <div class="fs-4 me-3"><i class="fas fa-phone-alt"></i></div>
                            <div>
                                <h5 class="fw-bold mb-1">Call Us</h5>
                                <p class="mb-0 opacity-75">+91 98765 43210</p>
                                <p class="mb-0 opacity-75">+91 80378 67890</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <div class="fs-4 me-3"><i class="fas fa-envelope"></i></div>
                            <div>
                                <h5 class="fw-bold mb-1">Email Us</h5>
                                <p class="mb-0 opacity-75">sales@realspaces.com</p>
                                <p class="mb-0 opacity-75">support@realspaces.com</p>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-top border-white border-opacity-25">
                            <h5 class="fw-bold mb-3">Follow Us</h5>
                            <div class="d-flex gap-3 fs-4">
                                <a href="#" class="text-white"><i class="fab fa-facebook"></i></a>
                                <a href="#" class="text-white"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="text-white"><i class="fab fa-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    

    <!-- Scripts -->
