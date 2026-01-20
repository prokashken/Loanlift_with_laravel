    <section class="blog-one">
        <div class="blog-shape-one-1">
            <img src="{{asset('site/images/shape/blog-shape.png')}}" alt="shape" loading="lazy">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-8 m-auto">
                    <div class="heading-box text-center">
                        <span class="heading-subtitle wow fadeInUp animated animated">🤝 {{$blog_data != null ? $blog_data->blog_sub_title : ''}}</span>
                        <h2 class="heading-title wow fadeInUp animated animated">{{$blog_data != null ? $blog_data->blog_heading : ''}}</h2>
                        <p class="heading-details">{{$blog_data != null ? $blog_data->blog_description : ''}}</p>
                    </div>
                </div>
            </div>
            <div class="row gutter-y-30">
                @forelse ($blog_items as $item)
                    <div class="col-lg-4 col-md-6">
                        <div class="blog-one-box">
                            <div class="blog-one-image">
                                <a href="blog-details.html">
                                    <img src="{{asset('storage/'.$item->blog_client_img)}}" alt="blog-image" loading="lazy">
                                </a>
                                <a href="#" class="blog-one-tag">
                                    <span>{{$item->blog_tag1}}</span>
                                </a>
                            </div>
                            <div class="blog-one-meta">
                                <p><a href="#">{{$item->blog_tag2}} </a></p>
                                <p><a href="#">{{$item->blog_tag3}}</a></p>
                            </div>
                            <div class="blog-one-details">
                                <h5><a href="blog-details.html">{{$item->blog_heading2}}</a></h5>
                                <a href="blog-details.html" class="btn-link"><span>Read More</span><i
                                        class="flaticon-next"></i></a>
                            </div>
                        </div>
                    </div>
                @empty
                @endforelse
            </div>
        </div>
    </section>