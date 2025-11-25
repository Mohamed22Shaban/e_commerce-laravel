<div class="top-header-area" style="position: relative ; background: rgb(22, 22, 21);" id="sticker">
	<div class="container">
		<div class="row">
			<div class="col-lg-12 col-sm-12 text-center">
				<div class="main-menu-wrap">
					<!-- logo -->
					<div class="site-logo">
						<a href="{{route('index')}}">
							<img src="assets/img/logo.png" alt="">
						</a>
					</div>
					{{-- add lang button --}}
					
					<h2 class="text-danger">{{__('var.my website')}}</h2>
					<form action="{{ route('changelang' ) }}" method="POST">
						@csrf
						<select name="locale" id="locale" onchange="this.form.submit()">
							<option value="en" {{ session('locale') == 'en' ? 'selected' : '' }}>English</option>
							<option value="ar" {{ session('locale') == 'ar' ? 'selected' : '' }}>عربي</option>
						</select>
					</form>
				
					<nav class="main-menu">
						<ul>

							{{-- Authentication Area --}}
							@guest
								@if (Route::has('login'))
									<li>
										<a href="{{ route('login') }}">{{ __('var.Login') }}</a>
									</li>
								@endif

								@if (Route::has('register'))
									<li>
										<a href="{{ route('register') }}">{{ __('var.Register') }}</a>
									</li>
								@endif
							@else
								<li>
									<a href="#">
										{{ Auth::user()->name }}
									</a>
								</li>
								<li>
									<a href="{{ route('logout') }}" onclick="event.preventDefault();
																		document.getElementById('logout-form').submit();">
										{{ __('Logout') }}
									</a>

									<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
										@csrf
									</form>

								</li>
							@endguest
							{{-- End Authentication Area --}}



							<li class="current-list-item"><a href="{{route('index')}}">Home</a>
							</li>


							<li><a href="{{route('about')}}">About</a></li>
							<li><a href="{{route('add_product')}}">Add Product</a></li>
							<li><a href="{{route('productTable')}}">Pro_Tables</a></li>
							{{-- <li><a href="#">Pages</a>
								<ul class="sub-menu">
									<li><a href="404.html">404 page</a></li>
									<li><a href="{{route('about')}}">About</a></li>
									<li><a href="{{route('cart')}}">Cart</a></li>
									<li><a href="checkout.html">Check Out</a></li>
									<li><a href="{{route('contact')}}">Contact</a></li>
									<li><a href="news.html">News</a></li>
									<li><a href="{{route('shop')}}">Shop</a></li>


								</ul>
							</li> --}}
							<li><a href="{{route('contact')}}">Contact</a></li>

							<li>
								<div class="header-icons">
									<a class="shopping-cart" href="{{route('cart')}}"><i
											class="fas fa-shopping-cart"></i></a>
									<a class="mobile-hide search-bar-icon" href="#"><i class="fas fa-search"></i></a>
								</div>
							</li>
						</ul>
					</nav>
					<a class="mobile-show search-bar-icon" href="#"><i class="fas fa-search"></i></a>
					<div class="mobile-menu"></div>
					<!-- menu end -->
				</div>
			</div>
		</div>
	</div>
</div>