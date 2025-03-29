@extends('layouts.master')

@section( 'content' )
<!-- main section  -->
<section class="our-resources-main-section">
    @foreach($resourcesheads as $resourceshead)
    <div class="content">
        <h2>
            {{ app()->getLocale() == 'ar' ? $resourceshead->title_ar : $resourceshead->title_en }}
        </h2>
        <p>
            {{ app()->getLocale() == 'ar' ? $resourceshead->description_ar : $resourceshead->description_en }}
        </p>
    </div>
    <img src="{{ asset('images/' . $resourceshead->image) }}" alt="Introduction Image" class="full-width-image">
    @endforeach
</section>
 <!-- end main section  -->


 <!-- content section  -->
 <section class="our-resources-info-section">
    @foreach($sourcepagebodies as $sourcepagebodie)
    <div class="info">

        <h3>
            {{ app()->getLocale() == 'ar' ? $sourcepagebodie->p_head_ar : $sourcepagebodie->p_head_en }}

        </h3>
        <p>
            {{ app()->getLocale() == 'ar' ? $sourcepagebodie->p_body_ar : $sourcepagebodie->p_body_en }}

        </p>

    </div>
    @endforeach
    {{-- <div class="info">
        <h3>Regulatory Frameworks</h3>
        <p>We stay informed about key regulations that impact our customers and our platform by referencing and adhering to:</p>
        <ul>
            <li><strong>GDPR:</strong> Our services are designed to comply with GDPR requirements for data protection and privacy for individuals in the European Union.</li>
            <li><strong>Sarbanes-Oxley Act:</strong> We incorporate principles from SOX to enhance accuracy in financial reporting and to maintain stringent compliance measures for organizations listed in the US.</li>
            <li><strong>HIPAA:</strong> For clients in the healthcare sector, we ensure compliance with HIPAA to protect sensitive patient information.</li>
        </ul>
    </div>
    <div class="info">
        <h3>Research and Thought Leadership</h3>
        <p>To continuously improve our platform and stay ahead of industry trends, we leverage insights from:</p>
        <ul>
            <li><strong>McKinsey & Company Reports:</strong> Findings from reputable consulting firms to understand best practices in board governance and organizational compliance.</li>
            <li><strong>Harvard Business Review:</strong> Articles and case studies providing insights into effective board practices and strategic decision-making.</li>
            <li><strong>Deloitte Governance Frameworks:</strong> Guidelines on effective governance models and compliance strategies.</li>
        </ul>
    </div>
    <div class="info">
        <h3>Technology Partners and Tools</h3>
        <p>Our platform leverages cutting-edge technology and partnerships to enhance user experience and security:</p>
        <ul>
            <li><strong>Cloud Security Providers:</strong> Ensuring robust data protection measures are in place.</li>
            <li><strong>Data Encryption Technologies:</strong> Providing secure data transmission and storage solutions.</li>
            <li><strong>Compliance Management Software:</strong> Monitoring, managing, and ensuring adherence to regulatory requirements.</li>
        </ul>
    </div> --}}
</section>
 <!-- end content section  -->

@endsection
