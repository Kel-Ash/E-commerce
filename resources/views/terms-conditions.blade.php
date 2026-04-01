<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions - MyShop</title>
    <!-- Bootstrap CSS-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/ecommerce.css') }}">
    <style>
        .terms-section {
            margin-bottom: 3rem;
        }
        .terms-section h3 {
            color: #2563eb;
            margin-bottom: 1.5rem;
            font-weight: 600;
            border-bottom: 2px solid #f59e0b;
            padding-bottom: 0.5rem;
        }
        .terms-section h4 {
            color: #1e40af;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        .terms-section ul, .terms-section ol {
            margin-left: 1.5rem;
        }
        .terms-section li {
            margin-bottom: 0.5rem;
        }
        .important-box {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 1.5rem;
            margin: 1.5rem 0;
            border-radius: 0.5rem;
        }
        .info-box {
            background-color: #eff6ff;
            border-left: 4px solid #2563eb;
            padding: 1.5rem;
            margin: 1.5rem 0;
            border-radius: 0.5rem;
        }
        .warning-box {
            background-color: #fee2e2;
            border-left: 4px solid #dc2626;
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
            transition: all 0.3s;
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
        .acceptance-box {
            background: red;
            color: white;
            padding: 2rem;
            border-radius: 0.5rem;
            margin-bottom: 2rem;
            text-align: center;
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
                        <a class="nav-link" href="{{ route('contact') }}">Contact</a>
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
                        <i class="bi bi-file-text"></i> Terms & Conditions
                    </h1>
                    <p class="lead">Please read these terms carefully before using our services</p>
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

                    <!-- Acceptance Box -->
                    <div class="acceptance-box">
                        <h4 class="mb-3"><i class="bi bi-check-circle"></i> Agreement to Terms</h4>
                        <p class="mb-0">
                            By accessing and using MyShop, you accept and agree to be bound by these Terms and Conditions. 
                            If you do not agree to these terms, please do not use our services.
                        </p>
                    </div>

                    <!-- Table of Contents -->
                    <div class="table-of-contents">
                        <h5 class="mb-3"><i class="bi bi-list-ul"></i> Table of Contents</h5>
                        <a href="#section-1">1. General Terms</a>
                        <a href="#section-2">2. User Accounts</a>
                        <a href="#section-3">3. Products and Services</a>
                        <a href="#section-4">4. Pricing and Payment</a>
                        <a href="#section-5">5. Orders and Fulfillment</a>
                        <a href="#section-6">6. Shipping and Delivery</a>
                        <a href="#section-7">7. Returns and Refunds</a>
                        <a href="#section-8">8. User Conduct</a>
                        <a href="#section-9">9. Intellectual Property</a>
                        <a href="#section-10">10. Disclaimers and Warranties</a>
                        <a href="#section-11">11. Limitation of Liability</a>
                        <a href="#section-12">12. Indemnification</a>
                        <a href="#section-13">13. Termination</a>
                        <a href="#section-14">14. Governing Law</a>
                        <a href="#section-15">15. Dispute Resolution</a>
                        <a href="#section-16">16. Changes to Terms</a>
                        <a href="#section-17">17. Contact Information</a>
                    </div>

                    <!-- Section 1: General Terms -->
                    <div class="terms-section" id="section-1">
                        <h3>1. General Terms</h3>
                        
                        <h4>1.1 Acceptance of Terms</h4>
                        <p>
                            These Terms and Conditions ("Terms") govern your access to and use of the MyShop website, 
                            mobile applications, and services (collectively, the "Services"). By creating an account, 
                            making a purchase, or using our Services, you acknowledge that you have read, understood, 
                            and agree to be bound by these Terms.
                        </p>

                        <h4>1.2 Eligibility</h4>
                        <p>You must meet the following requirements to use our Services:</p>
                        <ul>
                            <li>Be at least 18 years of age or the age of majority in your jurisdiction</li>
                            <li>Have the legal capacity to enter into binding contracts</li>
                            <li>Not be prohibited from using our Services under applicable laws</li>
                            <li>Provide accurate and complete information when required</li>
                        </ul>

                        <h4>1.3 Modifications to Terms</h4>
                        <p>
                            We reserve the right to modify these Terms at any time. Changes will be effective immediately 
                            upon posting to the website. Your continued use of our Services after changes constitutes 
                            acceptance of the modified Terms.
                        </p>
                    </div>

                    <!-- Section 2: User Accounts -->
                    <div class="terms-section" id="section-2">
                        <h3>2. User Accounts</h3>
                        
                        <h4>2.1 Account Creation</h4>
                        <p>To access certain features, you must create an account by providing:</p>
                        <ul>
                            <li>Valid email address</li>
                            <li>Secure password</li>
                            <li>Accurate personal information</li>
                            <li>Current contact details</li>
                        </ul>

                        <h4>2.2 Account Security</h4>
                        <p>You are responsible for:</p>
                        <ul>
                            <li>Maintaining the confidentiality of your password</li>
                            <li>All activities that occur under your account</li>
                            <li>Notifying us immediately of any unauthorized access</li>
                            <li>Ensuring your account information is accurate and up-to-date</li>
                        </ul>

                        <div class="warning-box">
                            <strong><i class="bi bi-exclamation-triangle"></i> Security Warning:</strong>
                            Never share your password with anyone. MyShop will never ask for your password via email 
                            or phone. If you suspect unauthorized access, change your password immediately and contact 
                            our support team.
                        </div>

                        <h4>2.3 Account Termination</h4>
                        <p>
                            We reserve the right to suspend or terminate your account if you violate these Terms, 
                            engage in fraudulent activity, or for any other reason at our sole discretion. You may 
                            also close your account at any time through your account settings or by contacting support.
                        </p>
                    </div>

                    <!-- Section 3: Products and Services -->
                    <div class="terms-section" id="section-3">
                        <h3>3. Products and Services</h3>
                        
                        <h4>3.1 Product Descriptions</h4>
                        <p>
                            We strive to provide accurate product descriptions, images, and specifications. However, 
                            we do not warrant that product descriptions or other content is accurate, complete, reliable, 
                            current, or error-free. Product colors may vary due to display settings.
                        </p>

                        <h4>3.2 Availability</h4>
                        <ul>
                            <li>Products are subject to availability and may be discontinued without notice</li>
                            <li>We reserve the right to limit quantities purchased per person or order</li>
                            <li>Product availability is updated regularly but not guaranteed in real-time</li>
                            <li>We may refuse orders in our sole discretion</li>
                        </ul>

                        <h4>3.3 Product Changes</h4>
                        <p>
                            Manufacturers may change product specifications without notice. We are not responsible 
                            for changes made by manufacturers after products are listed on our website.
                        </p>
                    </div>

                    <!-- Section 4: Pricing and Payment -->
                    <div class="terms-section" id="section-4">
                        <h3>4. Pricing and Payment</h3>
                        
                        <h4>4.1 Pricing</h4>
                        <ul>
                            <li>All prices are displayed in Ghanaian Cedis (GH₵) unless otherwise stated</li>
                            <li>Prices are subject to change without notice</li>
                            <li>We are not responsible for typographical errors in pricing</li>
                            <li>The price charged will be the price displayed at checkout</li>
                            <li>Taxes and shipping costs are calculated at checkout</li>
                        </ul>

                        <div class="important-box">
                            <strong><i class="bi bi-info-circle"></i> Price Error Policy:</strong>
                            If we discover a pricing error after you've placed an order, we will contact you to inform 
                            you of the error. You will have the option to either pay the correct price or cancel your 
                            order for a full refund.
                        </div>

                        <h4>4.2 Payment Methods</h4>
                        <p>We accept the following payment methods:</p>
                        <ul>
                            <li>Credit/Debit Cards (Visa, Mastercard, etc.)</li>
                            <li>Mobile Money</li>
                            <li>Bank Transfer</li>
                            <li>Cash on Delivery (where available)</li>
                        </ul>

                        <h4>4.3 Payment Processing</h4>
                        <p>
                            Payment is processed through secure third-party payment processors. By providing payment 
                            information, you represent that you are authorized to use the payment method and authorize 
                            us to charge all amounts to your payment method.
                        </p>

                        <h4>4.4 Failed Payments</h4>
                        <p>
                            If payment fails or is declined, we reserve the right to cancel your order. You are 
                            responsible for ensuring sufficient funds are available.
                        </p>
                    </div>

                    <!-- Section 5: Orders and Fulfillment -->
                    <div class="terms-section" id="section-5">
                        <h3>5. Orders and Fulfillment</h3>
                        
                        <h4>5.1 Order Acceptance</h4>
                        <p>
                            Your receipt of an order confirmation does not constitute our acceptance of your order. 
                            We reserve the right to accept or decline your order for any reason, including product 
                            availability, errors in pricing or product information, or suspected fraud.
                        </p>

                        <h4>5.2 Order Confirmation</h4>
                        <p>After placing an order, you will receive:</p>
                        <ul>
                            <li>Order confirmation email with order details</li>
                            <li>Shipping confirmation when order is dispatched</li>
                            <li>Tracking information (when available)</li>
                            <li>Delivery notification</li>
                        </ul>

                        <h4>5.3 Order Modifications</h4>
                        <p>
                            Once an order is placed, you have a limited time window to modify or cancel it. Contact 
                            customer support immediately if you need to make changes. We cannot guarantee modifications 
                            after processing has begun.
                        </p>

                        <h4>5.4 Order Cancellation</h4>
                        <p>We reserve the right to cancel orders in the following situations:</p>
                        <ul>
                            <li>Product is out of stock or discontinued</li>
                            <li>Pricing or product information error</li>
                            <li>Payment authorization fails</li>
                            <li>Suspected fraudulent activity</li>
                            <li>Inability to verify shipping address</li>
                        </ul>
                    </div>

                    <!-- Section 6: Shipping and Delivery -->
                    <div class="terms-section" id="section-6">
                        <h3>6. Shipping and Delivery</h3>
                        
                        <h4>6.1 Shipping Locations</h4>
                        <p>
                            We currently ship to addresses within Ghana. International shipping may be available for 
                            select products. Shipping restrictions may apply to certain locations or products.
                        </p>

                        <h4>6.2 Delivery Time</h4>
                        <p>Estimated delivery times:</p>
                        <ul>
                            <li><strong>Standard Delivery:</strong> 3-7 business days</li>
                            <li><strong>Express Delivery:</strong> 1-3 business days</li>
                            <li><strong>Same-Day Delivery:</strong> Orders placed before 12 PM (select areas only)</li>
                        </ul>

                        <div class="info-box">
                            <strong><i class="bi bi-clock"></i> Important:</strong>
                            Delivery times are estimates only and may be affected by factors beyond our control, 
                            including weather, holidays, customs delays, or carrier issues. We are not liable for 
                            delays in delivery.
                        </div>

                        <h4>6.3 Shipping Costs</h4>
                        <p>
                            Shipping costs are calculated at checkout based on weight, dimensions, destination, and 
                            delivery speed. Free shipping may be available for orders exceeding a specified amount.
                        </p>

                        <h4>6.4 Delivery Requirements</h4>
                        <ul>
                            <li>Provide accurate and complete delivery address</li>
                            <li>Someone must be available to receive the package</li>
                            <li>Sign for delivery when required</li>
                            <li>Inspect package upon delivery for damage</li>
                        </ul>

                        <h4>6.5 Failed Delivery</h4>
                        <p>
                            If delivery fails due to incorrect address, inability to contact recipient, or refusal 
                            to accept delivery, additional charges may apply for redelivery or return shipping.
                        </p>
                    </div>

                    <!-- Section 7: Returns and Refunds -->
                    <div class="terms-section" id="section-7">
                        <h3>7. Returns and Refunds</h3>
                        
                        <h4>7.1 Return Policy</h4>
                        <p>We accept returns within <strong>30 days</strong> of delivery for most products, subject to:</p>
                        <ul>
                            <li>Products must be unused and in original condition</li>
                            <li>Original packaging and tags must be intact</li>
                            <li>Proof of purchase required (order number or receipt)</li>
                            <li>Some products may be non-returnable (see exclusions below)</li>
                        </ul>

                        <h4>7.2 Non-Returnable Items</h4>
                        <ul>
                            <li>Perishable goods (food, flowers)</li>
                            <li>Personal care items (cosmetics, underwear)</li>
                            <li>Digital products and gift cards</li>
                            <li>Custom or personalized items</li>
                            <li>Products marked as non-returnable</li>
                        </ul>

                        <h4>7.3 Return Process</h4>
                        <ol>
                            <li>Contact customer support to initiate return</li>
                            <li>Receive return authorization and instructions</li>
                            <li>Package item securely with all original materials</li>
                            <li>Ship to provided address (return shipping costs may apply)</li>
                            <li>Receive refund after inspection (3-7 business days)</li>
                        </ol>

                        <h4>7.4 Refunds</h4>
                        <p>Once return is received and inspected:</p>
                        <ul>
                            <li>Approved refunds processed within 3-7 business days</li>
                            <li>Refunds issued to original payment method</li>
                            <li>Shipping costs are non-refundable (unless our error)</li>
                            <li>Partial refunds may apply for items not in original condition</li>
                        </ul>

                        <h4>7.5 Damaged or Defective Items</h4>
                        <p>
                            If you receive damaged or defective products, contact us within 7 days of delivery with 
                            photos and description. We will provide replacement or full refund including shipping costs.
                        </p>

                        <div class="important-box">
                            <strong><i class="bi bi-box-seam"></i> Tip:</strong>
                            Always inspect your package upon delivery. If outer packaging shows damage, note it with 
                            the carrier and take photos before opening.
                        </div>
                    </div>

                    <!-- Section 8: User Conduct -->
                    <div class="terms-section" id="section-8">
                        <h3>8. User Conduct</h3>
                        
                        <h4>8.1 Prohibited Activities</h4>
                        <p>You agree NOT to:</p>
                        <ul>
                            <li>Use the Services for any illegal purpose or violate any laws</li>
                            <li>Impersonate any person or entity</li>
                            <li>Transmit viruses, malware, or harmful code</li>
                            <li>Attempt to gain unauthorized access to our systems</li>
                            <li>Scrape, harvest, or collect user data without permission</li>
                            <li>Interfere with the proper functioning of the Services</li>
                            <li>Post false, misleading, or fraudulent content</li>
                            <li>Harass, abuse, or harm other users</li>
                            <li>Engage in fraudulent transactions or chargebacks</li>
                        </ul>

                        <h4>8.2 Reviews and Content</h4>
                        <p>When posting reviews or content, you agree to:</p>
                        <ul>
                            <li>Provide honest and accurate information</li>
                            <li>Not post offensive, defamatory, or inappropriate content</li>
                            <li>Grant us license to use your content</li>
                            <li>Not violate intellectual property rights</li>
                        </ul>

                        <div class="warning-box">
                            <strong><i class="bi bi-shield-exclamation"></i> Consequences:</strong>
                            Violation of these terms may result in account suspension or termination, legal action, 
                            and reporting to law enforcement authorities.
                        </div>
                    </div>

                    <!-- Section 9: Intellectual Property -->
                    <div class="terms-section" id="section-9">
                        <h3>9. Intellectual Property</h3>
                        
                        <h4>9.1 Our Rights</h4>
                        <p>
                            All content on MyShop, including text, graphics, logos, images, software, and design, is 
                            owned by or licensed to us and protected by copyright, trademark, and other intellectual 
                            property laws.
                        </p>

                        <h4>9.2 Limited License</h4>
                        <p>
                            We grant you a limited, non-exclusive, non-transferable license to access and use the 
                            Services for personal, non-commercial purposes. You may not:
                        </p>
                        <ul>
                            <li>Copy, modify, or distribute our content</li>
                            <li>Use our trademarks without permission</li>
                            <li>Create derivative works</li>
                            <li>Reverse engineer any part of our Services</li>
                        </ul>

                        <h4>9.3 Trademarks</h4>
                        <p>
                            MyShop and associated logos are trademarks of our company. All other trademarks are 
                            property of their respective owners.
                        </p>
                    </div>

                    <!-- Section 10: Disclaimers and Warranties -->
                    <div class="terms-section" id="section-10">
                        <h3>10. Disclaimers and Warranties</h3>
                        
                        <h4>10.1 "As Is" Basis</h4>
                        <p>
                            THE SERVICES ARE PROVIDED ON AN "AS IS" AND "AS AVAILABLE" BASIS WITHOUT WARRANTIES OF 
                            ANY KIND, EITHER EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO WARRANTIES OF 
                            MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE, OR NON-INFRINGEMENT.
                        </p>

                        <h4>10.2 No Guarantees</h4>
                        <p>We do not guarantee that:</p>
                        <ul>
                            <li>Services will be uninterrupted, secure, or error-free</li>
                            <li>Results obtained will be accurate or reliable</li>
                            <li>Quality of products will meet your expectations</li>
                            <li>Errors or defects will be corrected</li>
                        </ul>

                        <h4>10.3 Third-Party Products</h4>
                        <p>
                            Products sold by third-party sellers are subject to the seller's own warranties. We are 
                            not responsible for third-party products except as required by law.
                        </p>
                    </div>

                    <!-- Section 11: Limitation of Liability -->
                    <div class="terms-section" id="section-11">
                        <h3>11. Limitation of Liability</h3>
                        
                        <p>
                            TO THE FULLEST EXTENT PERMITTED BY LAW, MYSHOP SHALL NOT BE LIABLE FOR ANY INDIRECT, 
                            INCIDENTAL, SPECIAL, CONSEQUENTIAL, OR PUNITIVE DAMAGES, OR ANY LOSS OF PROFITS OR REVENUES, 
                            WHETHER INCURRED DIRECTLY OR INDIRECTLY, OR ANY LOSS OF DATA, USE, GOODWILL, OR OTHER 
                            INTANGIBLE LOSSES RESULTING FROM:
                        </p>
                        <ul>
                            <li>Your use or inability to use the Services</li>
                            <li>Unauthorized access to your account or data</li>
                            <li>Errors or omissions in content or products</li>
                            <li>Third-party conduct or content</li>
                            <li>Interruption or termination of Services</li>
                        </ul>

                        <div class="warning-box">
                            <strong><i class="bi bi-info-circle"></i> Maximum Liability:</strong>
                            In any event, our total liability shall not exceed the amount you paid for the specific 
                            product or service giving rise to the claim, or GH₵100, whichever is greater.
                        </div>
                    </div>

                    <!-- Section 12: Indemnification -->
                    <div class="terms-section" id="section-12">
                        <h3>12. Indemnification</h3>
                        
                        <p>
                            You agree to indemnify, defend, and hold harmless MyShop, its officers, directors, employees, 
                            and agents from any claims, damages, obligations, losses, liabilities, costs, or expenses 
                            arising from:
                        </p>
                        <ul>
                            <li>Your violation of these Terms</li>
                            <li>Your violation of any third-party rights</li>
                            <li>Your use or misuse of the Services</li>
                            <li>Your breach of applicable laws</li>
                        </ul>
                    </div>

                    <!-- Section 13: Termination -->
                    <div class="terms-section" id="section-13">
                        <h3>13. Termination</h3>
                        
                        <h4>13.1 By You</h4>
                        <p>
                            You may terminate your account at any time by contacting customer support or through your 
                            account settings. Outstanding orders will be fulfilled according to these Terms.
                        </p>

                        <h4>13.2 By Us</h4>
                        <p>We may suspend or terminate your access immediately, without notice, for:</p>
                        <ul>
                            <li>Violation of these Terms</li>
                            <li>Fraudulent or illegal activity</li>
                            <li>Abusive behavior toward staff or customers</li>
                            <li>Any reason at our sole discretion</li>
                        </ul>

                        <h4>13.3 Effect of Termination</h4>
                        <p>Upon termination:</p>
                        <ul>
                            <li>Your right to use Services immediately ceases</li>
                            <li>Outstanding payments remain due</li>
                            <li>Provisions that should survive termination remain in effect</li>
                            <li>We may delete your account data subject to retention policies</li>
                        </ul>
                    </div>

                    <!-- Section 14: Governing Law -->
                    <div class="terms-section" id="section-14">
                        <h3>14. Governing Law</h3>
                        
                        <p>
                            These Terms shall be governed by and construed in accordance with the laws of Ghana, without 
                            regard to its conflict of law provisions. You agree to submit to the exclusive jurisdiction 
                            of the courts located in Accra, Ghana.
                        </p>
                    </div>

                    <!-- Section 15: Dispute Resolution -->
                    <div class="terms-section" id="section-15">
                        <h3>15. Dispute Resolution</h3>
                        
                        <h4>15.1 Informal Resolution</h4>
                        <p>
                            Before filing a claim, you agree to contact us to resolve the dispute informally. Contact 
                            customer support with details of your concern, and we will work to resolve it within 30 days.
                        </p>

                        <h4>15.2 Arbitration</h4>
                        <p>
                            If informal resolution fails, disputes shall be resolved through binding arbitration in 
                            accordance with the rules of the Ghana Arbitration Centre, except as otherwise required 
                            by law.
                        </p>

                        <h4>15.3 Class Action Waiver</h4>
                        <p>
                            You agree to resolve disputes individually and waive the right to participate in class 
                            actions, class arbitrations, or representative actions.
                        </p>
                    </div>

                    <!-- Section 16: Changes to Terms -->
                    <div class="terms-section" id="section-16">
                        <h3>16. Changes to Terms</h3>
                        
                        <p>
                            We reserve the right to modify these Terms at any time. Material changes will be 
                            communicated through:
                        </p>
                        <ul>
                            <li>Posting updated Terms on the website with new "Last Updated" date</li>
                            <li>Email notification to registered users</li>
                            <li>In-app notifications</li>
                        </ul>
                        <p>
                            Your continued use after changes constitutes acceptance. If you do not agree to changes, 
                            you must stop using the Services.
                        </p>
                    </div>

                    <!-- Section 17: Contact Information -->
                    <div class="terms-section" id="section-17">
                        <h3>17. Contact Information</h3>
                        
                        <p>For questions, concerns, or disputes regarding these Terms, contact us:</p>
                        
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body text-center">
                                        <i class="bi bi-envelope text-primary" style="font-size: 2rem;"></i>
                                        <h5 class="card-title mt-3">Email</h5>
                                        <p class="mb-0">kellyashley214@gmail.com</p>
                                        <p class="text-muted small mt-2">For legal inquiries</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body text-center">
                                        <i class="bi bi-telephone text-primary" style="font-size: 2rem;"></i>
                                        <h5 class="card-title mt-3">Phone</h5>
                                        <p class="mb-0">+233 XX XXX XXXX</p>
                                        <p class="text-muted small mt-2">Mon-Fri, 9AM-5PM</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body text-center">
                                        <i class="bi bi-geo-alt text-primary" style="font-size: 2rem;"></i>
                                        <h5 class="card-title mt-3">Address</h5>
                                        <p class="mb-0">MyShop Legal<br>123 Commerce Street<br>Accra, Ghana</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="info-box mt-5">
                        <h5><i class="bi bi-info-circle"></i> Additional Information</h5>
                        <p class="mb-2"><strong>Entire Agreement:</strong> These Terms constitute the entire agreement between you and MyShop.</p>
                        <p class="mb-2"><strong>Severability:</strong> If any provision is found unenforceable, the remaining provisions remain in effect.</p>
                        <p class="mb-0"><strong>No Waiver:</strong> Our failure to enforce any right or provision does not constitute a waiver of that right.</p>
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
                        <li class="mb-2"><a href="{{ route('terms') }}">Terms & Conditions</a></li>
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
