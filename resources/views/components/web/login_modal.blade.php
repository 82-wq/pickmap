<div class="modal fade bd-example-modal-lg" id="LoginModal" tabindex="-1" role="dialog" aria-labelledby="LoginModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered   modal-lg LoginModal" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold color-1" id="exampleModalLongTitle">{{ __("Sign in") .' '.config('app.name') }}</h5>
                <button type="button" class="close bg-transparent border-0" data-dismiss="modal" onclick="$('#LoginModal').modal('toggle');" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="p-5">
                            <div class="row">
                                <div class="col-sm-8 m-auto">
                                    <img src="{{ asset('/assets/images/smarter-apply-logo.png') }}" class="w-75 d-block m-auto mt-3 mb-5" alt="{{ __(config('app.name')) }}" >
                                    <form method="POST" action="{{ route('login') }}">
                                        @csrf

                                        <input id="email"
                                               class="block form-control border-radius-1_5rem shadow-sm mb-3"
                                               type="email" name="email"
                                               placeholder="{{ __("Email Address") }}"
                                               value="{{ old('email') }}" required autofocus/>

                                        @error('email')
                                        <span class="d-block color-3 text-start mb-3">
                                    <strong><i class="fa fa-times px-2 "></i>{{ $message }}</strong>
                                </span>
                                        @enderror

                                        <input id="password" class="block form-control border-radius-1_5rem  shadow-sm"
                                               type="password"
                                               name="password"
                                               placeholder="{{ __("Password") }}"
                                               required autocomplete="current-password"/>

                                        @error('password')
                                        <span class="d-block color-3 text-start mb-3">
                                    <strong><i class="fa fa-times px-2 "></i>{{ $message }}</strong>
                                </span>
                                        @enderror

                                        <div class="block mt-4 d-none">
                                            <label for="remember_me" class="inline-flex items-center">
                                                <input id="remember_me" type="checkbox"
                                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                                       name="remember" checked="checked">
                                                <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                                            </label>
                                        </div>

                                        <div class="flex items-center justify-end mt-4">
                                            @if (Route::has('password.request'))
                                                <a class="text-decoration-none text-sm color-1 h-color-3 d-block my-4 px-1"
                                                   href="{{ route('password.request') }}">
                                                    {{ __('Forgot your password?') }}
                                                </a>
                                            @endif
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <button class="btn bg-color-gr-1 d-block w-100 border-radius-1_5rem text-white">
                                                    {{ __('Sign in') }}
                                                </button>
                                            </div>
                                        </div>
                                    </form>

                                    <br >
                                    <p class="border-bottom border-gray text-center">
                                        <span class="px-3 py-2 bg-white font-14 mt-2"> {{ __("OR") }} </span>
                                    </p>
                                    <a href="{{ url('/login/facebook') }}"
                                       class="btn btn-md btn-block justify-content-center align-items-center btn_login_social position-relative input border border-light shadow border-radius-1_5rem color-5 h-color-3 font-14 mb-3">
                                        <img src="{{ asset('assets/images/facebook.png') }}" width="30px"
                                             class="img-fluid position-absolute left-5 top-3 "
                                             alt="{{ __("Continue with Facebook") }}">
                                        <span>{{ __("Continue with Facebook") }}</span>
                                    </a>
                                    <a href="{{ url('/login/google') }}"
                                       class="btn btn-md btn-block justify-content-center align-items-center btn_login_social position-relative input border border-light shadow border-radius-1_5rem color-5 h-color-3 font-14 mb-2">
                                        <img src="{{ asset('assets/images/google.png') }}" width="30px"
                                             class="img-fluid position-absolute left-5 top-3 "
                                             alt="{{ __("Continue with Google") }}">
                                        <span>{{ __("Continue with Google") }}</span>
                                    </a>
                                    <hr>
                                    <p class="d-block montserrat color-4 text-center mt-4 mb-2">
                                        {{ __("Not on SmarterApply yet?") }}
                                        <a href="{{ route('register') }}" class="color-1 h-color-3 text-decoration-none">{{ __("Sign up now") }}</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
