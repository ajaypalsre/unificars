<div class="carousel-inner" role="listbox">
    @if(count($images))
        @foreach ($images as $key=>$listing)
        @if($key == 0)
        @php
        $active='active'
        @endphp
        @else()
        @php

        $active=''
        @endphp

        @endif()


        @if(strpos($listing->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false)
    @php 
        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $listing->image);
    @endphp
@else 
    @php 
        $url = asset('uploads/inpectedImages/' . $listing->image);
    @endphp
@endif

        <div class="carousel-item {{$active}}">
            <img class="d-block img-fluid mx-auto" height="100" src="{{$url}}" alt="First slide">

            <div class="carousel-caption d-none d-md-block text-white-50">
                <h5 class="text-white "><b>{{strtoupper($listing->title)}}</b></h5>

                <P ><b class="text-danger"> {{++$key}}</b></P>
            </div>

        </div>
        @endforeach
    </div>
    Total : {{count($images )}}
    @if(count($images ) > 1)

    <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
    </a>
@endif()
@else
    <h3 class="text-center mt-3">No Image</h3>

@endif