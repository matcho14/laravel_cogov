@extends('layouts.master')



@section('content')

<!-- slider -->


<div class="carousel-container position-relative">
    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <!-- Indicators -->
        <div class="carousel-indicators">
            @foreach($sliders as $index => $slider)
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}"></button>
            @endforeach
        </div>

        <!-- Slides -->
        <div class="carousel-inner">
            @foreach($sliders as $index => $slider)
                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                    <img src="{{ asset('images/sliders/' . $slider->image) }}" class="d-block w-100" alt="{{ app()->getLocale() == 'ar' ? $slider->title_ar : $slider->title_en }}">
                    <div class="carousel-text-overlay">
                        <h3>{{ app()->getLocale() == 'ar' ? $slider->title_ar : $slider->title_en }}</h3>
                        <p>{{ app()->getLocale() == 'ar' ? $slider->description_ar : $slider->description_en }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>



{{-- <div class="carousel-container position-relative">
    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
      <!-- Indicators -->
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3"></button>
      </div>

      <!-- Slides -->
      <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active">
          <img src="{{ asset('images/carrosel1.avif') }}" class="d-block w-100" alt="...">
          <div class="carousel-text-overlay">
            <h3>Our Mission</h3>
            <p>
              Our mission is to empower organizations with cutting-edge technology that streamlines governance processes and fosters a culture of collaboration and accountability. We aim to create solutions that not only meet regulatory requirements but also enhance decision-making capabilities, ensuring that leaders can focus on what truly matters—driving their organizations forward.
            </p>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
          <img src="{{ asset('images/carrosel1.avif') }}" class="d-block w-100" alt="...">
          <div class="carousel-text-overlay">
            <h3>Introducing MyMeetings</h3>
            <p>
              Recognizing the need for a comprehensive platform to manage board and committee meetings, we developed MyMeetings the flagship product of MyCorgov. MyMeetings is designed to facilitate organized, secure, and productive meetings, providing a rich array of features that cater to the unique needs of governance professionals. From agenda management to voting systems and resolution tracking, MyMeetings is built to ensure that every aspect of the meeting experience is covered.
            </p>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">
          <img src="{{ asset('images/carrosel1.avif') }}" class="d-block w-100" alt="...">
          <div class="carousel-text-overlay">
            <h3>Our Values</h3>
            <p>
              At MyCorgov, we believe in:

              Innovation: Constantly evolving our products to provide the most effective solutions for our users.
              Integrity: Upholding the highest standards of transparency and security in all our operations.
              Customer-Centricity: Actively listening to our clients and adapting our services to meet their needs.
              Collaboration: Fostering an environment where ideas can flourish and teamwork leads to success.
            </p>
          </div>
        </div>

        <!-- Slide 4 -->
        <div class="carousel-item">
          <img src="{{ asset('images/carrosel1.avif') }}" class="d-block w-100" alt="...">
          <div class="carousel-text-overlay">
            <h3>Join Us on Our Journey</h3>
            <p>
              As we continue to grow and innovate, we invite you to join us on our journey toward enhancing corporate governance and meeting management. Our commitment to excellence is unwavering, and we are excited to help organizations like yours achieve greater efficiency and effectiveness in your governance processes.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div> --}}
  <!-- slider -->

  <!-- quick links and leadership -->
  <div class="container mt-4">
    <div class="row">
      <!-- Quick Links Section -->
      <div class="col-md-3">
        <div class="card">
          <div class="card-header bg-warning text-dark">
            Quick Links
          </div>
          <ul class="list-group list-group-flush">

            @foreach($quickLinks as $link)
            <li class="list-group-item"><i class="bi bi-grid"></i> <a href="{{ $link->url }}">{{ app()->getLocale() == 'ar' ? $link->title_ar : $link->title_en }}</a></li>

            @endforeach


            {{-- <li class="list-group-item"><i class="bi bi-grid"></i> <a href="">link1</a></li>
            <li class="list-group-item"><i class="bi bi-grid"></i> <a href="">link2</a></li>
            <li class="list-group-item"><i class="bi bi-grid"></i> <a href="">link3</a></li>
            <li class="list-group-item"><i class="bi bi-grid"></i> <a href="">link4</a></li> --}}
          </ul>
        </div>
      </div>

      <!-- Leadership News Section -->
      <div class="col-md-9">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                Leadership News
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($news as $item)
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <img src="{{ asset('images/' . $item->image) }}" class="card-img-top" alt="صورة الفقرة">
                                <div class="card-body">
                                    <h5 class="card-title">{{ app()->getLocale() == 'ar' ? $item->title_ar : $item->title_en }}</h5>
                                    <p class="card-text">{{ app()->getLocale() == 'ar' ? Str::limit($item->content_ar, 100) : Str::limit($item->content_en, 100) }}</p>
                                    <a href="#" class="btn btn-link">Read more</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    </div>
  </div>
  <!-- end quick links and leadership -->


  <!-- our services and faq -->
  <div class="container mt-4">
    <div class="row">
      <!-- Our Services Section -->
      <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                {{ app()->getLocale() == 'ar' ? 'خدماتنا' : 'Our Services' }}
            </div>
            <div class="accordion" id="servicesAccordion">
                @foreach($services as $index => $service)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="serviceHeading{{ $index }}">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#serviceCollapse{{ $index }}" aria-expanded="{{ $index == 0 ? 'true' : 'false' }}" aria-controls="serviceCollapse{{ $index }}">
                                {{ app()->getLocale() == 'ar' ? $service->ask_ar : $service->ask_en }}
                            </button>
                        </h2>
                        <div id="serviceCollapse{{ $index }}" class="accordion-collapse collapse {{ $index == 0 ?  : '' }}" aria-labelledby="serviceHeading{{ $index }}" data-bs-parent="#servicesAccordion">
                            <div class="accordion-body">
                                {{ app()->getLocale() == 'ar' ? $service->answer_ar : $service->answer_en }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

      <!-- Our Resources Section -->
      <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                {{ app()->getLocale() == 'ar' ? 'مصادرنا' : 'Our resources' }}
            </div>
            <div class="accordion" id="servicesAccordion">
                @foreach($resources as $index => $resource)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="serviceHeading{{ $index }}">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#serviceCollapse{{ $index }}" aria-expanded="{{ $index == 0 ? 'true' : 'false' }}" aria-controls="serviceCollapse{{ $index }}">
                                {{ app()->getLocale() == 'ar' ? $resource->ask_ar : $resource->ask_en }}
                            </button>
                        </h2>
                        <div id="serviceCollapse{{ $index }}" class="accordion-collapse collapse {{ $index == 0 ?  : '' }}" aria-labelledby="serviceHeading{{ $index }}" data-bs-parent="#servicesAccordion">
                            <div class="accordion-body">
                                {{ app()->getLocale() == 'ar' ? $resource->answer_ar : $resource->answer_en }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
      {{-- <div class="col-md-4">
        <div class="card">
          <div class="card-header bg-warning text-dark">
            Our Resources
          </div>
          <div class="accordion" id="resourcesAccordion">
            <div class="accordion-item">
              <h2 class="accordion-header" id="resourceHeadingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#resourceCollapseOne" aria-expanded="true" aria-controls="resourceCollapseOne">
                  Industry Standards and Best Practices
                </button>
              </h2>
              <div id="resourceCollapseOne" class="accordion-collapse collapse " aria-labelledby="resourceHeadingOne" data-bs-parent="#resourcesAccordion">
                <div class="accordion-body">
                  We draw upon established industry standards and best practices to ensure our platform meets the highest levels of professionalism and efficacy, including:

                <br>ISO 9001: Our quality management approach aligns with ISO 9001 standards, ensuring a consistent level of service that enhances customer satisfaction.
                <br> ISO/IEC 27001: We adhere to this international standard for information security management, which guides our data protection strategies and security practices.
                <br> COBIT: This framework helps us align IT goals with business objectives, ensuring effective governance and IT management practices.
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="resourceHeadingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#resourceCollapseTwo" aria-expanded="false" aria-controls="resourceCollapseTwo">
                  Regulatory Frameworks

                </button>
              </h2>
              <div id="resourceCollapseTwo" class="accordion-collapse collapse" aria-labelledby="resourceHeadingTwo" data-bs-parent="#resourcesAccordion">
                <div class="accordion-body">
                  We stay informed about key regulations that impact our customers and our platform by referencing and adhering to:

                  <br>GDPR: Our services are designed to comply with GDPR requirements for data protection and privacy for individuals in the European Union.
                  <br> Sarbanes-Oxley Act: We incorporate principles from SOX to enhance accuracy in financial reporting and to maintain stringent compliance measures for organizations listed in the US.
                  <br>HIPAA: For clients in the healthcare sector, we ensure compliance with HIPAA to protect sensitive patient information.
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="resourceHeadingthree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#resourceCollapsethree" aria-expanded="false" aria-controls="resourceCollapsethree">
                  Enhanced Security Protocols


                </button>
              </h2>
              <div id="resourceCollapsethree" class="accordion-collapse collapse" aria-labelledby="resourceHeadingthree" data-bs-parent="#resourcesAccordion">
                <div class="accordion-body">
                  We prioritize the protection of your organization’s sensitive information. Our security measures include:

                  End-to-End Encryption : Safeguard your data with robust encryption both in transit and at rest, ensuring that only authorized users can access meeting content and sensitive documents.
                  Regular Security Audits: Benefit from regular security assessments and audits to identify vulnerabilities and ensure that our platform meets the highest security standards.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div> --}}

      <!-- FAQs Section -->
      <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                {{ app()->getLocale() == 'ar' ? 'أسئلة شائعة' : 'FAQ s' }}
            </div>
            <div class="accordion" id="servicesAccordion">
                @foreach($faqs as $index => $faq)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="serviceHeading{{ $index }}">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#serviceCollapse{{ $index }}" aria-expanded="{{ $index == 0 ? 'true' : 'false' }}" aria-controls="serviceCollapse{{ $index }}">
                                {{ app()->getLocale() == 'ar' ? $faq->ask_ar : $faq->ask_en }}
                            </button>
                        </h2>
                        <div id="serviceCollapse{{ $index }}" class="accordion-collapse collapse {{ $index == 0 ?  : '' }}" aria-labelledby="serviceHeading{{ $index }}" data-bs-parent="#servicesAccordion">
                            <div class="accordion-body">
                                {{ app()->getLocale() == 'ar' ? $faq->answer_ar : $faq->answer_en }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

      {{-- <div class="col-md-4">
        <div class="card">
          <div class="card-header bg-warning text-dark">
            FAQ's
          </div>
          <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                  What is the purpose of this web app?
                </button>
              </h2>
              <div id="collapseOne" class="accordion-collapse collapse " aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  The purpose of our web app is to provide a comprehensive, secure, and efficient platform for managing meetings and circulated resolutions. It streamlines the entire process from planning and conducting meetings to documenting outcomes and following up on action items.
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                  Who can benefit from using this application?

                </button>
              </h2>
              <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  The application is designed for organizations of all sizes and can benefit various roles, including committee members, management, meeting secretaries, and external advisors. It fosters collaboration, accountability, and transparency in the decision-making process.
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingthree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsethree" aria-expanded="false" aria-controls="collapseTwo">
                  Is there a mobile version of the app?

                </button>
              </h2>
              <div id="collapsethree" class="accordion-collapse collapse" aria-labelledby="headingthree" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Yes, and it will be launched soon.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div> --}}
    </div>
  </div>
  <!-- end our services and faq -->


  <!-- management and trainging -->
  <div class="container mt-4">
    <div class="row">
      <!-- Our Management Section -->
      <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                Our Management
            </div>
            <div class="card-body">
                <div class="row text-center">
                    @foreach($managers as $manager)
                        <div class="col-6 mb-3">
                            <img src="{{ asset('images/' . $manager->image) }}" class="rounded-circle" alt="{{ app()->getLocale() == 'ar' ? $manager->name_ar : $manager->name_en }}" width="80">
                            <h6>{{ app()->getLocale() == 'ar' ? $manager->name_ar : $manager->name_en }}</h6>
                            <p>{{ app()->getLocale() == 'ar' ? $manager->job_title_ar : $manager->job_title_en }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
      <!-- Trainings Section -->
      <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                Trainings
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($trainings as $training)
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <img src="{{ asset('images/' . $training->image) }}" class="card-img-top" alt="{{ app()->getLocale() == 'ar' ? $training->title_ar : $training->title_en }}">
                                <div class="card-body">
                                    <h5 class="card-title">{{ app()->getLocale() == 'ar' ? $training->title_ar : $training->title_en }}</h5>
                                    <p class="card-text">{{ app()->getLocale() == 'ar' ? $training->description_ar : $training->description_en }}</p>
                                    <a href="#" class="btn btn-primary">Watch</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    </div>
  </div>
  <!-- end management and trainging -->


@endsection
