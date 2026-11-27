<x-panel-page :title="'Fee plan — ' . $plan->name" :back="route('erp-plans')" back-label="All plans">
    <div class="pp-card mb-3">
        <form method="POST" action="{{ route('erp-plan-update', $plan->id) }}" class="row g-2 align-items-end">
            @csrf
            <div class="col-md-7"><label class="form-label small" for="pn">Plan name</label><input class="form-control" id="pn" name="name" value="{{ $plan->name }}" required maxlength="255"></div>
            <div class="col-md-3"><input type="hidden" name="is_active" value="0"><div class="form-check mt-4"><input class="form-check-input" type="checkbox" id="pa" name="is_active" value="1" {{ $plan->is_active ? 'checked' : '' }}><label class="form-check-label" for="pa">Active (can be given to students)</label></div></div>
            <div class="col-md-2"><button class="btn btn-brand w-100" type="submit">Save</button></div>
        </form>
        <p class="small text-muted mt-2 mb-0">{{ $plan->course_name }}</p>
    </div>
    <div class="pp-card">
        <h2>Instalments <small class="text-muted fw-normal">· total {{ \App\Services\FeeService::inr((float) $items->sum('amount')) }}</small></h2>
        <div class="table-responsive"><table class="table table-sm align-middle">
            <thead><tr><th>Instalment</th><th class="text-end">Amount</th><th>Due</th><th></th></tr></thead>
            <tbody>
            @forelse($items as $it)
                <tr>
                    <td>{{ $it->label }}</td>
                    <td class="text-end">{{ \App\Services\FeeService::inr((float) $it->amount) }}</td>
                    <td><small>{{ $it->due_after_months ? $it->due_after_months . ' month(s) after the start date' : 'On the start date' }}</small></td>
                    <td class="text-end"><form method="POST" action="{{ route('erp-plan-item-delete', [$plan->id, $it->id]) }}" onsubmit="return confirm('Remove this instalment from the plan?');">@csrf<button class="btn btn-sm btn-link text-danger p-0" type="submit" aria-label="Remove"><i class="bi bi-x-circle"></i></button></form></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-muted">No instalment. The course master has no fee figures for this course — add them below.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <form method="POST" action="{{ route('erp-plan-item-store', $plan->id) }}" class="row g-2 align-items-end border-top pt-3">
            @csrf
            <div class="col-md-5"><label class="form-label small" for="il">Instalment</label><input class="form-control form-control-sm" id="il" name="label" required maxlength="255" placeholder="e.g. Exam fee"></div>
            <div class="col-md-3"><label class="form-label small" for="ia">Amount (₹)</label><input type="number" step="0.01" min="0" class="form-control form-control-sm" id="ia" name="amount" required></div>
            <div class="col-md-2"><label class="form-label small" for="im">Months after start</label><input type="number" min="0" max="120" class="form-control form-control-sm" id="im" name="due_after_months" value="0" required></div>
            <div class="col-md-2"><button class="btn btn-sm btn-brand w-100" type="submit">Add</button></div>
        </form>
        <p class="small text-muted mt-2 mb-0">Changing the plan affects students who get it from now on. A student's own dues can be changed on their fee account.</p>
    </div>
</x-panel-page>
