<x-platform-layout title="Plans">
    <p class="text-secondary small">Prices are what institutes pay you. Leave a limit empty for "unlimited". Ticked features are what the plan includes.</p>
    <div class="row g-3">
        @foreach($plans->push(new \App\Models\Platform\Plan(['is_active' => true])) as $plan)
            <div class="col-lg-6">
                <form method="POST" action="{{ $plan->id ? route('platform-plan-update', $plan->id) : route('platform-plan-store') }}" class="pf-card h-100">
                    @csrf
                    <div class="d-flex align-items-center mb-2"><h2 class="mb-0 me-auto">{{ $plan->id ? $plan->name : 'New plan' }}</h2>@if($plan->id)<span class="small text-secondary">{{ $plan->tenants_count }} {{ $plan->tenants_count == 1 ? 'institute' : 'institutes' }}</span>@endif</div>
                    <div class="row g-2">
                        <div class="col-4"><label class="form-label small mb-1" for="c{{ $plan->id }}">Code</label><input class="form-control form-control-sm" id="c{{ $plan->id }}" name="code" value="{{ $plan->code }}" required maxlength="40" placeholder="standard"></div>
                        <div class="col-8"><label class="form-label small mb-1" for="n{{ $plan->id }}">Name</label><input class="form-control form-control-sm" id="n{{ $plan->id }}" name="name" value="{{ $plan->name }}" required maxlength="100" placeholder="Standard"></div>
                        <div class="col-12"><label class="form-label small mb-1" for="t{{ $plan->id }}">Tagline</label><input class="form-control form-control-sm" id="t{{ $plan->id }}" name="tagline" value="{{ $plan->tagline }}" maxlength="190"></div>
                        <div class="col-4"><label class="form-label small mb-1" for="pm{{ $plan->id }}">₹ / month</label><input type="number" class="form-control form-control-sm" id="pm{{ $plan->id }}" name="price_monthly" value="{{ (float) $plan->price_monthly }}" min="0" required></div>
                        <div class="col-4"><label class="form-label small mb-1" for="py{{ $plan->id }}">₹ / year</label><input type="number" class="form-control form-control-sm" id="py{{ $plan->id }}" name="price_yearly" value="{{ (float) $plan->price_yearly }}" min="0" required></div>
                        <div class="col-4"><label class="form-label small mb-1" for="so{{ $plan->id }}">Order</label><input type="number" class="form-control form-control-sm" id="so{{ $plan->id }}" name="sort" value="{{ $plan->sort }}" min="0"></div>
                        @foreach($limits as $k => $label)
                            <div class="col-6 col-md-3"><label class="form-label small mb-1" for="l{{ $k }}{{ $plan->id }}">{{ $label }}</label><input type="number" class="form-control form-control-sm" id="l{{ $k }}{{ $plan->id }}" name="limits[{{ $k }}]" value="{{ $plan->limits[$k] ?? '' }}" min="0" placeholder="∞"></div>
                        @endforeach
                        <div class="col-12 d-flex flex-wrap gap-3 mt-1">
                            @foreach($features as $k => $label)
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="f{{ $k }}{{ $plan->id }}" name="features[{{ $k }}]" value="1" @checked($plan->features[$k] ?? false)><label class="form-check-label small" for="f{{ $k }}{{ $plan->id }}">{{ $label }}</label></div>
                            @endforeach
                        </div>
                        <div class="col-12 d-flex align-items-center gap-3 mt-2">
                            <div class="form-check"><input class="form-check-input" type="checkbox" id="a{{ $plan->id }}" name="is_active" value="1" @checked($plan->is_active)><label class="form-check-label small" for="a{{ $plan->id }}">Offered to new institutes</label></div>
                            <button class="btn btn-sm btn-pf ms-auto" type="submit">{{ $plan->id ? 'Save' : 'Add plan' }}</button>
                        </div>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
</x-platform-layout>
