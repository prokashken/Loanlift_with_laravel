@extends('site.layouts.app')
@section('content')
<!-- about three start -->
{{-- <div class="contact-section">
    <div class="container">
        <div class="heading-box text-center">
            <span class="heading-subtitle wow fadeInUp animated animated">🤝 Privacy & Policy</span>
            <h2 class="heading-title wow fadeInUp animated animated">Our Privacy & Policy</h2>
        </div>
    </div>
</div> --}}
<!-- about three end -->
<!-- contact start  -->
<div class="contact-form">
     <div class="container">
        <div class="heading-box text-center">
            <span class="heading-subtitle wow fadeInUp animated animated">🤝 Privacy & Policy</span>
            <h2 class="heading-title wow fadeInUp animated animated">Our Privacy & Policy</h2>
        </div>
        <div class="row gutter-y-30">
            <div class="col-lg-12">
               <h4>Privacy Policy-NexEra Capital Group LLC</h4>
               <p>
                   At NexEra Capital Group LLC, we are dedicated to protecting the privacy of individuals who visit our website and use our services. We ensure that all collected personal information remains secure, confidential, and used only for legitimate purposes.

                   This Privacy Policy outlines how we collect, use, and protect your data. By accessing NexEraCapitalGroup.com, you agree to the data practices described in this policy.
               </p>

               <h4>Information We Collect</h4>
               <span>We may collect the following types of information:</span>
                   <ul style="list-style-type: disc; margin-left: 2rem;">
                       <li>
                        Personal Information You Provide – This includes your name, address, email, phone number, and other details voluntarily submitted through forms, surveys, or emails.
                       </li>
                       <li>
                           Automatically Collected Data – Our website may gather certain technical data, such as cookies, IP addresses, browser types, and tracking technologies, to improve user experience and service quality.
                       </li>
                       <li>
                           Anonymous Demographic Information – We may collect non-identifiable demographic data for statistical analysis and service improvement.
                       </li>
                   </ul>
                   <p></p>
               <h4>Data Security</h4>
               <p>
                  We implement strict security measures to protect your personal data against unauthorized access, misuse, or alteration. Our website uses Secure Socket Layer (SSL) encryption for secure transactions and communications.
               </p>

               <h4>Third-Party Links & External Websites</h4>
               <p>
                  Our website may contain links to third-party websites. NexEra Capital Group LLC. is not responsible for their privacy practices, and we encourage users to review their policies before providing personal information.
               </p>

               <h4>Your Choices: Opt-Out & Unsubscribe</h4>
               <p>
                   You can opt out of receiving marketing communications by emailing jd@nexeracapitalgroup.com. For third-party communications, please visit their websites directly to unsubscribe.
               </p>

               <h4>Policy Updates</h4>
               <p>
                   NexEra Capital Group LLC. reserves the right to modify this policy at any time. Updates will be posted on our website. If changes significantly affect how we use your data, we will notify you via email.
               </p>

               <h4>Contact Us</h4>
               <p>
                   For any questions regarding this Privacy Policy, reach out to us at: <br>
                   Email: jd@nexeracapitalgroup.com 
               </p>



            </div>
        </div>
     </div>
</div>
<!-- contact end  -->
@endsection
@push('script')
<script>
    function disableButton() {
        document.getElementById('submitButton').disabled = true; // Disable the button
        document.getElementById('loadingMessage').style.display = 'block'; // Show loading message
    }
</script>
@endpush