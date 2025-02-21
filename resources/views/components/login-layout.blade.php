@props(['pagename' => ''])
<x-DefaultLayout>
    <section id="{{ $pagename }}">
        <div class="d-flex justify-content-center align-items-center w-100 h-100">
            <div class="card shadow-sm border-0 rounded p-4" style="width: 40%; background-color: #fbd13a9c;">
                <div class="card-body">
                    <h2 class="text-capitalize fze-3 main-font text-center fw-bold mb-4">{{ $pagename }} login</h2>
                    <form>
                        <div class="mb-3">
                            <label for="{{ $pagename }}-email" class="form-label fze font-500 fze main-font">Email address</label>
                            <input type="email" class="form-control shadow-none" style="border-color: #7a0202;" id="{{ $pagename }}-email" name="{{ $pagename }}-email">
                        </div>
                        <div class="mb-5">
                            <label for="{{ $pagename }}-password" class="form-label fze font-500 fze main-font">Password</label>
                            <input type="password" class="form-control" id="{{ $pagename }}-password" name="{{ $pagename }}-password">
                        </div>
                        <button type="submit" class="btn shadow-none border-0 web-btn-3 px-4 py-2 fze font-500">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-DefaultLayout>