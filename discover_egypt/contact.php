<?php 
include 'includes/header.php'; 
include 'includes/navbar.php'; 
?>

<div class="container mt-5 pt-4 mb-5">
    <div class="text-center mb-5 pb-3">
        <h1 class="display-4 fw-bold" style="color: var(--navy);">Contact Us</h1>
        <p class="lead text-muted mt-3">Have questions? We'd love to hear from you.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm" style="border-radius: 10px; overflow: hidden;">
                <div class="row g-0">
                    
                   
                    <div class="col-md-5 p-5 text-white d-flex flex-column justify-content-center" style="background-color: var(--navy);">
                        <h3 class="fw-bold mb-4" style="color: var(--gold); font-family: 'Playfair Display', serif;">Get in Touch</h3>
                        <p class="small text-white-50 mb-5" style="line-height: 1.8;">
                            Feel free to reach out to us for any inquiries, travel advice, or custom tour requests. Our team is always here to help.
                        </p>
                        
                        <div class="d-flex align-items-center mb-4">
                            <div class="me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 50%;">
                                <i class="fa-solid fa-location-dot" style="color: var(--gold);"></i>
                            </div>
                            <div>
                                <small class="text-white-50 d-block">Location</small>
                                <span class="small fw-bold">Cairo, Egypt</span>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center mb-4">
                            <div class="me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 50%;">
                                <i class="fa-regular fa-envelope" style="color: var(--gold);"></i>
                            </div>
                            <div>
                                <small class="text-white-50 d-block">Email</small>
                                <span class="small fw-bold">info@discoveregypt.com</span>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center">
                            <div class="me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 50%;">
                                <i class="fa-solid fa-phone" style="color: var(--gold);"></i>
                            </div>
                            <div>
                                <small class="text-white-50 d-block">Phone</small>
                                <span class="small fw-bold">+20 123 456 7890</span>
                            </div>
                        </div>
                    </div>

                   
                    <div class="col-md-7 p-5 bg-white">
                        <h4 class="fw-bold mb-4" style="color: var(--navy);">Send us a Message</h4>
                        
                        <form onsubmit="event.preventDefault(); alert('Thank you! Your message has been sent successfully.'); this.reset();">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small fw-bold">Full Name</label>
                                    <input type="text" class="form-control rounded-0" placeholder="e.g. John Doe" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small fw-bold">Email Address</label>
                                    <input type="email" class="form-control rounded-0" placeholder="e.g. john@example.com" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Subject</label>
                                <input type="text" class="form-control rounded-0" placeholder="What is this regarding?">
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-muted small fw-bold">Message</label>
                                <textarea class="form-control rounded-0" rows="5" placeholder="Write your message here..." required></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-dark rounded-0 px-4 py-2" style="background-color: var(--navy); letter-spacing: 1px; width: 100%;">
                                SEND MESSAGE <i class="fa-solid fa-paper-plane ms-2"></i>
                            </button>
                        </form>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>