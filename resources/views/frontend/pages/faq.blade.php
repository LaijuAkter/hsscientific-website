@extends('frontend.master') 
@section('content')


<div class="breadcrumb-area">
    <div class="container">
        <h1>FAQ</h1>
        <a href="{{ route('home') }}">Home</a>
        <span class="separator"><i class="fas fa-chevron-right"></i></span>
        <a href="#">FAQ</a>
    </div>
</div>

<div class="container">
    <div class="faq-container">
        <h2 class="faq-title">Frequently Asked Questions</h2>

        <h5 class="faq-question">1. How to Place an Order on H. S. Scientific & Chemical Co.?</h5>
        <p class="faq-answer">
            To place an order, visit our website and search for your desired products. Click the "Add to Cart" button for each product. 
            After selecting your items, click the cart icon to review your list. You can change the quantity if needed and click "Update Quantity," then click the "Checkout" button. 
            Login or fill out the form with your Name, Contact Number, Address, select your payment method and delivery slot, and finally click "Place Order." Your order will be placed successfully.
        </p>
        <div class="contact-highlight">
            <p class="faq-answer">
                You can also confirm your order via phone: <strong>+88-01911-580686</strong>, WhatsApp: <strong>+88-01911-580686</strong>, or email: <strong>ajalil788@gmail.com</strong>.
            </p>
        </div>

        <h5 class="faq-question">2. How much does the delivery cost?</h5>
        <p class="faq-answer">
            Our regular delivery charge is <strong>Tk. 50.00</strong> for Dhaka City and <strong>Tk. 90.00</strong> for anywhere else in Bangladesh. 
            This rate applies for 0–0.5 kg products. The delivery charge may increase depending on product weight, type, and urgency.
        </p>

        <h5 class="faq-question">3. Why is the delivery charge more than other e-commerce platforms?</h5>
        <p class="faq-answer">
            Most platforms take more time and do not take responsibility for delivered products. At H. S. Scientific & Chemical Co., we offer:
        </p>
        <ul class="faq-list">
            <li>Fast delivery</li>
            <li>Responsibility for the products (e.g., see before pay)</li>
            <li>Quick after-sales service</li>
            <li>Easy return and refund</li>
        </ul>

        <h5 class="faq-question">4. What are the payment methods?</h5>
        <p class="faq-answer">
            We offer multiple payment options: <strong>Cash on Delivery, bKash, Rocket, Nagad,</strong> and <strong>Bank Transfer</strong>. You can choose whichever is convenient for you.
        </p>

        <h5 class="faq-question">5. What is the policy for returns and refunds?</h5>
        <p class="faq-answer">
            You may request a refund within <strong>7 days</strong> for unopened or spoiled packaged products. For liquid and perishable items, like water and cleaning liquids, we have a <strong>3-day return policy</strong>.
            We do not accept returns if the item has been opened or used. We reserve the right to refuse refunds if conditions are not met.
            For returns, please contact us as soon as possible at <strong>+88-01911-580686</strong>.
        </p>

        <h5 class="faq-question">6. What about quality?</h5>
        <p class="faq-answer">
            We always try to source the best quality items. If you are dissatisfied, you can return the item immediately to the delivery person.
            If not possible, call us within <strong>3 days</strong>, and we will replace the item for free.
        </p>

        <h5 class="faq-question">7. What are the Terms & Conditions of Delivery?</h5>
        <p class="faq-answer">
            We operate on working days only: <strong>Saturday to Thursday</strong>, excluding <strong>Government Holidays and Fridays</strong>.
        </p>
        <ul class="faq-list">
            <li><strong>Same-day delivery:</strong> Place the order before 2:00 PM (except on holidays and Fridays)</li>
            <li><strong>1–3 days delivery:</strong> Applies for Dhaka City</li>
            <li><strong>3–5 days delivery:</strong> Applies for areas outside Dhaka</li>
        </ul>

        <h5 class="faq-question">8. Can I collect the product from the H. S. Scientific & Chemical Co. office?</h5>
        <p class="faq-answer">
            Yes, you can. Please inform us at least <strong>3 hours</strong> before your visit. Without prior notice, the product may not be available at that time.
        </p>

        <h5 class="faq-question">9. Can your chemicals be used in food?</h5>
        <p class="faq-answer">
            <strong>No.</strong> None of our chemicals are suitable for human consumption or food use. They are strictly for research and analysis purposes only.
        </p>
    </div>
</div>

@endsection