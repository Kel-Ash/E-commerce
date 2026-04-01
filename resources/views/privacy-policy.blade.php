<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - MyShop</title>
    <!-- Bootstrap CSS-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/ecommerce.css') }}">
    <style>
        .policy-section {
            margin-bottom: 3rem;
        }
        .policy-section h3 {
            color: #2563eb;
            margin-bottom: 1.5rem;
            font-weight: 600;
            border-bottom: 2px solid #f59e0b;
            padding-bottom: 0.5rem;
        }
        .policy-section h4 {
            color: #1e40af;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        .policy-section ul {
            margin-left: 1.5rem;
        }
        .policy-section li {
            margin-bottom: 0.5rem;
        }
        .highlight-box {
            background-color: #eff6ff;
            border-left: 4px solid #2563eb;
            padding: 1.5rem;
            margin: 1.5rem 0;
            border-radius: 0.5rem;
        }
        .table-of-contents {
            background-color: #f9fafb;
            padding: 2rem;
            border-radius: 0.5rem;
            margin-bottom: 3rem;
            border: 1px solid #e5e7eb;
        }
        .table-of-contents a {
            text-decoration: none;
            color: #2563eb;
            display: block;
            padding: 0.5rem 0;
            transition: color 0.3s;
        }
        .table-of-contents a:hover {
            color: #1e40af;
            padding-left: 0.5rem;
        }
        .last-updated {
            background-color: #fef3c7;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 2rem;
            border-left: 4px solid #f59e0b;
        }
    </style>
</head>
<body>
  
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-shop"></i> MyShop
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('deals') }}">Deals</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cart.index') }}">
                            <i class="bi bi-cart3"></i> Cart
                        </a>
                    </li>
                    @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Register</a>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                        </a>
                    </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 mb-3">
                        <i class="bi bi-shield-lock"></i> Privacy Policy
                    </h1>
                    <p class="lead">Your privacy is important to us. This policy explains how we collect, use, and protect your personal information.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    
                    <!-- Last Updated Notice -->
                    <div class="last-updated">
                        <strong><i class="bi bi-calendar-check"></i> Last Updated:</strong> March 10, 2026
                    </div>

                    <!-- Introduction -->
                    <div class="policy-section">
                        <p class="lead">
                            Welcome to MyShop. We respect your privacy and are committed to protecting your personal data. 
                            This privacy policy will inform you about how we look after your personal data when you visit 
                            our website and tell you about your privacy rights and how the law protects you.
                        </p>
                    </div>

                    <!-- Table of Contents -->
                    <div class="table-of-contents">
                        <h5 class="mb-3"><i class="bi bi-list-ul"></i> Table of Contents</h5>
                        <a href="#section-1">1. Information We Collect</a>
                        <a href="#section-2">2. How We Use Your Information</a>
                        <a href="#section-3">3. How We Store Your Information</a>
                        <a href="#section-4">4. Sharing Your Information</a>
                        <a href="#section-5">5. Cookies and Tracking Technologies</a>
                        <a href="#section-6">6. Your Privacy Rights</a>
                        <a href="#section-7">7. Data Security</a>
                        <a href="#section-8">8. Third-Party Links</a>
                        <a href="#section-9">9. Children's Privacy</a>
                        <a href="#section-10">10. Changes to This Policy</a>
                        <a href="#section-11">11. Contact Us</a>
                    </div>

                    <!-- Section 1: Information We Collect -->
                    <div class="policy-section" id="section-1">
                        <h3>1. Information We Collect</h3>
                        <p>We may collect, use, store and transfer different kinds of personal data about you:</p>
                        
                        <h4>1.1 Information You Provide to Us</h4>
                        <ul>
                            <li><strong>Account Information:</strong> Name, email address, password, phone number</li>
                            <li><strong>Profile Information:</strong> Username, preferences, interests</li>
                            <li><strong>Purchase Information:</strong> Billing address, shipping address, payment information</li>
                            <li><strong>Communication:</strong> Messages you send us, customer service requests, reviews</li>
                            <li><strong>Survey Responses:</strong> Feedback and opinions you provide</li>
                        </ul>

                        <h4>1.2 Information We Collect Automatically</h4>
                        <ul>
                            <li><strong>Device Information:</strong> IP address, browser type, operating system</li>
                            <li><strong>Usage Data:</strong> Pages visited, time spent, clicks, search queries</li>
                            <li><strong>Location Information:</strong> Geographic location based on IP address</li>
                            <li><strong>Cookies:</strong> Session data, preferences, shopping cart contents</li>
                        </ul>

                        <h4>1.3 Information from Third Parties</h4>
                        <ul>
                            <li>Payment processors for transaction verification</li>
                            <li>Delivery services for shipping updates</li>
                            <li>Analytics providers for website performance</li>
                            <li>Social media platforms if you connect your account</li>
                        </ul>
                    </div>

                    <!-- Section 2: How We Use Your Information -->
                    <div class="policy-section" id="section-2">
                        <h3>2. How We Use Your Information</h3>
                        <p>We use your personal information for the following purposes:</p>
                        
                        <h4>2.1 To Provide Our Services</h4>
                        <ul>
                            <li>Process and fulfill your orders</li>
                            <li>Manage your account and provide customer support</li>
                            <li>Send order confirmations and shipping notifications</li>
                            <li>Process payments and prevent fraudulent transactions</li>
                        </ul>

                        <h4>2.2 To Improve Our Services</h4>
                        <ul>
                            <li>Analyze user behavior to enhance website functionality</li>
                            <li>Develop new products and features</li>
                            <li>Conduct market research and customer surveys</li>
                            <li>Test and improve our customer service</li>
                        </ul>

                        <h4>2.3 To Communicate with You</h4>
                        <ul>
                            <li>Send promotional emails about new products and special offers (with your consent)</li>
                            <li>Provide updates about your orders</li>
                            <li>Respond to your inquiries and requests</li>
                            <li>Send important notices about changes to our terms or policies</li>
                        </ul>

                        <h4>2.4 For Legal and Security Purposes</h4>
                        <ul>
                            <li>Comply with legal obligations and law enforcement requests</li>
                            <li>Protect against fraud, spam, and abuse</li>
                            <li>Enforce our terms of service</li>
                            <li>Protect our rights and property</li>
                        </ul>

                        <div class="highlight-box">
                            <strong><i class="bi bi-info-circle"></i> Legal Basis:</strong>
                            We only use your personal data when the law allows us to. Most commonly, we use your data:
                            where you have given consent, where we need to perform a contract, where it's necessary for 
                            our legitimate interests, or where we need to comply with legal obligations.
                        </div>
                    </div>

                    <!-- Section 3: How We Store Your Information -->
                    <div class="policy-section" id="section-3">
                        <h3>3. How We Store Your Information</h3>
                        
                        <h4>3.1 Data Retention</h4>
                        <p>We will retain your personal information only for as long as necessary:</p>
                        <ul>
                            <li><strong>Account Data:</strong> Kept while your account is active and for 3 years after closure</li>
                            <li><strong>Transaction Records:</strong> Retained for 7 years for tax and legal purposes</li>
                            <li><strong>Marketing Data:</strong> Kept until you unsubscribe or request deletion</li>
                            <li><strong>Website Analytics:</strong> Aggregated data kept indefinitely; personal data for 26 months</li>
                        </ul>

                        <h4>3.2 Data Storage Location</h4>
                        <p>
                            Your data is stored on secure servers located in Ghana and may be processed by staff operating 
                            outside Ghana who work for us or one of our suppliers. We ensure appropriate safeguards are in 
                            place for international transfers.
                        </p>
                    </div>

                    <!-- Section 4: Sharing Your Information -->
                    <div class="policy-section" id="section-4">
                        <h3>4. Sharing Your Information</h3>
                        <p>We may share your personal information with the following parties:</p>

                        <h4>4.1 Service Providers</h4>
                        <ul>
                            <li><strong>Payment Processors:</strong> To handle secure payment transactions</li>
                            <li><strong>Shipping Companies:</strong> To deliver your orders</li>
                            <li><strong>Cloud Hosting:</strong> To store data securely</li>
                            <li><strong>Email Services:</strong> To send transactional and marketing emails</li>
                            <li><strong>Analytics Tools:</strong> To understand website usage</li>
                        </ul>

                        <h4>4.2 Business Transfers</h4>
                        <p>
                            If we merge with or are acquired by another company, or sell our assets, your information 
                            may be transferred to the new owners.
                        </p>

                        <h4>4.3 Legal Requirements</h4>
                        <p>We may disclose your information if required by law or in response to valid legal requests.</p>

                        <div class="highlight-box">
                            <strong><i class="bi bi-shield-check"></i> We Never:</strong>
                            Sell your personal information to third parties for their marketing purposes without your 
                            explicit consent.
                        </div>
                    </div>

                    <!-- Section 5: Cookies -->
                    <div class="policy-section" id="section-5">
                        <h3>5. Cookies and Tracking Technologies</h3>
                        
                        <h4>5.1 What Are Cookies?</h4>
                        <p>
                            Cookies are small text files placed on your device to help the website provide a better user 
                            experience. They help us remember your preferences and understand how you use our site.
                        </p>

                        <h4>5.2 Types of Cookies We Use</h4>
                        <ul>
                            <li><strong>Essential Cookies:</strong> Required for the website to function (login, cart)</li>
                            <li><strong>Performance Cookies:</strong> Help us understand how visitors use our site</li>
                            <li><strong>Functionality Cookies:</strong> Remember your preferences and settings</li>
                            <li><strong>Marketing Cookies:</strong> Track your browsing to show relevant ads</li>
                        </ul>

                        <h4>5.3 Managing Cookies</h4>
                        <p>
                            You can control and/or delete cookies through your browser settings. However, removing 
                            essential cookies may affect website functionality and your shopping experience.
                        </p>
                    </div>

                    <!-- Section 6: Your Privacy Rights -->
                    <div class="policy-section" id="section-6">
                        <h3>6. Your Privacy Rights</h3>
                        <p>Under data protection laws, you have the following rights:</p>

                        <h4>6.1 Access</h4>
                        <p>Request a copy of the personal data we hold about you.</p>

                        <h4>6.2 Correction</h4>
                        <p>Request correction of inaccurate or incomplete personal data.</p>

                        <h4>6.3 Deletion</h4>
                        <p>Request deletion of your personal data (right to be forgotten).</p>

                        <h4>6.4 Restriction</h4>
                        <p>Request restriction of processing of your personal data.</p>

                        <h4>6.5 Portability</h4>
                        <p>Request transfer of your data to another service provider.</p>

                        <h4>6.6 Objection</h4>
                        <p>Object to processing of your personal data for direct marketing purposes.</p>

                        <h4>6.7 Withdraw Consent</h4>
                        <p>Withdraw your consent at any time where we rely on consent to process your data.</p>

                        <div class="highlight-box">
                            <strong><i class="bi bi-envelope"></i> Exercise Your Rights:</strong>
                            To exercise any of these rights, please contact us at privacy@myshop.com or through your 
                            account settings. We will respond within 30 days.
                        </div>
                    </div>

                    <!-- Section 7: Data Security -->
                    <div class="policy-section" id="section-7">
                        <h3>7. Data Security</h3>
                        <p>We implement appropriate technical and organizational measures to protect your personal data:</p>

                        <h4>7.1 Security Measures</h4>
                        <ul>
                            <li><strong>Encryption:</strong> SSL/TLS encryption for data transmission</li>
                            <li><strong>Secure Storage:</strong> Encrypted databases and secure servers</li>
                            <li><strong>Access Controls:</strong> Limited access to authorized personnel only</li>
                            <li><strong>Regular Audits:</strong> Security assessments and vulnerability testing</li>
                            <li><strong>Employee Training:</strong> Staff trained on data protection practices</li>
                        </ul>

                        <h4>7.2 Your Responsibility</h4>
                        <ul>
                            <li>Keep your password secure and confidential</li>
                            <li>Do not share your account with others</li>
                            <li>Log out after using shared computers</li>
                            <li>Report any suspicious activity immediately</li>
                        </ul>

                        <div class="highlight-box">
                            <strong><i class="bi bi-exclamation-triangle"></i> Data Breach:</strong>
                            In the unlikely event of a data breach, we will notify affected users and relevant authorities 
                            within 72 hours as required by law.
                        </div>
                    </div>

                    <!-- Section 8: Third-Party Links -->
                    <div class="policy-section" id="section-8">
                        <h3>8. Third-Party Links</h3>
                        <p>
                            Our website may contain links to third-party websites. We are not responsible for the privacy 
                            practices of these sites. We encourage you to read their privacy policies before providing any 
                            personal information.
                        </p>
                    </div>

                    <!-- Section 9: Children's Privacy -->
                    <div class="policy-section" id="section-9">
                        <h3>9. Children's Privacy</h3>
                        <p>
                            Our services are not intended for children under 13 years of age. We do not knowingly collect 
                            personal information from children. If you are a parent and believe your child has provided us 
                            with personal information, please contact us immediately.
                        </p>
                    </div>

                    <!-- Section 10: Changes to This Policy -->
                    <div class="policy-section" id="section-10">
                        <h3>10. Changes to This Policy</h3>
                        <p>
                            We may update this privacy policy from time to time to reflect changes in our practices or for 
                            legal, operational, or regulatory reasons. We will notify you of any material changes by:
                        </p>
                        <ul>
                            <li>Posting the new policy on this page</li>
                            <li>Updating the "Last Updated" date</li>
                            <li>Sending you an email notification (for significant changes)</li>
                        </ul>
                        <p>
                            Your continued use of our services after such changes constitutes your acceptance of the 
                            updated policy.
                        </p>
                    </div>

                    <!-- Section 11: Contact Us -->
                    <div class="policy-section" id="section-11">
                        <h3>11. Contact Us</h3>
                        <p>If you have any questions, concerns, or requests regarding this privacy policy, please contact us:</p>
                        
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary">
                                            <i class="bi bi-envelope"></i> Email
                                        </h5>
                                        <p class="mb-0">kellyashley214@gmail.com</p>
                                        <p class="text-muted small">Response time: 1-3 business days</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary">
                                            <i class="bi bi-geo-alt"></i> Mailing Address
                                        </h5>
                                        <p class="mb-0">MyShop Privacy Team<br>
                                        123 Commerce Street<br>
                                        Accra, Ghana</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info mt-4">
                            <i class="bi bi-info-circle"></i> 
                            <strong>Data Protection Officer:</strong> For privacy-related inquiries specific to data 
                            protection regulations, you can contact our Data Protection Officer at kellyashley214@gmail.com
                        </div>
                    </div>

                    <!-- Back to Top Button -->
                    <div class="text-center mt-5 mb-3">
                        <a href="#" class="btn btn-primary">
                            <i class="bi bi-arrow-up"></i> Back to Top
                        </a>
                        <a href="{{ url('/') }}" class="btn btn-outline-primary">
                            <i class="bi bi-house"></i> Return to Home
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <h5><i class="bi bi-shop"></i> MyShop</h5>
                    <p class="text-muted">Your one-stop shop for quality products at amazing prices. Shop with confidence!</p>
                    <div class="mt-3">
                        <a href="#" class="me-3"><i class="bi bi-facebook" style="font-size: 1.5rem;"></i></a>
                        <a href="#" class="me-3"><i class="bi bi-twitter" style="font-size: 1.5rem;"></i></a>
                        <a href="#" class="me-3"><i class="bi bi-instagram" style="font-size: 1.5rem;"></i></a>
                        <a href="#"><i class="bi bi-youtube" style="font-size: 1.5rem;"></i></a>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('about') }}">About Us</a></li>
                        <li class="mb-2"><a href="{{ route('contact') }}">Contact Us</a></li>
                        <li class="mb-2"><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                        <li class="mb-2"><a href="#">Terms & Conditions</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Categories</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#">Electronics</a></li>
                        <li class="mb-2"><a href="#">Fashion</a></li>
                        <li class="mb-2"><a href="#">Home & Living</a></li>
                        <li class="mb-2"><a href="#">Sports & Outdoors</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Newsletter</h5>
                    <p class="text-muted small">Subscribe to get special offers and updates.</p>
                    <form>
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Your email">
                            <button class="btn btn-warning text-white" type="submit">
                                <i class="bi bi-send"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <hr class="mt-4" style="border-color: rgba(255,255,255,0.1);">
            <div class="text-center py-3">
                <p class="mb-0 footer-copyright">&copy; 2025 MyShop. All rights reserved. Made with <i class="bi bi-heart-fill text-danger"></i> NodgodKeli</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+Y6G3bW7WYE3UGW/j9F9i2D4A2X8E" crossorigin="anonymous"></script>
</body>
</html>
