@extends('layouts.master')

@section('content')
<!-- main section  -->
<section class="introduction-main-section">
    <div class="content">
        @foreach($introductionheads as $introductionhead)
        <h2>
            {{ app()->getLocale() == 'ar' ? $introductionhead->title_ar : $introductionhead->title_en }}

        </h2>
        <p>
            {{ app()->getLocale() == 'ar' ? $introductionhead->description_ar : $introductionhead->description_en }}

        </p>
    </div>
    <img src="{{ asset('images/' . $introductionhead->image) }}" alt="Introduction Image" class="full-width-image">
    @endforeach
</section>
 <!-- end main section  -->

 <!-- second section -->
 {{-- <section class="introduction-three-boxes-section">
    <div class="box">
        <h3>User-Friendly Interface</h3>
        <p>Our intuitive design ensures that all participants, whether tech-savvy or not, can easily navigate the platform. An organized dashboard highlights upcoming meetings, pending tasks, and important notifications.</p>
    </div>
    <div class="box">
        <h3>Comprehensive Agenda Management</h3>
        <p>Create detailed agendas with ease. DIGIHUB allows you to set agendas well in advance of meetings, and easily update or modify them as needed. Participants can view the agenda beforehand, ensuring they come prepared and informed.</p>
    </div>
    <div class="box">
        <h3>Document Storage and Sharing</h3>
        <p>Securely upload and share all pertinent documents, including reports, presentations, and minutes. MyMeetings provides a centralized space for all meeting materials, ensuring that everyone has access to the latest versions.</p>
    </div>
</section> --}}
 <!-- end second section -->


 <!-- dynamin section  -->
 <section class="introduction-dynamic-boxes-section">
    @foreach($introductionbodies as $introductionbodie)
    <div class="box">
        <h3>
            {{ app()->getLocale() == 'ar' ? $introductionbodie->p_head_ar : $introductionbodie->p_head_en }}
        </h3>
        <p>
            {{ app()->getLocale() == 'ar' ? $introductionbodie->p_body_ar : $introductionbodie->p_body_en }}

        </p>
    </div>
    @endforeach
    {{-- <div class="box">
        <h3> Meeting Minutes Capture</h3>
        <p>
            Easily document discussions and decisions made during meetings with our built-in minutes template. Capture key information, action items, and responsible parties, and distribute minutes directly from the platform post-meeting.
        </p>
    </div>
    <div class="box">
        <h3>Calendar Integration</h3>
        <p>
            Sync MyMeetings with your existing calendar to automatically populate meeting times and receive reminders. This ensures that you never miss an important gathering.
        </p>
    </div>
    <div class="box">
        <h3>Real-Time Notifications</h3>
        <p>
            Stay updated with instant notifications about upcoming meetings, changes to agendas, document uploads, and task reminders. MyMeetings helps ensure that every member can stay on track and informed.
        </p>
    </div>
    <div class="box">
        <h3>Accessibility</h3>
        <p>
            MyMeetings is available on all devices (desktop, tablet, mobile), allowing you to manage meetings anytime, anywhere. Whether you’re in the office or on the go, our platform keeps you connected and organized.
        </p>
    </div>
    <div class="box">
        <h3>Analytics and Reporting</h3>
        <p>
            Utilize powerful analytics tools to gain insights into meeting effectiveness, attendance rates, and decision-making trends. Our reporting features allow leaders to assess meeting productivity and make data-driven improvements.
        </p>
    </div> --}}
    <!-- Add more boxes as needed -->
</section>
 <!-- end dynamin section  -->
@endsection
