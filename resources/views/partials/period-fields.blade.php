<div><label for="period-year" class="form-label">Year</label><input type="number" class="form-control" id="period-year" name="year" min="2000" max="2100" value="{{ $period->year }}" required></div>
<div><label for="period-session" class="form-label">Audit session</label><select class="form-select" id="period-session" name="session">
    <option value="1" @selected($period->session === 1)>Session 1 · Jan–Jun</option>
    <option value="2" @selected($period->session === 2)>Session 2 · Jul–Dec</option>
</select></div>