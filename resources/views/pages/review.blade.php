@extends('base')
@section('content')

        <div class="contact-from-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 mb-5 mb-lg-0">
                    <div id="form_status"></div>
                    <div class="contact-form">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form method="POST" action="{{route('add_review')}}">
                            @csrf
                            <p>
                                <input type="text" required style="width:100%" placeholder="Name" name="name" id="name"
                                    value="{{old('name')}}">
                            </p>
                            <p>
                                <input type="text" required style="width:100%" placeholder="job" name="job" id="job"
                                    value="{{old('job')}}">
                            </p>
                      
                            <p><input type="imagepath" required style="width:50%" placeholder="imagepath" name="imagepath"
                                    id="imagepath"></p>
                            <p><textarea required name="testmony" id="testmony" cols="30" rows="10"
                                    placeholder="testmony"></textarea></p>
                            <p><input type="submit" value="Submit"></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
	<!-- testimonail-section -->
	<div class="testimonail-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-10 offset-lg-1 text-center">
					<div class="testimonial-sliders">
						@foreach ($tesimonies as $tesimony)
							
						<div class="single-testimonial-slider">
							<div class="client-avater">
								<img src="assets/img/avaters/avatar3.png" alt="">
							</div>
							<div class="client-meta">
								<h3>{{$tesimony->name}} <span>{{$tesimony->job}}</span></h3>
								<p class="testimonial-body">
									{{$tesimony->testmony}}
								</p>
								<div class="last-icon">
									<i class="fas fa-quote-right"></i>
								</div>
							</div>
						</div>
						@endforeach
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection