<?php

use App\Http\Controllers\ServicespagebodyController;
use App\Http\Controllers\ServicespageheadController;
use App\Http\Controllers\SourcepagebodyController;
use App\Http\Controllers\SourcepageheadController;
use App\Models\servicespagebody;
use Illuminate\View\View;
use App\Models\ourlocation_head;
use App\Http\Controllers\OurServices;
use Illuminate\Support\Facades\Route;
use App\Models\ourlocationheadsection;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IntroductionbodyController;
use App\Http\Controllers\IntroductionheadController;
use App\Http\Controllers\QuickLinkController;
use App\Http\Controllers\TrainingsController;
use App\Http\Controllers\OurServicesController;
use App\Http\Controllers\OurResourcesController;
use App\Http\Controllers\LocationsHeadController;
use App\Http\Controllers\OurManagementController;
use App\Http\Controllers\LeadershipNewsController;
use App\Http\Controllers\OurLocationHeadController;
use App\Http\Controllers\OfficesLocationBodyController;
use App\Http\Controllers\OurlocationheadsectionController;
use App\Http\Controllers\SupportController;
use App\Models\Introductionbody;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
    ], function(){ //...

        Route::get('/', [PageController::class, 'home'])->name('home');
        Route::get('/office_location', [PageController::class, 'office_locations'])->name('office_locations');
        Route::get('/introduction', [PageController::class, 'introduction'])->name('introduction');
        Route::get('/our_services', [PageController::class, 'our_services'])->name('our_services');
        Route::get('/our_sources', [PageController::class, 'our_sources'])->name('our_sources');
        Route::get('/support', [PageController::class, 'support'])->name('support');


        // dashboard slider
        Route::get('/dashboard/slider/index', [SliderController::class, 'index'])->name('dashboard.slider.index');
        Route::get('/dashboard/slider/create', [SliderController::class, 'create'])->name('dashboard.slider.create');
        Route::post('/dashboard/slider/store', [SliderController::class, 'store'])->name('dashboard.slider.store');
        Route::get ('/dashboard/slider/edit', [SliderController::class, 'edit'])->name('dashboard.slider.edit');
        Route::put('/dashboard/slider/update/{id}', [SliderController::class, 'update'])->name('dashboard.slider.update');
        Route::delete('/dashboard/slider/destroy/{id}', [SliderController::class, 'destroy'])->name('dashboard.slider.destroy');


        // links
        Route::get('/dashboard/quick_links/index', [QuickLinkController::class, 'index'])->name('dashboard.quick_links.index');
        Route::get('/dashboard/quick_links/create', [QuickLinkController::class, 'create'])->name('dashboard.quick_links.create');
        Route::post('/dashboard/quick_links/store', [QuickLinkController::class, 'store'])->name('dashboard.quick_links.store');
        Route::get('/dashboard/quick_links/{id}/edit', [QuickLinkController::class, 'edit'])->name('dashboard.quick_links.edit');
        Route::put('/dashboard/quick_links/{id}', [QuickLinkController::class, 'update'])->name('dashboard.quick_links.update');
        Route::delete('/dashboard/quick_links/destroy/{id}', [QuickLinkController::class, 'destroy'])->name('dashboard.quick_links.destroy');

        // leadership
        Route::get('/dashboard/LeadershipNews/index', [LeadershipNewsController::class, 'index'])->name('dashboard.LeadershipNews.index');
        Route::get('/dashboard/LeadershipNews/create', [LeadershipNewsController::class, 'create'])->name('dashboard.LeadershipNews.create');
        Route::post('/dashboard/LeadershipNews/store', [LeadershipNewsController::class, 'store'])->name('dashboard.LeadershipNews.store');
        Route::get('/dashboard/LeadershipNews/{id}/edit', [LeadershipNewsController::class, 'edit'])->name('dashboard.LeadershipNews.edit');
        Route::put('/dashboard/LeadershipNews/{id}', [LeadershipNewsController::class, 'update'])->name('dashboard.LeadershipNews.update');
        Route::delete('/dashboard/LeadershipNews/destroy/{id}', [LeadershipNewsController::class, 'destroy'])->name('dashboard.LeadershipNews.destroy');
        //our_services
        Route::get('/dashboard/ourservices/index', [OurServicesController::class, 'index'])->name('dashboard.ourservices.index');
        Route::get('/dashboard/ourservices/create', [OurServicesController::class, 'create'])->name('dashboard.ourservices.create');
        Route::post('/dashboard/ourservices/store', [OurServicesController::class, 'store'])->name('dashboard.ourservices.store');
        Route::get('/dashboard/ourservices/{id}/edit', [OurServicesController::class, 'edit'])->name('dashboard.ourservices.edit');
        Route::put('/dashboard/ourservices/{id}', [OurServicesController::class, 'update'])->name('dashboard.ourservices.update');
        Route::delete('/dashboard/ourservices/destroy/{id}', [OurServicesController::class, 'destroy'])->name('dashboard.ourservices.destroy');
        // resources
        Route::get('/dashboard/resources/index', [OurResourcesController::class, 'index'])->name('dashboard.resources.index');
        Route::get('/dashboard/resources/create', [OurResourcesController::class, 'create'])->name('dashboard.resources.create');
        Route::post('/dashboard/resources/store', [OurResourcesController::class, 'store'])->name('dashboard.resources.store');
        Route::get('/dashboard/resources/{id}/edit', [OurResourcesController::class, 'edit'])->name('dashboard.resources.edit');
        Route::put('/dashboard/resources/{id}', [OurResourcesController::class, 'update'])->name('dashboard.resources.update');
        Route::delete('/dashboard/resources/destroy/{id}', [OurResourcesController::class, 'destroy'])->name('dashboard.resources.destroy');

        //faq
        Route::get('/dashboard/faq/index', [FaqController::class, 'index'])->name('dashboard.faq.index');
        Route::get('/dashboard/faq/create', [FaqController::class, 'create'])->name('dashboard.faq.create');
        Route::post('/dashboard/faq/store', [FaqController::class, 'store'])->name('dashboard.faq.store');
        Route::get('/dashboard/faq/{id}/edit', [FaqController::class, 'edit'])->name('dashboard.faq.edit');
        Route::put('/dashboard/faq/{id}', [FaqController::class, 'update'])->name('dashboard.faq.update');
        Route::delete('/dashboard/faq/destroy/{id}', [FaqController::class, 'destroy'])->name('dashboard.faq.destroy');
        //management
        Route::get('/dashboard/management/index', [OurManagementController::class, 'index'])->name('dashboard.management.index');
        Route::get('/dashboard/management/create', [OurManagementController::class, 'create'])->name('dashboard.management.create');
        Route::post('/dashboard/management/store', [OurManagementController::class, 'store'])->name('dashboard.management.store');
        Route::get('/dashboard/management/{id}/edit', [OurManagementController::class, 'edit'])->name('dashboard.management.edit');
        Route::put('/dashboard/management/{id}', [OurManagementController::class, 'update'])->name('dashboard.management.update');
        Route::delete('/dashboard/management/destroy/{id}', [OurManagementController::class, 'destroy'])->name('dashboard.management.destroy');
        // training
        Route::get('/dashboard/training/index', [TrainingsController::class, 'index'])->name('dashboard.training.index');
        Route::get('/dashboard/training/create', [TrainingsController::class, 'create'])->name('dashboard.training.create');
        Route::post('/dashboard/training/store', [TrainingsController::class, 'store'])->name('dashboard.training.store');
        Route::get('/dashboard/training/{id}/edit', [TrainingsController::class, 'edit'])->name('dashboard.training.edit');
        Route::put('/dashboard/training/{id}', [TrainingsController::class, 'update'])->name('dashboard.training.update');
        Route::delete('/dashboard/training/destroy/{id}', [TrainingsController::class, 'destroy'])->name('dashboard.training.destroy');

        // location heads
        Route::get('/dashboard/locations_head/index', [LocationsHeadController::class, 'index'])->name('dashboard.locations_head.index');
        Route::get('/dashboard/locations_head/create', [LocationsHeadController::class, 'create'])->name('dashboard.locations_head.create');
        Route::post('/dashboard/locations_head/store', [LocationsHeadController::class, 'store'])->name('dashboard.locations_head.store');
        Route::get('/dashboard/locations_head/{id}/edit', [LocationsHeadController::class, 'edit'])->name('dashboard.locations_head.edit');
        Route::put('/dashboard/locations_head/{id}', [LocationsHeadController::class, 'update'])->name('dashboard.locations_head.update');
        Route::delete('/dashboard/locations_head/destroy/{id}', [LocationsHeadController::class, 'destroy'])->name('dashboard.locations_head.destroy');
        // locations body
        Route::get('/dashboard/locations_body/index', [OfficesLocationBodyController::class, 'index'])->name('dashboard.locations_body.index');
        Route::get('/dashboard/locations_body/create', [OfficesLocationBodyController::class, 'create'])->name('dashboard.locations_body.create');
        Route::post('/dashboard/locations_body/store', [OfficesLocationBodyController::class, 'store'])->name('dashboard.locations_body.store');
        Route::get('/dashboard/locations_body/{id}/edit', [OfficesLocationBodyController::class, 'edit'])->name('dashboard.locations_body.edit');
        Route::put('/dashboard/locations_body/{id}', [OfficesLocationBodyController::class, 'update'])->name('dashboard.locations_body.update');
        Route::delete('/dashboard/locations_body/destroy/{id}', [OfficesLocationBodyController::class, 'destroy'])->name('dashboard.locations_body.destroy');
        //introduction head
        Route::get('/dashboard/introductionhead/index', [IntroductionheadController::class, 'index'])->name('dashboard.introductionhead.index');
        Route::get('/dashboard/introductionhead/create', [IntroductionheadController::class, 'create'])->name('dashboard.introductionhead.create');
        Route::post('/dashboard/introductionhead/store', [IntroductionheadController::class, 'store'])->name('dashboard.introductionhead.store');
        Route::get('/dashboard/introductionhead/{id}/edit', [IntroductionheadController::class, 'edit'])->name('dashboard.introductionhead.edit');
        Route::put('/dashboard/introductionhead/{id}', [IntroductionheadController::class, 'update'])->name('dashboard.introductionhead.update');
        Route::delete('/dashboard/introductionhead/destroy/{id}', [IntroductionheadController::class, 'destroy'])->name('dashboard.introductionhead.destroy');
        // introduction body
        Route::get('/dashboard/introductionbody/index', [IntroductionbodyController::class, 'index'])->name('dashboard.introductionbody.index');
        Route::get('/dashboard/introductionbody/create', [IntroductionbodyController::class, 'create'])->name('dashboard.introductionbody.create');
        Route::post('/dashboard/introductionbody/store', [IntroductionbodyController::class, 'store'])->name('dashboard.introductionbody.store');
        Route::get('/dashboard/introductionbody/{id}/edit', [IntroductionbodyController::class, 'edit'])->name('dashboard.introductionbody.edit');
        Route::put('/dashboard/introductionbody/{id}', [IntroductionbodyController::class, 'update'])->name('dashboard.introductionbody.update');
        Route::delete('/dashboard/introductionbody/destroy/{id}', [IntroductionbodyController::class, 'destroy'])->name('dashboard.introductionbody.destroy');

        //source page head
        Route::get('/dashboard/sourcepagehead/index', [SourcepageheadController::class, 'index'])->name('dashboard.sourcepagehead.index');
        Route::get('/dashboard/sourcepagehead/create', [SourcepageheadController::class, 'create'])->name('dashboard.sourcepagehead.create');
        Route::post('/dashboard/sourcepagehead/store', [SourcepageheadController::class, 'store'])->name('dashboard.sourcepagehead.store');
        Route::get('/dashboard/sourcepagehead/{id}/edit', [SourcepageheadController::class, 'edit'])->name('dashboard.sourcepagehead.edit');
        Route::put('/dashboard/sourcepagehead/{id}', [SourcepageheadController::class, 'update'])->name('dashboard.sourcepagehead.update');
        Route::delete('/dashboard/sourcepagehead/destroy/{id}', [SourcepageheadController::class, 'destroy'])->name('dashboard.sourcepagehead.destroy');

        //source page body

        Route::get('/dashboard/sourcepagebody/index', [SourcepagebodyController::class, 'index'])->name('dashboard.sourcepagebody.index');
        Route::get('/dashboard/sourcepagebody/create', [SourcepagebodyController::class, 'create'])->name('dashboard.sourcepagebody.create');
        Route::post('/dashboard/sourcepagebody/store', [SourcepagebodyController::class, 'store'])->name('dashboard.sourcepagebody.store');
        Route::get('/dashboard/sourcepagebody/{id}/edit', [SourcepagebodyController::class, 'edit'])->name('dashboard.sourcepagebody.edit');
        Route::put('/dashboard/sourcepagebody/{id}', [SourcepagebodyController::class, 'update'])->name('dashboard.sourcepagebody.update');
        Route::delete('/dashboard/sourcepagebody/destroy/{id}', [SourcepagebodyController::class, 'destroy'])->name('dashboard.sourcepagebody.destroy');

        //services page head

        Route::get('/dashboard/servicepagehead/index', [ServicespageheadController::class, 'index'])->name('dashboard.servicepagehead.index');
        Route::get('/dashboard/servicepagehead/create', [ServicespageheadController::class, 'create'])->name('dashboard.servicepagehead.create');
        Route::post('/dashboard/servicepagehead/store', [ServicespageheadController::class, 'store'])->name('dashboard.servicepagehead.store');
        Route::get('/dashboard/servicepagehead/{id}/edit', [ServicespageheadController::class, 'edit'])->name('dashboard.servicepagehead.edit');
        Route::put('/dashboard/servicepagehead/{id}', [ServicespageheadController::class, 'update'])->name('dashboard.servicepagehead.update');
        Route::delete('/dashboard/servicepagehead/destroy/{id}', [ServicespageheadController::class, 'destroy'])->name('dashboard.servicepagehead.destroy');

        //services page body

        Route::get('/dashboard/servicespagebody/index', [ServicespagebodyController::class, 'index'])->name('dashboard.servicespagebody.index');
        Route::get('/dashboard/servicespagebody/create', [ServicespagebodyController::class, 'create'])->name('dashboard.servicespagebody.create');
        Route::post('/dashboard/servicespagebody/store', [ServicespagebodyController::class, 'store'])->name('dashboard.servicespagebody.store');
        Route::get('/dashboard/servicespagebody/{id}/edit', [ServicespagebodyController::class, 'edit'])->name('dashboard.servicespagebody.edit');
        Route::put('/dashboard/servicespagebody/{id}', [ServicespagebodyController::class, 'update'])->name('dashboard.servicespagebody.update');
        Route::delete('/dashboard/servicespagebody/destroy/{id}', [ServicespagebodyController::class, 'destroy'])->name('dashboard.servicespagebody.destroy');

        // support
        Route::get('/dashboard/support/index', [SupportController::class, 'index'])->name('dashboard.support.index');
        Route::get('/dashboard/support/create', [SupportController::class, 'create'])->name('dashboard.support.create');
        Route::post('/dashboard/support/store', [SupportController::class, 'store'])->name('dashboard.support.store');
        Route::get('/dashboard/support/{id}/edit', [SupportController::class, 'edit'])->name('dashboard.support.edit');
        Route::put('/dashboard/support/{id}', [SupportController::class, 'update'])->name('dashboard.support.update');
        Route::delete('/dashboard/support/destroy/{id}', [SupportController::class, 'destroy'])->name('dashboard.support.destroy');

    });



Route::get('/dashboard', function () {

})->middleware(['auth', ])->name('dashboard');





Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
