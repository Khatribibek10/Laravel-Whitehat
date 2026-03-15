@extends('layouts.app')
@section('content')

@include('pages.pagesBanner')

<div class="container mt-5 mb-5">
    <div class="row  justify-content-between ">

        <div class="card-box ">
            <div class="card border-0" style="width: 100%;">
                <img src="{{ asset('assets/images/camera.jpg') }}" class="card-img-top img-fluid text-center" alt="project1">
                <div class="card-body">
                    <h5 class="card-title text-center">Photography</h5>
                    <p class="card-text">Something can be recorded so that we can keep it forever. Through photography,
                        we can observe things that might otherwise go unnoticed. Using photography, you can make your
                        ideas visible to others.
                        It is impossible to deny how quickly time passes. Additionally, you must be able to communicate
                        effectively with your subjects in order to put them at ease, gain their cooperation, or elicit
                        the desired reactions.</p>
                </div>
            </div>
        </div>
        <div class="card-box">
            <div class="card border-0" style="width: 100%;">
                <img src="{{ asset('assets/images/videography.jpg') }}" class="card-img-top img-fluid text-center" width="100%"
                    height="100%" alt="project2">
                <div class="card-body">
                    <h5 class="card-title text-center">Corporate Ads Creation and VideoGraphy</h5>
                    <p class="card-text">It involves letting people know that you are available for business and that
                        you are a real person.
                        Your brand will have a voice thanks to video, which also enables you to react rapidly to news
                        events,
                        consumer trends, and any other pertinent information that becomes viral.</p>
                </div>
            </div>
        </div>

        <div class="card-box">
            <div class="card border-0" style="width: 100%;">
                <img src="{{ asset('assets/images/printing.jpg') }}" class="card-img-top img-fluid text-center" width="100%"
                    height="100%" alt="project1">
                <div class="card-body">
                    <h5 class="card-title text-center">Printing</h5>
                    <p class="card-text">Custom printing is essential for the expansion of your company. All types of
                        businesses rely heavily
                        on this marketing strategy. Through more sales and improved brand recognition, it offers a
                        practical way
                        to advertise your company and spur growth.</p>
                </div>
            </div>
        </div>
        <div class="card-box">
            <div class="card border-0" style="width: 100%;">
                <img src="{{ asset('assets/images/graphics_design.jpg') }}" class="card-img-top img-fluid text-center" width="100%"
                    height="100%" alt="project2">
                <div class="card-body">
                    <h5 class="card-title text-center">Infographics and Graphics Designing</h5>
                    <p class="card-text">Similar to how it can be simpler to watch a movie than read a book, there are
                        instances when a picture speaks
                        a thousand words. Infographics are visual representations of data, knowledge, and information.
                        An infographic provides a clear and accurate overview of a subject by combining text, photos,
                        and charts.</p>
                </div>
            </div>
        </div>

    </div>

    <div class="row service-column  justify-content-evenly  mt-4">
        <div class="card-box2">
            <div class="services-card">
                <i class="fas fa-camera" style="font-size: 30px;"></i><span class="h6 ms-4"> Photography</span><br>

                <ol class="ms-5 mt-2" start="1">
                    <li>Auto Shoot,</li>
                    <li>Product Shoot,</li>
                    <li>Fashion Photography,</li>
                    <li>Corporate event Photography</li>
                </ol>
            </div>

            <div class="services-card">
                <i class="fas fa-video" style="font-size: 30px;"></i><span class="h6 ms-4"> Corporate Ads Creation and
                    Videography</span><br>

                <ol class="ms-5 mt-2" start="1">
                    <li>High-end conceptual ads,</li>
                    <li>Working according to client demands,</li>
                    <li>Videography servies in corporate events,</li>
                    <li>Product ads</li>
                </ol>


            </div>
        </div>
        <div class="card-box2">
            <div class="services-card">
                <i class="fas fa-ad" style="font-size: 30px;"></i><span class="h6 ms-4"> Printing</span><br>
                <ol class="ms-5 mt-2" start="1">
                    <li>One stop printing solution,</li>
                    <li>High quality printing,</li>
                    <li>Customizing everything to your needs,</li>
                    <li>Wide network of printing companies</li>
                </ol>
            </div>
            <div class="services-card">
                <i class="fas fa-edit" style="font-size: 30px;"></i><span class="h6 ms-4"> Infographics & Graphics
                    Designing</span><br>
                <ol class="ms-5 mt-2" start="1">
                    <li>2D, 3D motions and Infographics ad,</li>
                    <li>Animation with characters and sound integration,</li>
                    <li>Logo creation, creative post designing,</li>
                    <li>Specialization in customized designing</li>
                </ol>
            </div>
        </div>
    </div>

</div>
<!-- project section ends -->

@include('pages.workBanner')

@endsection
