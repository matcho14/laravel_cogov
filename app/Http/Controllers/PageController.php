<?php

namespace App\Http\Controllers;

use view;
use App\Models\Faq;
use App\Models\Slider;
use App\Models\Support;
use App\Models\QuickLink;
use App\Models\trainings;
use App\Models\OurServices;
use App\Models\OurResources;
use Illuminate\Http\Request;
use App\Models\LocationsHead;
use App\Models\LeadershipNews;
use App\Models\our_management;
use App\Models\Sourcepagebody;
use App\Models\Sourcepagehead;
use App\Models\Introductionbody;
use App\Models\Introductionhead;
use App\Models\servicespagebody;
use App\Models\Servicespagehead;
use App\Models\OfficesLocationBody;


class PageController extends Controller
{



    public function home()
    {
        $sliders = Slider::all();
        $quickLinks = QuickLink::all();
        $news = LeadershipNews::all();
        $services = OurServices::all();
        $resources = OurResources::all();
        $faqs = Faq::all();
        $managers = our_management::all();
        $trainings = trainings::all();
        $supportHeads = Support::all();

        return view('home', compact('sliders', 'quickLinks', 'news', 'services', 'resources', 'faqs', 'managers', 'trainings','supportHeads'));
    }

    public function office_locations()
    {
        $locationsHeads = LocationsHead::all();
        $locationsbodies= OfficesLocationBody::all();
        return view('office_locations',compact('locationsHeads','locationsbodies'));
    }

    public function introduction()
    {
        $introductionheads = Introductionhead::all();
        $introductionbodies= Introductionbody::all();
        return view('introduction',compact('introductionheads','introductionbodies'));
    }

    public function our_services()
    {
        $servicepageheads = Servicespagehead::all();
        $servicepagebodies= servicespagebody::all();
        return view('our_services',compact('servicepageheads','servicepagebodies'));
    }
    public function our_sources()
    {
        $resourcesheads = Sourcepagehead::all();
        $sourcepagebodies= Sourcepagebody::all();
        return view('our_sources',compact('resourcesheads','sourcepagebodies'));
    }
    public function support()
    {
        $supportHeads = Support::all();
        return view('support',compact('supportHeads'));
    }

}
