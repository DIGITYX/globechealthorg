@props(['pagename' => ''])
<x-DefaultLayout>
    <section id="{{ $pagename }}">
        <div class="d-flex justify-content-center align-items-center w-100 h-100">
            <div class="card shadow-sm border-0 rounded p-4" style="width: 35%; background-color: #fbd13a9c;">
                <div class="card-body">
                    <h2 class="text-uppercase fze-3 main-font text-center fw-bold mb-4">{{ $pagename }} login</h2>
                    <form method="POST" @if($pagename)action="{{ route($pagename . '-login-form') }}" @endif>
                        @csrf
                        @if(session('failed'))
                        <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
                            <symbol id="exclamation-triangle-fill" viewBox="0 0 16 16">
                                <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                            </symbol>
                        </svg>
                        <div class="alert alert-danger d-flex align-items-center justify-content-center" role="alert">
                            <svg class="bi flex-shrink-0 me-2" role="img" aria-label="Danger:" style="height: 1.5vh; width: 1.5vh;">
                                <use xlink:href="#exclamation-triangle-fill" />
                            </svg>
                            <div>
                                <p class="fw-bold text-danger">{{ session('failed') }}</p>
                            </div>
                        </div>
                        @endif
                        <div class="mb-3">
                            <label for="{{ $pagename }}-email" class="form-label fze font-500 fze main-font">Email address</label>
                            <input type="email" class="form-control shadow-none" id="{{ $pagename }}-email" name="{{ $pagename }}-email" value="{{ old($pagename. '-email') }}">
                            @error($pagename. '-email')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-5">
                            <label for="{{ $pagename }}-password" class="form-label fze font-500 fze main-font">Password</label>
                            <input type="password" class="form-control shadow-none" id="{{ $pagename }}-password" name="{{ $pagename }}-password">
                            @error($pagename. '-password')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="btn shadow-none border-0 web-btn-3 px-4 py-2 fze font-500">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-DefaultLayout>