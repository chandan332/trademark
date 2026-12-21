{{-- Fields shared by the add and edit lead forms. @param string $prefix  id prefix, e.g. create or edit --}}
<div>
    <label for="{{ $prefix }}_category" class="field-label">Service</label>
    <select id="{{ $prefix }}_category" name="category" required class="field">
        @foreach(\App\Models\Lead::CATEGORIES as $code => $label)
            <option value="{{ $code }}">{{ $label }}</option>
        @endforeach
    </select>
</div>
<div>
    <label for="{{ $prefix }}_name" class="field-label">Full name</label>
    <input id="{{ $prefix }}_name" type="text" name="name" required class="field">
</div>
<div>
    <label for="{{ $prefix }}_phone" class="field-label">Mobile number</label>
    <input id="{{ $prefix }}_phone" type="tel" name="phone" required inputmode="numeric" pattern="[0-9]{10}" maxlength="10" title="10-digit mobile number" placeholder="10-digit number" class="field">
</div>
<div>
    <label for="{{ $prefix }}_state" class="field-label">State</label>
    <select id="{{ $prefix }}_state" name="state" required class="field">
        @include('partials.state-options')
    </select>
</div>
