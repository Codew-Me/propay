@extends('layouts.app')

@section('content')
    <section class="pt-32 pb-16 bg-white min-h-screen">
        <div class="container-custom max-w-4xl">
            <div class="mb-8">
                <h1 class="text-3xl md:text-4xl font-bold mb-3" style="color: #0f172a;">
                    Privacy Policy
                </h1>
                <p class="text-sm text-gray-600 mb-2">
                    Current as at 01 January 2026
                </p>
            </div>

            <div class="bg-white border border-gray-200 p-8 md:p-10">
                <div class="prose prose-sm max-w-none" style="color: #475569;">
                    <!-- Introduction -->
                    <div class="mb-8">
                        <p class="leading-relaxed mb-4 text-sm">
                            This privacy policy ('the Privacy Policy') applies to ProPay (PVT) Ltd ('we', 'us', 'our'). It sets out the terms and conditions that apply to your use of our Product (hereinafter referred to as 'ProPay') and details how we collect, manage and use your Personal Information, including but not limited to, Personal Information collected on our websites, mobile applications, via email, cloud-based services, or controlled widgets embedded in communication platforms with a link to this Privacy Policy ("Websites").
                        </p>
                        <p class="leading-relaxed mb-4 text-sm">
                            By "Personal Information" we mean information that is associated with a specific person and can be used to reasonably identify that person. Personal information does not include information that has been made anonymous and cannot reasonably identify a specific person. It covers how we collect, use, and share that Personal Information as of the date that this Privacy Policy is posted.
                        </p>
                        <p class="leading-relaxed mb-4 text-sm">
                            ProPay is committed to respecting the privacy of your Personal Information. We appreciate that individuals are concerned about the security of their Personal Information and we are committed to protecting any Personal Information in our custody or control.
                        </p>
                        <p class="leading-relaxed mb-4 text-sm">
                            ProPay's merchants (which may include online market places) and commercial partners (together, 'our Partners') are independent of ProPay and may have privacy policies which differ from ours. Our Partners are responsible for their own privacy policies and privacy practices. Please contact our Partners directly for further information on their privacy policies.
                        </p>
                        <p class="leading-relaxed mb-4 text-sm">
                            The Websites may also contain links to third party websites. These linked sites are not under our control and we are not responsible for content on these sites, nor are these sites subject to this Privacy Policy. Before disclosing your personal information on any third party website we recommend that you examine the terms and conditions and privacy policy of that site.
                        </p>
                        <p class="leading-relaxed mb-4 text-sm">
                            This Privacy Policy is applicable when you sign up for, access, or use our services, features, technologies or functions offered on our Websites (collectively 'ProPay Facility') and in relation to Personal Information we may otherwise collect during the course of our business as set out in this Privacy Policy.
                        </p>
                        <p class="leading-relaxed mb-4 text-sm">
                            ProPay may amend the Privacy Policy at any time. The updated version will be available by following the 'Privacy' link on the Websites. The revised version will be effective from the time we post it on the Websites. ProPay may highlight any material changes to the Privacy Policy that may impact you by notifying you by email or otherwise.
                        </p>
                    </div>

                    <!-- Collecting Personal Information -->
                    <div class="mb-8">
                        <h2 class="text-lg font-semibold mb-3" style="color: #0f172a;">Collecting Personal Information</h2>
                        <p class="leading-relaxed mb-4 text-sm">
                            ProPay strives to be fair and open about the way we collect information about you and what we intend to do with the information.
                        </p>
                        <p class="leading-relaxed mb-4 text-sm">
                            We receive and store certain types of information from you when you interact with our Websites to deliver the products you request from us, and help improve your overall online experience. For example, like many other websites, we store "cookies" and other web-based files on user devices to get certain types of information when your web browser, mobile phone, or other device accesses our Website. The information sent to us may include data on the pages you access, your computer IP address, device identifiers, the type of operating system you are using, your location, mobile network information, standard web log data and other information. Web log data includes the browser type you are using and traffic to and from our site. When you visit our Websites or use ProPay Facility, we may also collect information about your transactions and your activities. Details on our collection of Personal Information through the use of cookies and analytical services is set out below.
                        </p>
                        <p class="leading-relaxed mb-4 text-sm">
                            In addition, if you open an ProPay account with us or use ProPay Facility, we may collect the following types of information:
                        </p>
                        <ul class="list-disc list-inside mb-4 ml-4 space-y-1 text-sm">
                            <li>Contact information, such as your name, address, phone number, email and other similar information.</li>
                            <li>Financial information, such as the credit or debit card numbers that you link to your ProPay account or give us when you use ProPay Facility.</li>
                            <li>Detailed Personal Information such as your date of birth, NIC number, driver's license number, or other identification information or documents</li>
                        </ul>
                    </div>

                    <!-- Using Personal Information -->
                    <div class="mb-8">
                        <h2 class="text-lg font-semibold mb-3" style="color: #0f172a;">Using Personal Information</h2>
                        <p class="leading-relaxed mb-4 text-sm">
                            ProPay only collects, holds and handles information about you that is necessary for us to perform the services you request from us, that is otherwise reasonably necessary for our business activities or if required by law, court, or tribunal order.
                        </p>
                        <p class="leading-relaxed mb-4 text-sm">
                            We may use Personal Information we collect about you for a number of purposes including:
                        </p>
                        <ul class="list-disc list-inside mb-4 ml-4 space-y-1 text-sm">
                            <li>provide (or assess whether to provide) ProPay Facility;</li>
                            <li>customer support;</li>
                            <li>process transactions and send notices about your transactions;</li>
                            <li>resolve disputes, collect fees, and troubleshoot problems;</li>
                            <li>investigate and prevent potentially prohibited or illegal activities;</li>
                            <li>enforce our Terms and Conditions with you;</li>
                        </ul>
                    </div>

                    <!-- Contact Information -->
                    <div class="mb-8">
                        <h2 class="text-lg font-semibold mb-3" style="color: #0f172a;">Contact Us</h2>
                        <p class="leading-relaxed mb-4 text-sm">
                            If you have any questions about this Privacy Policy or wish to exercise your rights, please contact us at <a href="mailto:support@propay.lk" class="text-indigo-600 hover:text-indigo-700">support@propay.lk</a> or visit our <a href="{{ route('contact') }}" class="text-indigo-600 hover:text-indigo-700">contact page</a>.
                        </p>
                    </div>

                    <div class="mt-12 pt-6 border-t border-gray-200">
                        <p class="text-xs text-gray-600">
                            <strong>Last Updated:</strong> 01 January 2026
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
