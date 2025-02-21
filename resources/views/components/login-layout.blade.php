@props(['pagename' => ''])
<x-DefaultLayout>
    <section id="{{ $pagename }}">
        <div class="d-flex justify-content-center align-items-center w-100 h-100">
            <div class="card shadow-sm border-0 rounded bg-transparent px-4 py-3" style="width: 40%;">
                <div class="card-body">
                    <h2 class="text-capitalize fze-1 main-font text-center fw-bold mb-3">{{ $pagename }} login</h2>
                    <form>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Password</label>
                            <input type="password" class="form-control" id="exampleInputPassword1">
                        </div>
                        <button type="submit" class="btn shadow-none border-0 web-btn-2 px-4 py-2 fze">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-DefaultLayout>