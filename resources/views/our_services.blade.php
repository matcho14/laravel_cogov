@extends('layouts.master')


@section('content')

 <!-- main section -->
 <section class="services-main-section">
    @foreach($servicepageheads as $servicepagehead)
    <div class="content">
        <h2>
            {{ app()->getLocale() == 'ar' ? $servicepagehead->title_ar : $servicepagehead->title_en }}

        </h2>
        <p>
            {{ app()->getLocale() == 'ar' ? $servicepagehead->description_ar : $servicepagehead->description_en }}

        </p>
    </div>
    <img src="{{ asset('images/' . $servicepagehead->image) }}" alt="Introduction Image" class="full-width-image">
    @endforeach
</section>
 <!-- end main section -->


 <!-- services section -->
 <section class="services-section">
    @foreach($servicepagebodies as $servicepagebodie)
    <div class="service">
        <h3>
            {{ app()->getLocale() == 'ar' ? $servicepagebodie->p_head_ar : $servicepagebodie->p_head_en }}

        </h3>
        <p>
            {{ app()->getLocale() == 'ar' ? $servicepagebodie->p_body_ar : $servicepagebodie->p_body_en }}

        </p>

    </div>
    @endforeach
    {{-- <div class="service">
        <h3>Regulatory Compliance Solutions</h3>
        <p>Navigating the complex landscape of regulations and compliance is essential for any organization. MyMeetings offers:</p>
        <ul>
            <li><strong>Data Retention Policies</strong> Easily define and enforce data retention policies that comply with regulatory requirements, ensuring that sensitive information is managed ethically and legally.</li>
            <li><strong>Audit Trails</strong> Keep detailed records of all meeting-related activities, decisions, and changes. Comprehensive audit trails enhance accountability and facilitate compliance audits whenever necessary.</li>
        </ul>
    </div>
    <div class="service">
        <h3>Enhanced Security Protocols</h3>
        <p>We prioritize the protection of your organization’s sensitive information. Our security measures include:</p>
        <ul>
            <li><strong>End-to-End Encryption</strong> Safeguard your data with robust encryption both in transit and at rest, ensuring that only authorized users can access meeting content and sensitive documents.</li>
            <li><strong>Regular Security Audits</strong> Benefit from regular security assessments and audits to identify vulnerabilities and ensure that our platform meets the highest security standards.</li>
        </ul>
    </div> --}}
</section>
 <!-- end services section -->


@endsection
