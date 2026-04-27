<?php include 'includes/header.php'; ?>

<main>
    <section class="section-title" style="padding-top: 100px;">
        <div class="container">
            <h2>Contact Us</h2>
            <div class="underline"></div>
            <p style="margin-top: 20px;">Have questions or want to collaborate? Send us a message!</p>
        </div>
    </section>

    <section>
        <div class="container">
            <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 30px; text-align: center;">
                    <strong>Success!</strong> Your message has been sent. We will get back to you shortly.
                </div>
            <?php endif; ?>

            <div class="contact-container">
                <div class="contact-info">
                    <h3 style="color: var(--primary-green); margin-bottom: 20px;">Get in Touch</h3>
                    <p style="margin-bottom: 30px;">We're always looking for new partners and eco-enthusiasts. Reach out to us through any of these channels.</p>
                    
                    <div style="margin-bottom: 20px; display: flex; align-items: center; gap: 15px;">
                        <i class="fas fa-map-marker-alt" style="color: var(--primary-green); font-size: 20px;"></i>
                        <div>
                            <strong>Location:</strong>
                            <p>123 Green Ave, Nature City, 56789</p>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px; display: flex; align-items: center; gap: 15px;">
                        <i class="fas fa-envelope" style="color: var(--primary-green); font-size: 20px;"></i>
                        <div>
                            <strong>Email:</strong>
                            <p>contact@ecolife.com</p>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px; display: flex; align-items: center; gap: 15px;">
                        <i class="fas fa-phone" style="color: var(--primary-green); font-size: 20px;"></i>
                        <div>
                            <strong>Phone:</strong>
                            <p>+1 234 567 890</p>
                        </div>
                    </div>
                </div>

                <div class="contact-form">
                    <form action="php/process_contact.php" method="POST" id="contactForm">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" placeholder="Your Name" required>
                            <span class="error-msg" id="nameError" style="color: red; font-size: 0.8rem; display: none;">Please enter your name.</span>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="Your Email" required>
                            <span class="error-msg" id="emailError" style="color: red; font-size: 0.8rem; display: none;">Please enter a valid email address.</span>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="5" placeholder="Your Message" required></textarea>
                            <span class="error-msg" id="messageError" style="color: red; font-size: 0.8rem; display: none;">Please enter your message.</span>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
